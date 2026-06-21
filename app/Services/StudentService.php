<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\User;
use App\Support\BadgeCatalog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class StudentService
{
    public function dashboard(User $student): array
    {
        $student->loadMissing('school');

        $totalLessons = $this->totalLessonsForStudent($student);
        $completed = LessonProgress::where('student_id', $student->id)
            ->where('status', 'completed')->count();
        $streak = $this->computeStreak($student);
        $xp = $this->computeXp($student);
        $continue = $this->continueLearning($student, 30);
        $upcomingQuizzes = $this->upcomingQuizzes($student, 3);
        $subjects = $this->subjectsForStudent($student);

        return [
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'grade' => $student->grade,
                'avatar' => $student->avatar,
                'school' => $student->school?->name,
            ],
            'stats' => [
                'streak_days' => $streak,
                'subjects_count' => $subjects->count(),
                'xp' => $xp,
                'lessons_completed' => $completed,
                'lessons_total' => $totalLessons,
                'completion_percent' => $totalLessons > 0 ? (int) round($completed / $totalLessons * 100) : 0,
            ],
            'continue_learning' => $continue,
            'subjects' => $subjects,
            'upcoming_quizzes' => $upcomingQuizzes,
        ];
    }

    /**
     * Performance overview for the dashboard stats panel:
     * overall score ring, quiz/assignment/test counters,
     * weekly activity bars and per-subject score bars.
     */
    public function performanceStats(User $student): array
    {
        $attempts = QuizAttempt::with('quiz.subject')
            ->where('student_id', $student->id)
            ->where('status', 'submitted')
            ->get();

        $pct = fn ($a) => $a->total_marks > 0 ? ($a->score / $a->total_marks) * 100 : 0;

        $quizzesTaken = $attempts->count();
        $overall = $quizzesTaken > 0 ? (int) round($attempts->avg($pct)) : 0;
        $testsPassed = $attempts->filter(fn ($a) => $a->quiz && $a->score >= $a->quiz->pass_marks)->count();

        // Assignments submitted vs assigned across the student's classes.
        $classIds = $student->enrolledClasses()->pluck('classes.id');
        $assignTotal = Assignment::whereIn('class_id', $classIds)->where('is_published', true)->count();
        $assignDone = AssignmentSubmission::where('student_id', $student->id)
            ->where('status', 'submitted')->count();

        // Per-subject average score (top 6).
        $subjectScores = $attempts->groupBy(fn ($a) => $a->quiz?->subject_id)
            ->filter(fn ($grp, $sid) => (bool) $sid)
            ->map(function ($grp) use ($pct) {
                $subject = $grp->first()->quiz->subject;

                return [
                    'name' => $subject?->name ?? 'Subject',
                    'color' => $subject?->color ?: '#C49560',
                    'icon' => $subject?->icon ?: '📘',
                    'percent' => (int) round($grp->avg($pct)),
                ];
            })
            ->sortByDesc('percent')->take(6)->values()->all();

        // Weekly performance — avg quiz score per weekday, falling back to
        // lesson-completion activity so the chart is never empty.
        $labels = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
        $start = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $weekly = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $dayAttempts = $attempts->filter(fn ($a) => $a->submitted_at && Carbon::parse($a->submitted_at)->isSameDay($day));

            if ($dayAttempts->isNotEmpty()) {
                $value = (int) round($dayAttempts->avg($pct));
            } else {
                $lessons = LessonProgress::where('student_id', $student->id)
                    ->where('status', 'completed')
                    ->whereDate('completed_at', $day->toDateString())->count();
                $value = min(100, $lessons * 20);
            }

            $weekly[] = ['label' => $labels[$i], 'value' => $value];
        }

        return [
            'overall_score' => $overall,
            'quizzes_taken' => $quizzesTaken,
            'assignments_done' => $assignDone,
            'assignments_total' => $assignTotal,
            'tests_passed' => $testsPassed,
            'tests_total' => $quizzesTaken,
            'weekly' => $weekly,
            'subject_scores' => $subjectScores,
        ];
    }

    /**
     * Completion + quiz unlock state for a chapter ("topic"):
     * which lessons the student finished, whether the whole chapter is done,
     * the chapter's published quiz (if any) and the student's last attempt.
     */
    public function chapterQuizState(User $student, Chapter $chapter, Collection $lessons): array
    {
        $completedIds = LessonProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->where('status', 'completed')
            ->pluck('lesson_id')->all();

        $allCompleted = $lessons->isNotEmpty() && count($completedIds) >= $lessons->count();

        $quiz = Quiz::where('chapter_id', $chapter->id)
            ->where('is_published', true)
            ->withCount('questions')
            ->first();

        $attempt = null;
        if ($quiz) {
            $attempt = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('student_id', $student->id)
                ->where('status', 'submitted')
                ->latest('submitted_at')->first();
        }

        return [
            'completed_ids' => $completedIds,
            'all_completed' => $allCompleted,
            'quiz' => $quiz,
            'attempt' => $attempt,
        ];
    }

    /**
     * Visibility rules:
     *  - A subject owned by the student's school (B2B school-authored)
     *  - OR a subject owned by the student's syllabus (B2C platform content)
     *  - OR a subject owned by a syllabus the student's school opted into (B2B + Platform)
     */
    public function subjectsForStudent(User $student): Collection
    {
        $optedSyllabusIds = collect();
        if ($student->school_id) {
            $optedSyllabusIds = \App\Models\Syllabus::query()
                ->whereHas('schools', fn ($q) => $q->where('schools.id', $student->school_id))
                ->pluck('id');
        }

        $syllabusIds = $optedSyllabusIds->all();
        if ($student->syllabus_id) {
            $syllabusIds[] = $student->syllabus_id;
        }
        $syllabusIds = array_values(array_unique($syllabusIds));

        $query = Subject::query()->where('is_active', true)
            ->where(function ($q) use ($student, $syllabusIds) {
                if ($student->school_id) {
                    $q->orWhere('school_id', $student->school_id);
                }
                if (! empty($syllabusIds)) {
                    $q->orWhereIn('syllabus_id', $syllabusIds);
                }
                if (! $student->school_id && empty($syllabusIds)) {
                    // No school AND no syllabus — show nothing rather than the whole table.
                    $q->whereRaw('1 = 0');
                }
            });

        if ($student->grade) {
            $query->where(function ($q) use ($student) {
                $q->where('grade', $student->grade)->orWhereNull('grade');
            });
        }

        return $query->orderBy('sort_order')->orderBy('name')->get();
    }

    public function chaptersFor(Subject $subject): Collection
    {
        return $subject->chapters()->where('is_published', true)->get();
    }

    public function lessonsFor(Chapter $chapter): Collection
    {
        return $chapter->lessons()->where('is_published', true)->get();
    }

    public function lessonDetail(User $student, Lesson $lesson): array
    {
        $progress = LessonProgress::firstOrNew([
            'student_id' => $student->id,
            'lesson_id' => $lesson->id,
        ]);

        $lesson->load('chapter.subject');

        return [
            'lesson' => $lesson,
            'progress' => [
                'status' => $progress->status ?? 'not_started',
                'watched_seconds' => (int) ($progress->watched_seconds ?? 0),
                'progress_percent' => (int) ($progress->progress_percent ?? 0),
            ],
            'siblings' => $lesson->chapter->lessons()
                ->where('is_published', true)
                ->orderBy('sort_order')->get(['id', 'title', 'type', 'sort_order']),
        ];
    }

    public function recordProgress(User $student, Lesson $lesson, int $watchedSeconds, ?bool $completed = null): LessonProgress
    {
        $progress = LessonProgress::firstOrNew([
            'student_id' => $student->id,
            'lesson_id' => $lesson->id,
        ]);

        $duration = max(1, (int) $lesson->duration_sec);
        $percent = min(100, (int) round(($watchedSeconds / $duration) * 100));

        $progress->watched_seconds = max((int) $progress->watched_seconds, $watchedSeconds);
        $progress->progress_percent = max((int) $progress->progress_percent, $percent);
        $progress->last_viewed_at = now();

        $isCompleted = $completed ?? ($percent >= 90);
        if ($isCompleted) {
            $progress->status = 'completed';
            $progress->completed_at = $progress->completed_at ?? now();
            $progress->progress_percent = 100;
        } else {
            $progress->status = $progress->status === 'completed' ? 'completed' : 'in_progress';
        }

        $progress->save();

        return $progress;
    }

    public function continueLearning(User $student, int $limit = 4): array
    {
        return LessonProgress::with('lesson.chapter.subject')
            ->where('student_id', $student->id)
            ->where('status', '!=', 'completed')
            ->orderByDesc('last_viewed_at')
            ->limit($limit)->get()
            ->map(fn ($p) => [
                'lesson_id' => $p->lesson_id,
                'title' => $p->lesson?->title,
                'subject' => $p->lesson?->chapter?->subject?->name,
                'chapter' => $p->lesson?->chapter?->title,
                'type' => $p->lesson?->type,
                'progress_percent' => (int) $p->progress_percent,
                'last_viewed_at' => $p->last_viewed_at?->diffForHumans(),
            ])->values()->all();
    }

    public function upcomingQuizzes(User $student, int $limit = 5): array
    {
        $subjectIds = $this->subjectsForStudent($student)->pluck('id');

        $attempted = QuizAttempt::where('student_id', $student->id)
            ->whereIn('status', ['in_progress', 'submitted'])
            ->pluck('quiz_id');

        return Quiz::with('subject', 'chapter')
            ->whereIn('subject_id', $subjectIds)
            ->where('is_published', true)
            ->whereNotIn('id', $attempted)
            ->orderBy('created_at', 'desc')
            ->limit($limit)->get()
            ->map(fn ($q) => [
                'id' => $q->id,
                'title' => $q->title,
                'subject' => $q->subject?->name,
                'chapter' => $q->chapter?->title,
                'duration_min' => $q->duration_min,
                'total_marks' => $q->total_marks,
                'questions_count' => $q->questions()->count(),
            ])->values()->all();
    }

    public function startAttempt(User $student, Quiz $quiz): QuizAttempt
    {
        $existing = QuizAttempt::where('student_id', $student->id)
            ->where('quiz_id', $quiz->id)
            ->where('status', 'in_progress')->first();

        if ($existing) {
            return $existing;
        }

        return QuizAttempt::create([
            'student_id' => $student->id,
            'quiz_id' => $quiz->id,
            'status' => 'in_progress',
            'total_marks' => $quiz->total_marks,
            'started_at' => now(),
        ]);
    }

    public function recordAnswer(QuizAttempt $attempt, int $questionId, array $answer): QuizAnswer
    {
        $question = $attempt->quiz->questions()->findOrFail($questionId);

        $isCorrect = $this->isAnswerCorrect($question->correct_answer ?? [], $answer);

        return QuizAnswer::updateOrCreate(
            ['attempt_id' => $attempt->id, 'question_id' => $question->id],
            [
                'answer' => $answer,
                'is_correct' => $isCorrect,
                'marks_awarded' => $isCorrect ? $question->marks : 0,
            ]
        );
    }

    public function submitAttempt(QuizAttempt $attempt): QuizAttempt
    {
        $score = (int) $attempt->answers()->sum('marks_awarded');
        $attempt->fill([
            'status' => 'submitted',
            'score' => $score,
            'submitted_at' => now(),
        ])->save();

        return $attempt->fresh();
    }

    /**
     * Evaluate a submitted attempt, award any newly-earned badges, and return
     * a celebration payload (or null when the student didn't pass / earned
     * nothing new). Each badge is granted at most once per student.
     */
    public function awardQuizBadges(User $student, QuizAttempt $attempt): ?array
    {
        $attempt->loadMissing('quiz.subject');
        $quiz = $attempt->quiz;
        if (! $quiz) {
            return null;
        }

        $total  = (int) $attempt->total_marks;
        $pct    = $total > 0 ? round($attempt->score / $total * 100) : 0;
        $passed = $attempt->score >= $quiz->pass_marks;
        if (! $passed) {
            return null;
        }

        $seconds = ($attempt->started_at && $attempt->submitted_at)
            ? $attempt->started_at->diffInSeconds($attempt->submitted_at) : null;
        $fast = $seconds !== null && $quiz->duration_min
            && $seconds < ($quiz->duration_min * 60 * 0.5);

        // First-ever submitted quiz?
        $priorCount = QuizAttempt::where('student_id', $student->id)
            ->where('status', 'submitted')->where('id', '!=', $attempt->id)->count();

        // ── Decide which badge keys this attempt qualifies for ──
        $keys = [];
        if ($priorCount === 0) {
            $keys[] = 'first_steps';
        }
        if ($pct >= 100 && $fast) {
            $keys[] = 'flawless_combo';
        } elseif ($pct >= 100) {
            $keys[] = 'perfect_score';
        } elseif ($pct >= 90) {
            $keys[] = 'quiz_conqueror';
        } elseif ($pct >= 80) {
            $keys[] = 'sharp_mind';
        } else {
            $keys[] = 'quiz_winner';
        }
        if ($fast && $pct < 100) {
            $keys[] = 'fast_finisher';
        }

        // Subject mastery (only on strong passes)
        if ($pct >= 80) {
            $subject = strtolower((string) $quiz->subject?->name);
            if (str_contains($subject, 'math')) {
                $keys[] = 'number_ninja';
            } elseif (str_contains($subject, 'science')) {
                $keys[] = 'logic_explorer';
            } elseif (str_contains($subject, 'english') || str_contains($subject, 'language')) {
                $keys[] = 'word_wizard';
            } else {
                $keys[] = 'concept_master';
            }
        }

        // ── Filter out already-earned, then award ──
        $owned = Achievement::where('student_id', $student->id)
            ->whereIn('kind', $keys)->pluck('kind')->all();
        $newKeys = array_values(array_diff(array_unique($keys), $owned));
        if (empty($newKeys)) {
            return null;
        }

        $newBadges = [];
        foreach ($newKeys as $key) {
            $b = BadgeCatalog::get($key);
            if (! $b) {
                continue;
            }
            Achievement::create([
                'student_id' => $student->id,
                'kind'       => $key,
                'title'      => $b['title'],
                'icon'       => $b['icon'],
                'meta'       => ['tier' => $b['tier'], 'xp' => $b['xp'], 'desc' => $b['desc'], 'quiz_id' => $quiz->id],
                'earned_at'  => now(),
            ]);
            $newBadges[] = $b;
        }

        // Headline = highest tier among newly earned (ties keep list order).
        usort($newBadges, fn ($a, $b) => BadgeCatalog::tierRank($b['tier']) <=> BadgeCatalog::tierRank($a['tier']));
        $headline = $newBadges[0];
        $xpEarned = array_sum(array_column($newBadges, 'xp'));

        // Level progress (70 XP per level, matching the dashboard).
        $xp = $this->computeXp($student);
        $levelSize = 70;
        $level  = intdiv($xp, $levelSize);
        $into   = $xp % $levelSize;
        $newPct = (int) round($into / $levelSize * 100);
        $prevPct = max(0, (int) round(max(0, $into - ($xpEarned / 10)) / $levelSize * 100));

        return [
            'headline' => $headline,
            'badges'   => $newBadges,
            'xp'       => $xpEarned,
            'score_percent' => (int) $pct,
            'progress' => ['level' => $level, 'from' => $prevPct, 'to' => $newPct],
        ];
    }

    public function profileSummary(User $student): array
    {
        $student->loadMissing('school');

        $attempts = QuizAttempt::where('student_id', $student->id)
            ->where('status', 'submitted')->get();
        $totalAttempts = $attempts->count();
        $avgScore = $totalAttempts > 0
            ? round($attempts->sum(fn ($a) => $a->total_marks > 0 ? ($a->score / $a->total_marks) * 100 : 0) / $totalAttempts)
            : 0;

        return [
            'student' => $student,
            'lessons_completed' => LessonProgress::where('student_id', $student->id)->where('status', 'completed')->count(),
            'quizzes_attempted' => $totalAttempts,
            'avg_score_percent' => (int) $avgScore,
            'streak_days' => $this->computeStreak($student),
            'xp' => $this->computeXp($student),
            'achievements' => $student->achievements()->latest('earned_at')->limit(6)->get(),
        ];
    }

    protected function totalLessonsForStudent(User $student): int
    {
        $subjectIds = $this->subjectsForStudent($student)->pluck('id');
        if ($subjectIds->isEmpty()) {
            return 0;
        }

        return Lesson::whereHas('chapter', fn ($q) => $q->whereIn('subject_id', $subjectIds))
            ->where('is_published', true)->count();
    }

    protected function computeStreak(User $student): int
    {
        $dates = LessonProgress::where('student_id', $student->id)
            ->whereNotNull('last_viewed_at')
            ->orderByDesc('last_viewed_at')
            ->pluck('last_viewed_at')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()->values();

        $streak = 0;
        $cursor = Carbon::today();
        foreach ($dates as $date) {
            if ($date === $cursor->toDateString()) {
                $streak++;
                $cursor->subDay();
            } elseif ($date === $cursor->copy()->subDay()->toDateString()) {
                $streak++;
                $cursor->subDays(2);
            } else {
                break;
            }
        }

        return $streak;
    }

    protected function computeXp(User $student): int
    {
        $lessonXp = LessonProgress::where('student_id', $student->id)
            ->where('status', 'completed')->count() * 50;
        $quizXp = (int) QuizAttempt::where('student_id', $student->id)
            ->where('status', 'submitted')->sum('score') * 10;

        return $lessonXp + $quizXp;
    }

    protected function isAnswerCorrect(array $correct, array $given): bool
    {
        sort($correct);
        sort($given);

        return $correct === $given;
    }
}
