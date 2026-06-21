<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Resources\LessonResource;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonController extends ApiController
{
    public function __construct(protected StudentService $service) {}

    public function index(Request $request, Chapter $chapter): JsonResponse
    {
        $lessons = $this->service->lessonsFor($chapter);

        return $this->ok([
            'chapter' => [
                'id' => $chapter->id,
                'title' => $chapter->title,
                'subject_id' => $chapter->subject_id,
            ],
            'lessons' => LessonResource::collection($lessons)->resolve($request),
        ]);
    }

    public function show(Request $request, Lesson $lesson): JsonResponse
    {
        $detail = $this->service->lessonDetail($request->user(), $lesson);

        return $this->ok([
            'lesson' => (new LessonResource($detail['lesson']))->resolve($request),
            'progress' => $detail['progress'],
            'siblings' => $detail['siblings']->map(fn ($s) => [
                'id' => $s->id,
                'title' => $s->title,
                'type' => $s->type,
            ]),
        ]);
    }

    public function progress(Request $request, Lesson $lesson): JsonResponse
    {
        $data = $request->validate([
            'watched_seconds' => ['required', 'integer', 'min:0'],
            'completed' => ['nullable', 'boolean'],
        ]);

        $progress = $this->service->recordProgress(
            $request->user(),
            $lesson,
            (int) $data['watched_seconds'],
            $data['completed'] ?? null
        );

        return $this->ok([
            'status' => $progress->status,
            'watched_seconds' => (int) $progress->watched_seconds,
            'progress_percent' => (int) $progress->progress_percent,
        ], 'Progress saved.');
    }
}
