<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Services\AiService;
use App\Services\FileUploadService;
use App\Services\StudentService;
use App\Support\BadgeCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function __construct(
        protected StudentService $service,
        protected AiService $ai,
        protected FileUploadService $uploads,
    ) {}

    public function home()
    {
        $data = $this->service->dashboard(Auth::user());
        $data['recommendations'] = $this->ai->recommendations(Auth::user());
        $data['performance'] = $this->service->performanceStats(Auth::user());

        return view('student.home', $data);
    }

    public function subjects()
    {
        $subjects = $this->service->subjectsForStudent(Auth::user())
            ->loadCount(['chapters' => fn ($q) => $q->where('is_published', true)]);

        return view('student.subjects', compact('subjects'));
    }

    public function subjectChapters(Subject $subject)
    {
        $chapters = $this->service->chaptersFor($subject)
            ->loadCount(['lessons' => fn ($q) => $q->where('is_published', true)]);

        return view('student.chapters', compact('subject', 'chapters'));
    }

    public function chapterLessons(Chapter $chapter)
    {
        $chapter->load('subject');
        $lessons = $this->service->lessonsFor($chapter);
        $quizState = $this->service->chapterQuizState(Auth::user(), $chapter, $lessons);

        return view('student.lessons', compact('chapter', 'lessons') + $quizState);
    }

    public function lesson(Lesson $lesson)
    {
        $detail = $this->service->lessonDetail(Auth::user(), $lesson);

        $lesson->loadMissing('chapter');
        $chapterLessons = $this->service->lessonsFor($lesson->chapter);
        $detail += $this->service->chapterQuizState(Auth::user(), $lesson->chapter, $chapterLessons);
        $detail['chapter_total'] = $chapterLessons->count();

        return view('student.lesson', $detail);
    }

    public function quizzes()
    {
        $quizzes = $this->service->upcomingQuizzes(Auth::user(), 20);

        return view('student.quizzes', compact('quizzes'));
    }

    public function quiz(Quiz $quiz)
    {
        $quiz->load(['subject', 'chapter', 'questions']);

        $attempt = $this->service->startAttempt(Auth::user(), $quiz);

        return view('student.quiz', compact('quiz', 'attempt'));
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', Auth::id())
            ->where('status', 'in_progress')->firstOrFail();

        $answers = (array) $request->input('answers', []);
        foreach ($answers as $questionId => $answer) {
            $values = is_array($answer) ? array_values($answer) : [$answer];
            $this->service->recordAnswer($attempt, (int) $questionId, $values);
        }

        $attempt = $this->service->submitAttempt($attempt);

        $celebration = $this->service->awardQuizBadges(Auth::user(), $attempt);
        if ($celebration) {
            $quiz->loadMissing('chapter.subject');
            $celebration['next_url'] = $quiz->chapter?->subject
                ? route('student.subject', $quiz->chapter->subject)
                : route('student.subjects');
            session()->flash('badge_celebration', $celebration);
        }

        return redirect()->route('student.quiz.result', $attempt);
    }

    public function quizResult(QuizAttempt $attempt)
    {
        abort_unless($attempt->student_id === Auth::id(), 403);
        $attempt->load(['quiz.subject', 'answers.question']);

        return view('student.quiz-result', compact('attempt'));
    }

    public function profile()
    {
        $user = Auth::user();
        $data = $this->service->profileSummary($user) + $this->profileExtras($user);

        return view('student.profile', $data);
    }

    /** Downloadable PDF report of the student's stats, quiz results & attendance. */
    public function profileReport()
    {
        $user = Auth::user();
        $data = $this->service->profileSummary($user) + $this->profileExtras($user);
        $data['generated_at'] = now();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student.report', $data)->setPaper('a4');
        $filename = 'bodhira-report-'.\Illuminate\Support\Str::slug($user->name).'.pdf';

        // Use a plain response (not $pdf->download(), which calls header() itself
        // and triggers "headers already sent" under the PHP built-in dev server).
        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /** Quiz reports, attendance summary and AI usage for the profile + report. */
    protected function profileExtras($user): array
    {
        $attempts = QuizAttempt::with('quiz.subject')
            ->where('student_id', $user->id)->where('status', 'submitted')
            ->latest('submitted_at')->get();

        $att = $user->attendance()->get();
        $present = $att->where('status', 'present')->count();
        $late    = $att->where('status', 'late')->count();
        $excused = $att->where('status', 'excused')->count();
        $absent  = $att->where('status', 'absent')->count();
        $attendance = [
            'total'   => $att->count(),
            'present' => $present, 'late' => $late, 'excused' => $excused, 'absent' => $absent,
            'percent' => $att->count() ? (int) round(($present + $late + $excused) / $att->count() * 100) : 0,
            'recent'  => $att->sortByDesc('date')->take(10)->values(),
            'records' => $att->mapWithKeys(fn ($r) => [optional($r->date)->format('Y-m-d') => $r->status])->all(),
        ];

        $aiSessions = $user->aiChatSessions()->get(['id', 'title']);
        $sessionIds = $aiSessions->pluck('id');

        // Classify each conversation: subject doubt vs other (general) doubt.
        $subjectNames = $this->service->subjectsForStudent($user)->pluck('name')
            ->filter()->map(fn ($n) => strtolower($n))->all();
        $subjectCount = 0;
        foreach ($aiSessions as $s) {
            $t = strtolower((string) $s->title);
            $isSubject = false;
            foreach ($subjectNames as $sn) {
                if ($sn !== '' && str_contains($t, $sn)) { $isSubject = true; break; }
            }
            if (! $isSubject) {
                foreach (['watching', 'reading', 'chapter', 'lesson', 'quiz'] as $kw) {
                    if (str_contains($t, $kw)) { $isSubject = true; break; }
                }
            }
            if ($isSubject) $subjectCount++;
        }
        $otherCount = max(0, $aiSessions->count() - $subjectCount);
        $denom = max(1, $aiSessions->count());

        $tok = $this->ai->tokenStatus($user);
        $aiUsage = [
            'sessions'      => $aiSessions->count(),
            'messages'      => \App\Models\AiChatMessage::whereIn('session_id', $sessionIds)->count(),
            'tokens'        => (int) \App\Models\AiChatMessage::whereIn('session_id', $sessionIds)->sum('tokens'),
            'remaining'     => $tok['remaining'] ?? 0,
            'limit'         => $tok['limit'] ?? 0,
            'used_percent'  => $tok['percent'] ?? 0,
            'subject_count' => $subjectCount,
            'other_count'   => $otherCount,
            'subject_pct'   => (int) round($subjectCount / $denom * 100),
            'other_pct'     => (int) round($otherCount / $denom * 100),
        ];

        return [
            'attempts'     => $attempts,
            'attendance'   => $attendance,
            'aiUsage'      => $aiUsage,
            'badges_count' => $user->achievements()->count(),
        ];
    }

    public function plan()
    {
        $user = Auth::user();
        $sub = $user->subscription; // MorphOne latestOfMany
        $plans = \App\Services\SuperAdminService::INDIVIDUAL_PLANS;
        $currentKey = $sub?->plan;
        $current = ($currentKey && isset($plans[$currentKey])) ? (['key' => $currentKey] + $plans[$currentKey]) : null;

        return view('student.plan', compact('sub', 'plans', 'current', 'currentKey'));
    }

    public function badges()
    {
        $earned = Auth::user()->achievements()->latest('earned_at')->get()->keyBy('kind');

        $badges = [];
        foreach (array_keys(BadgeCatalog::BADGES) as $key) {
            $b = BadgeCatalog::get($key);
            $row = $earned->get($key);
            $b['earned'] = (bool) $row;
            $b['earned_at'] = $row?->earned_at;
            $badges[] = $b;
        }

        // Earned first, then by tier (platinum → bronze).
        usort($badges, function ($a, $c) {
            if ($a['earned'] !== $c['earned']) {
                return $a['earned'] ? -1 : 1;
            }
            return BadgeCatalog::tierRank($c['tier']) <=> BadgeCatalog::tierRank($a['tier']);
        });

        return view('student.badges', [
            'badges'      => $badges,
            'earnedCount' => $earned->count(),
            'total'       => count(BadgeCatalog::BADGES),
            'totalXp'     => (int) $earned->sum(fn ($a) => $a->meta['xp'] ?? 0),
        ]);
    }

    public function settings()
    {
        return view('student.settings', [
            'locales' => config('app.supported_locales', ['en' => 'English']),
            'current' => app()->getLocale(),
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'phone'  => ['nullable', 'string', 'max:30'],
            'dob'    => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('avatar')) {
            $old = $user->avatar;
            $data['avatar'] = $this->uploads->storeCloud($request->file('avatar'), 'image');
            $this->uploads->deleteCloud($old);
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return back()->with('status', __('Profile updated successfully.'));
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'min:8', 'different:current_password'],
        ]);

        Auth::user()->update(['password' => $request->password]);

        return back()->with('status', __('Password changed successfully.'));
    }

    public function assignments()
    {
        $classIds = Auth::user()->enrolledClasses()->pluck('classes.id');
        $assignments = Assignment::with(['subject', 'klass'])
            ->whereIn('class_id', $classIds)
            ->where('is_published', true)
            ->orderBy('due_date')->get();

        $subs = AssignmentSubmission::where('student_id', Auth::id())
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()->keyBy('assignment_id');

        return view('student.assignments', compact('assignments', 'subs'));
    }

    public function assignmentShow(Assignment $assignment)
    {
        $classIds = Auth::user()->enrolledClasses()->pluck('classes.id');
        abort_unless($classIds->contains($assignment->class_id) && $assignment->is_published, 403);

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())->first();

        return view('student.assignment', compact('assignment', 'submission'));
    }

    public function assignmentSubmit(Request $request, Assignment $assignment)
    {
        $classIds = Auth::user()->enrolledClasses()->pluck('classes.id');
        abort_unless($classIds->contains($assignment->class_id) && $assignment->is_published, 403);

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'max:51200'],
        ]);

        $payload = [
            'note' => $data['note'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ];

        if ($request->hasFile('file')) {
            $payload['file_url'] = $this->uploads->store($request->file('file'), 'doc', "submissions/{$assignment->id}");
        }

        $submission = AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => Auth::id()],
            $payload
        );
        $submission->loadMissing(['student', 'assignment']);

        $assignment->teacher?->notify(new \App\Notifications\NewSubmission($submission));

        return redirect()->route('student.assignment', $assignment)->with('status', 'Submission saved.');
    }
}
