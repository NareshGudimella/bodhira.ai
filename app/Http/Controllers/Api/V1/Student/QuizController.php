<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends ApiController
{
    public function __construct(protected StudentService $service) {}

    public function index(Request $request): JsonResponse
    {
        return $this->ok($this->service->upcomingQuizzes($request->user(), 20));
    }

    public function show(Request $request, Quiz $quiz): JsonResponse
    {
        $quiz->load(['subject', 'chapter', 'questions']);

        return $this->ok(new QuizResource($quiz));
    }

    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        $attempt = $this->service->startAttempt($request->user(), $quiz);

        $quiz->load(['subject', 'questions']);

        return $this->ok([
            'attempt' => [
                'id' => $attempt->id,
                'status' => $attempt->status,
                'started_at' => $attempt->started_at?->toIso8601String(),
            ],
            'quiz' => new QuizResource($quiz),
        ], 'Attempt started.');
    }

    public function answer(Request $request, QuizAttempt $attempt): JsonResponse
    {
        $this->guardAttempt($request, $attempt);

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'answer' => ['required', 'array'],
        ]);

        $ans = $this->service->recordAnswer($attempt, (int) $data['question_id'], $data['answer']);

        return $this->ok([
            'question_id' => $ans->question_id,
            'is_correct' => $ans->is_correct,
            'marks_awarded' => $ans->marks_awarded,
        ], 'Answer recorded.');
    }

    public function submit(Request $request, QuizAttempt $attempt): JsonResponse
    {
        $this->guardAttempt($request, $attempt);

        $result = $this->service->submitAttempt($attempt);

        return $this->ok([
            'attempt_id' => $result->id,
            'score' => $result->score,
            'total_marks' => $result->total_marks,
            'percent' => $result->total_marks > 0 ? (int) round($result->score / $result->total_marks * 100) : 0,
            'submitted_at' => $result->submitted_at?->toIso8601String(),
        ], 'Quiz submitted.');
    }

    protected function guardAttempt(Request $request, QuizAttempt $attempt): void
    {
        if ($attempt->student_id !== $request->user()->id) {
            abort(403, 'Not your attempt.');
        }
        if ($attempt->status !== 'in_progress') {
            abort(422, 'Attempt is not open.');
        }
    }
}
