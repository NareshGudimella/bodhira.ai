<?php

namespace App\Services;

use App\Models\AiChatSession;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Klass;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TeacherService
{
    public function __construct(protected ParentService $parents) {}

    public function dashboard(User $teacher): array
    {
        $classIds = $this->classIdsFor($teacher);
        $totalStudents = DB::table('class_student')->whereIn('class_id', $classIds)->distinct('student_id')->count('student_id');

        $pendingGrading = AssignmentSubmission::whereHas('assignment', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->whereNull('graded_at')->count();

        $assignmentsActive = Assignment::where('teacher_id', $teacher->id)
            ->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('due_date')->orWhere('due_date', '>=', now()))
            ->count();

        $quizzesPublished = Quiz::where('created_by', $teacher->id)->where('is_published', true)->count();

        $today = today();
        $attendanceToday = Attendance::whereIn('class_id', $classIds)
            ->whereDate('date', $today)->count();

        $recentSubmissions = AssignmentSubmission::with(['assignment.klass', 'student'])
            ->whereHas('assignment', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->orderByDesc('submitted_at')->limit(5)->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'assignment_title' => $s->assignment?->title,
                'student' => $s->student?->name,
                'class' => $s->assignment?->klass?->label,
                'status' => $s->status,
                'submitted_at' => $s->submitted_at?->diffForHumans(),
                'graded' => (bool) $s->graded_at,
            ])->all();

        $classes = $this->classesTaught($teacher)->take(6)->map(fn ($c) => [
            'id' => $c->id,
            'label' => $c->label,
            'students_count' => $c->students_count ?? $c->students()->count(),
        ])->all();

        return [
            'teacher' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'school' => $teacher->school?->name,
            ],
            'stats' => [
                'classes_count' => $classIds->count(),
                'students_count' => $totalStudents,
                'pending_grading' => $pendingGrading,
                'assignments_active' => $assignmentsActive,
                'quizzes_published' => $quizzesPublished,
                'attendance_today' => $attendanceToday,
            ],
            'classes' => $classes,
            'recent_submissions' => $recentSubmissions,
        ];
    }

    public function classesTaught(User $teacher): Collection
    {
        return Klass::query()
            ->where(function ($q) use ($teacher) {
                $q->where('class_teacher_id', $teacher->id)
                  ->orWhereIn('id', DB::table('class_subject')->where('teacher_id', $teacher->id)->pluck('class_id'));
            })
            ->withCount('students')
            ->orderBy('grade')->orderBy('section')
            ->get();
    }

    public function classDetail(Klass $class): array
    {
        $class->load(['students', 'subjects', 'classTeacher']);

        $studentIds = $class->students->pluck('id');

        $totalAttendance = Attendance::where('class_id', $class->id)->count();
        $presentCount = Attendance::where('class_id', $class->id)->where('status', 'present')->count();
        $attendancePercent = $totalAttendance > 0 ? (int) round($presentCount / $totalAttendance * 100) : 0;

        $assignments = Assignment::where('class_id', $class->id)->latest()->limit(5)->get();
        $recentQuizScores = QuizAttempt::with('student')
            ->whereIn('student_id', $studentIds)
            ->where('status', 'submitted')
            ->latest('submitted_at')->limit(8)->get()
            ->map(fn ($a) => [
                'student' => $a->student?->name,
                'score' => $a->score,
                'total' => $a->total_marks,
                'percent' => $a->total_marks > 0 ? (int) round($a->score / $a->total_marks * 100) : 0,
                'submitted_at' => $a->submitted_at?->diffForHumans(),
            ])->all();

        return [
            'class' => $class,
            'stats' => [
                'students' => $class->students->count(),
                'subjects' => $class->subjects->count(),
                'attendance_percent' => $attendancePercent,
                'assignments_count' => Assignment::where('class_id', $class->id)->count(),
            ],
            'assignments' => $assignments,
            'recent_scores' => $recentQuizScores,
        ];
    }

    public function attendanceFor(Klass $class, Carbon $date): array
    {
        $existing = Attendance::where('class_id', $class->id)->whereDate('date', $date)
            ->pluck('status', 'student_id');

        $rows = $class->students()->orderBy('name')->get()
            ->map(fn ($s) => [
                'student_id' => $s->id,
                'name' => $s->name,
                'roll_no' => $s->pivot?->roll_no,
                'status' => $existing[$s->id] ?? null,
            ])->all();

        return [
            'class' => $class,
            'date' => $date->toDateString(),
            'records' => $rows,
        ];
    }

    public function saveAttendance(Klass $class, User $teacher, Carbon $date, array $statuses): int
    {
        $saved = 0;
        foreach ($statuses as $studentId => $status) {
            if (! in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
                continue;
            }
            Attendance::updateOrCreate(
                ['class_id' => $class->id, 'student_id' => (int) $studentId, 'date' => $date->toDateString()],
                ['status' => $status, 'marked_by' => $teacher->id]
            );
            $saved++;
        }
        return $saved;
    }

    public function assignmentsByTeacher(User $teacher): Collection
    {
        return Assignment::with(['klass', 'subject'])
            ->withCount('submissions')
            ->where('teacher_id', $teacher->id)
            ->latest()->get();
    }

    public function createAssignment(User $teacher, array $data): Assignment
    {
        $assignment = Assignment::create(array_merge([
            'teacher_id' => $teacher->id,
            'is_published' => true,
        ], $data));

        if ($assignment->is_published) {
            $students = $assignment->klass?->students()->get() ?? collect();
            foreach ($students as $student) {
                $student->notify(new \App\Notifications\AssignmentPublished($assignment));
            }
        }

        return $assignment;
    }

    public function assignmentDetail(Assignment $assignment): array
    {
        $assignment->load(['klass.students', 'subject', 'submissions.student']);

        $byStudent = $assignment->submissions->keyBy('student_id');
        $rows = $assignment->klass->students->sortBy('name')->map(function ($student) use ($byStudent) {
            $sub = $byStudent->get($student->id);
            return [
                'student_id' => $student->id,
                'name' => $student->name,
                'submission_id' => $sub?->id,
                'status' => $sub?->status ?? 'pending',
                'score' => $sub?->score,
                'submitted_at' => $sub?->submitted_at?->diffForHumans(),
                'graded' => (bool) $sub?->graded_at,
            ];
        })->values()->all();

        return ['assignment' => $assignment, 'roster' => $rows];
    }

    public function gradeSubmission(AssignmentSubmission $sub, User $teacher, int $score, ?string $feedback): AssignmentSubmission
    {
        $sub->fill([
            'score' => max(0, $score),
            'feedback' => $feedback,
            'status' => 'graded',
            'graded_by' => $teacher->id,
            'graded_at' => now(),
        ])->save();

        $sub->loadMissing(['student', 'assignment']);
        $sub->student?->notify(new \App\Notifications\SubmissionGraded($sub));

        return $sub->fresh();
    }

    public function quizzesByTeacher(User $teacher): Collection
    {
        return Quiz::with(['subject', 'chapter'])
            ->withCount(['questions', 'attempts'])
            ->where('created_by', $teacher->id)
            ->latest()->get();
    }

    public function quizAnalytics(Quiz $quiz): array
    {
        $attempts = QuizAttempt::with('student')
            ->where('quiz_id', $quiz->id)
            ->where('status', 'submitted')->get();

        $total = $attempts->count();
        $avgPercent = $total > 0
            ? (int) round($attempts->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0))
            : 0;
        $passed = $attempts->filter(fn ($a) => $a->score >= $quiz->pass_marks)->count();

        return [
            'quiz' => $quiz->load(['subject', 'chapter']),
            'stats' => [
                'attempts' => $total,
                'avg_percent' => $avgPercent,
                'pass_rate' => $total > 0 ? (int) round($passed / $total * 100) : 0,
                'highest' => (int) ($attempts->max('score') ?? 0),
                'lowest' => (int) ($attempts->min('score') ?? 0),
            ],
            'attempts' => $attempts->sortByDesc('submitted_at')->values()->map(fn ($a) => [
                'id' => $a->id,
                'student' => $a->student?->name,
                'score' => $a->score,
                'total' => $a->total_marks,
                'percent' => $a->total_marks > 0 ? (int) round($a->score / $a->total_marks * 100) : 0,
                'submitted_at' => $a->submitted_at?->diffForHumans(),
            ])->all(),
        ];
    }

    /** Does this teacher teach any class the student is enrolled in? */
    public function teachesStudent(User $teacher, User $student): bool
    {
        $classIds = $this->classIdsFor($teacher);
        if ($classIds->isEmpty()) {
            return false;
        }

        return $student->enrolledClasses()->pluck('classes.id')->intersect($classIds)->isNotEmpty();
    }

    /**
     * Full student profile for the teacher: info, attendance, performance,
     * per-subject score bars, AI activity, and parent contacts.
     */
    public function studentProfile(User $student): array
    {
        $overview = $this->parents->childOverview($student);
        $performance = $this->parents->childPerformance($student);
        $attendance = $this->parents->childAttendance($student);

        // What the student has been asking the AI tutor (session title = first question).
        $aiActivity = AiChatSession::where('user_id', $student->id)
            ->withCount('messages')
            ->orderByDesc('last_message_at')->orderByDesc('updated_at')
            ->limit(12)->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'title' => $s->title ?: 'Untitled chat',
                'mode' => $s->mode,
                'messages_count' => $s->messages_count,
                'last_at' => ($s->last_message_at ?? $s->updated_at)?->diffForHumans(),
            ])->all();

        $parents = $student->parents()->get()->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'avatar' => $p->avatar,
            'relation' => $p->pivot?->relation,
            'phone' => $p->phone,
            'email' => $p->email,
        ])->all();

        return [
            'student' => $student->loadMissing('school'),
            'stats' => $overview['stats'],
            'recent_lessons' => $overview['recent_lessons'],
            'recent_quizzes' => $overview['recent_quizzes'],
            'subjects' => $performance['by_subject'],
            'overall_avg' => $performance['overall_avg'],
            'attendance' => $attendance,
            'ai_activity' => $aiActivity,
            'parents' => $parents,
        ];
    }

    public function teachesClass(User $teacher, Klass $class): bool
    {
        if ($class->class_teacher_id === $teacher->id) {
            return true;
        }

        return DB::table('class_subject')
            ->where('class_id', $class->id)
            ->where('teacher_id', $teacher->id)
            ->exists();
    }

    protected function classIdsFor(User $teacher)
    {
        $owned = Klass::where('class_teacher_id', $teacher->id)->pluck('id');
        $assigned = DB::table('class_subject')->where('teacher_id', $teacher->id)->pluck('class_id');

        return $owned->merge($assigned)->unique()->values();
    }
}
