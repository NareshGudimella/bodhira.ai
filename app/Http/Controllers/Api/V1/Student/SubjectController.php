<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Resources\ChapterResource;
use App\Http\Resources\SubjectResource;
use App\Models\Subject;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends ApiController
{
    public function __construct(protected StudentService $service) {}

    public function index(Request $request): JsonResponse
    {
        $subjects = $this->service->subjectsForStudent($request->user())
            ->loadCount(['chapters' => fn ($q) => $q->where('is_published', true)]);

        return $this->ok(SubjectResource::collection($subjects));
    }

    public function show(Request $request, Subject $subject): JsonResponse
    {
        $this->authorizeSubject($request, $subject);

        $chapters = $this->service->chaptersFor($subject)
            ->loadCount(['lessons' => fn ($q) => $q->where('is_published', true)]);

        return $this->ok([
            'subject' => new SubjectResource($subject),
            'chapters' => ChapterResource::collection($chapters)->resolve($request),
        ]);
    }

    protected function authorizeSubject(Request $request, Subject $subject): void
    {
        $user = $request->user();
        if ($subject->school_id && $user->school_id && $subject->school_id !== $user->school_id) {
            abort(403, 'Subject not available for your school.');
        }
        if ($subject->grade && $user->grade && $subject->grade !== $user->grade) {
            abort(403, 'Subject not for your grade.');
        }
    }
}
