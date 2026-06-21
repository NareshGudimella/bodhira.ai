<?php

namespace App\Http\Controllers\Api\V1\Teacher;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Klass;
use App\Models\Quiz;
use App\Services\TeacherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TeacherController extends ApiController
{
    public function __construct(protected TeacherService $service) {}

    public function home(Request $request): JsonResponse
    {
        return $this->ok($this->service->dashboard($request->user()));
    }

    public function classes(Request $request): JsonResponse
    {
        $classes = $this->service->classesTaught($request->user());

        return $this->ok($classes->map(fn ($c) => [
            'id' => $c->id,
            'label' => $c->label,
            'grade' => $c->grade,
            'section' => $c->section,
            'students_count' => $c->students_count,
            'academic_year' => $c->academic_year,
        ]));
    }

    public function classShow(Request $request, Klass $class): JsonResponse
    {
        $this->guardClass($request, $class);

        return $this->ok($this->service->classDetail($class));
    }

    public function attendance(Request $request, Klass $class): JsonResponse
    {
        $this->guardClass($request, $class);

        $date = $request->date('date') ?? today();

        return $this->ok($this->service->attendanceFor($class, $date));
    }

    public function saveAttendance(Request $request, Klass $class): JsonResponse
    {
        $this->guardClass($request, $class);

        $data = $request->validate([
            'date' => ['required', 'date'],
            'records' => ['required', 'array'],
            'records.*' => ['required', 'in:present,absent,late,excused'],
        ]);

        $count = $this->service->saveAttendance(
            $class,
            $request->user(),
            Carbon::parse($data['date']),
            $data['records']
        );

        return $this->ok(['saved' => $count], 'Attendance saved.');
    }

    public function assignments(Request $request): JsonResponse
    {
        return $this->ok($this->service->assignmentsByTeacher($request->user())->map(fn ($a) => [
            'id' => $a->id,
            'title' => $a->title,
            'class' => $a->klass?->label,
            'subject' => $a->subject?->name,
            'due_date' => $a->due_date?->toIso8601String(),
            'max_marks' => $a->max_marks,
            'submissions_count' => $a->submissions_count,
            'is_published' => (bool) $a->is_published,
        ]));
    }

    public function createAssignment(Request $request): JsonResponse
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'attachment_url' => ['nullable', 'url'],
            'due_date' => ['nullable', 'date'],
            'max_marks' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $class = Klass::findOrFail($data['class_id']);
        $this->guardClass($request, $class);

        $assignment = $this->service->createAssignment($request->user(), $data);

        return $this->ok(['id' => $assignment->id], 'Assignment created.', 201);
    }

    public function assignmentDetail(Request $request, Assignment $assignment): JsonResponse
    {
        if ($assignment->teacher_id !== $request->user()->id) {
            abort(403);
        }

        return $this->ok($this->service->assignmentDetail($assignment));
    }

    public function gradeSubmission(Request $request, AssignmentSubmission $submission): JsonResponse
    {
        if ($submission->assignment?->teacher_id !== $request->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0'],
            'feedback' => ['nullable', 'string'],
        ]);

        $sub = $this->service->gradeSubmission($submission, $request->user(), (int) $data['score'], $data['feedback'] ?? null);

        return $this->ok([
            'id' => $sub->id,
            'score' => $sub->score,
            'status' => $sub->status,
            'graded_at' => $sub->graded_at?->toIso8601String(),
        ], 'Submission graded.');
    }

    public function quizzes(Request $request): JsonResponse
    {
        return $this->ok($this->service->quizzesByTeacher($request->user())->map(fn ($q) => [
            'id' => $q->id,
            'title' => $q->title,
            'subject' => $q->subject?->name,
            'chapter' => $q->chapter?->title,
            'duration_min' => $q->duration_min,
            'total_marks' => $q->total_marks,
            'questions_count' => $q->questions_count,
            'attempts_count' => $q->attempts_count,
            'is_published' => (bool) $q->is_published,
        ]));
    }

    public function quizAnalytics(Request $request, Quiz $quiz): JsonResponse
    {
        if ($quiz->created_by !== $request->user()->id) {
            abort(403);
        }

        return $this->ok($this->service->quizAnalytics($quiz));
    }

    protected function guardClass(Request $request, Klass $class): void
    {
        if (! $this->service->teachesClass($request->user(), $class)) {
            abort(403, 'You do not teach this class.');
        }
    }
}
