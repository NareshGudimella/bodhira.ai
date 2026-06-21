<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class ParentService
{
    public function dashboard(User $parent): array
    {
        $children = $this->childrenOf($parent);

        $alerts = [];
        $childCards = $children->map(function ($child) use (&$alerts) {
            $summary = $this->childSummary($child);

            if ($summary['attendance_percent'] < 75 && $summary['attendance_total'] > 0) {
                $alerts[] = ['type' => 'attendance', 'child' => $child->name, 'message' => "Attendance dropped to {$summary['attendance_percent']}%"];
            }
            if ($summary['avg_quiz_percent'] < 50 && $summary['quizzes_attempted'] > 0) {
                $alerts[] = ['type' => 'performance', 'child' => $child->name, 'message' => "Average quiz score is {$summary['avg_quiz_percent']}%"];
            }
            if ($summary['pending_assignments'] > 0) {
                $alerts[] = ['type' => 'assignment', 'child' => $child->name, 'message' => "{$summary['pending_assignments']} assignment(s) pending"];
            }

            return [
                'id' => $child->id,
                'name' => $child->name,
                'grade' => $child->grade,
                'avatar_letter' => strtoupper(mb_substr($child->name, 0, 1)),
                'relation' => $child->pivot?->relation,
                'school' => $child->school?->name,
                'stats' => $summary,
            ];
        })->all();

        return [
            'parent' => [
                'id' => $parent->id,
                'name' => $parent->name,
                'children_count' => $children->count(),
            ],
            'children' => $childCards,
            'alerts' => $alerts,
        ];
    }

    public function childrenOf(User $parent): Collection
    {
        return $parent->children()->with('school')->get();
    }

    public function childOverview(User $student): array
    {
        $summary = $this->childSummary($student);

        $recentLessons = LessonProgress::with('lesson.chapter.subject')
            ->where('student_id', $student->id)
            ->latest('last_viewed_at')
            ->limit(5)->get()
            ->map(fn ($p) => [
                'title' => $p->lesson?->title,
                'subject' => $p->lesson?->chapter?->subject?->name,
                'status' => $p->status,
                'progress' => (int) $p->progress_percent,
                'last_viewed_at' => $p->last_viewed_at?->diffForHumans(),
            ])->all();

        $recentQuizzes = QuizAttempt::with('quiz.subject')
            ->where('student_id', $student->id)
            ->where('status', 'submitted')
            ->latest('submitted_at')->limit(5)->get()
            ->map(fn ($a) => [
                'title' => $a->quiz?->title,
                'subject' => $a->quiz?->subject?->name,
                'score' => $a->score,
                'total' => $a->total_marks,
                'percent' => $a->total_marks > 0 ? (int) round($a->score / $a->total_marks * 100) : 0,
                'submitted_at' => $a->submitted_at?->diffForHumans(),
            ])->all();

        return [
            'student' => $student->load('school'),
            'stats' => $summary,
            'recent_lessons' => $recentLessons,
            'recent_quizzes' => $recentQuizzes,
        ];
    }

    public function childAttendance(User $student, ?Carbon $month = null): array
    {
        $month ??= Carbon::now()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        $rows = Attendance::where('student_id', $student->id)
            ->whereBetween('date', [$month, $end])
            ->orderBy('date')->get();

        $present = $rows->where('status', 'present')->count();
        $absent = $rows->where('status', 'absent')->count();
        $late = $rows->where('status', 'late')->count();
        $excused = $rows->where('status', 'excused')->count();
        $total = $rows->count();

        return [
            'student' => $student,
            'month' => $month->format('Y-m'),
            'month_label' => $month->format('F Y'),
            'totals' => [
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'excused' => $excused,
                'total' => $total,
                'percent' => $total > 0 ? (int) round($present / $total * 100) : 0,
            ],
            'records' => $rows->map(fn ($r) => [
                'date' => $r->date->toDateString(),
                'date_label' => $r->date->format('D, M j'),
                'status' => $r->status,
                'remarks' => $r->remarks,
            ])->all(),
        ];
    }

    public function childPerformance(User $student): array
    {
        $attempts = QuizAttempt::with('quiz.subject')
            ->where('student_id', $student->id)
            ->where('status', 'submitted')->get();

        $bySubject = $attempts->groupBy(fn ($a) => $a->quiz?->subject?->id ?? 0)
            ->map(function ($group, $subjectId) {
                $first = $group->first();
                $subject = $first->quiz?->subject;
                $avgPercent = (int) round($group->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0));

                return [
                    'subject_id' => $subjectId,
                    'subject' => $subject?->name ?? 'Unknown',
                    'icon' => $subject?->icon,
                    'color' => $subject?->color,
                    'attempts' => $group->count(),
                    'avg_percent' => $avgPercent,
                    'highest' => (int) $group->max('score'),
                    'rating' => match (true) {
                        $avgPercent >= 75 => 'strong',
                        $avgPercent >= 50 => 'fair',
                        default => 'weak',
                    },
                ];
            })->sortBy('avg_percent')->values()->all();

        $progressBySubject = LessonProgress::with('lesson.chapter.subject')
            ->where('student_id', $student->id)
            ->get()
            ->groupBy(fn ($p) => $p->lesson?->chapter?->subject?->id ?? 0)
            ->map(function ($group) {
                $first = $group->first();
                $subject = $first->lesson?->chapter?->subject;
                $completed = $group->where('status', 'completed')->count();

                return [
                    'subject' => $subject?->name ?? 'Unknown',
                    'started' => $group->count(),
                    'completed' => $completed,
                ];
            })->values()->all();

        return [
            'student' => $student,
            'by_subject' => $bySubject,
            'progress' => $progressBySubject,
            'overall_avg' => $attempts->count() > 0
                ? (int) round($attempts->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0))
                : 0,
        ];
    }

    public function childAssignments(User $student): array
    {
        $classIds = $student->enrolledClasses()->pluck('classes.id');

        $assignments = Assignment::with(['subject', 'klass'])
            ->whereIn('class_id', $classIds)
            ->where('is_published', true)
            ->latest('due_date')->get();

        $subs = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()->keyBy('assignment_id');

        $rows = $assignments->map(function ($a) use ($subs) {
            $sub = $subs->get($a->id);
            $status = $sub?->status ?? ($a->due_date && $a->due_date->isPast() ? 'missed' : 'pending');

            return [
                'id' => $a->id,
                'title' => $a->title,
                'subject' => $a->subject?->name,
                'class' => $a->klass?->label,
                'due_date' => $a->due_date?->format('M j, Y'),
                'max_marks' => $a->max_marks,
                'status' => $status,
                'score' => $sub?->score,
                'feedback' => $sub?->feedback,
                'submitted_at' => $sub?->submitted_at?->diffForHumans(),
            ];
        })->all();

        return [
            'student' => $student,
            'assignments' => $rows,
            'totals' => [
                'total' => count($rows),
                'graded' => collect($rows)->where('status', 'graded')->count(),
                'submitted' => collect($rows)->where('status', 'submitted')->count(),
                'pending' => collect($rows)->where('status', 'pending')->count(),
                'missed' => collect($rows)->where('status', 'missed')->count(),
            ],
        ];
    }

    public function guardChild(User $parent, User $student): bool
    {
        return $parent->children()->where('users.id', $student->id)->exists();
    }

    protected function childSummary(User $student): array
    {
        $attendance = Attendance::where('student_id', $student->id)->get();
        $present = $attendance->where('status', 'present')->count();
        $attTotal = $attendance->count();

        $attempts = QuizAttempt::where('student_id', $student->id)
            ->where('status', 'submitted')->get();
        $avgPercent = $attempts->count() > 0
            ? (int) round($attempts->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0))
            : 0;

        $classIds = $student->enrolledClasses()->pluck('classes.id');
        $assignmentIds = Assignment::whereIn('class_id', $classIds)
            ->where('is_published', true)->pluck('id');
        $submitted = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $assignmentIds)->pluck('assignment_id');
        $pending = $assignmentIds->diff($submitted)->count();

        $lessons = LessonProgress::where('student_id', $student->id)->count();
        $lessonsCompleted = LessonProgress::where('student_id', $student->id)
            ->where('status', 'completed')->count();

        return [
            'attendance_total' => $attTotal,
            'attendance_present' => $present,
            'attendance_percent' => $attTotal > 0 ? (int) round($present / $attTotal * 100) : 0,
            'quizzes_attempted' => $attempts->count(),
            'avg_quiz_percent' => $avgPercent,
            'pending_assignments' => $pending,
            'lessons_started' => $lessons,
            'lessons_completed' => $lessonsCompleted,
        ];
    }
}
