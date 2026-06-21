<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Resources\SubjectResource;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentHomeController extends ApiController
{
    public function __construct(protected StudentService $service) {}

    public function home(Request $request): JsonResponse
    {
        $data = $this->service->dashboard($request->user());
        $data['subjects'] = SubjectResource::collection($data['subjects'])->resolve($request);

        return $this->ok($data);
    }

    public function profile(Request $request): JsonResponse
    {
        return $this->ok($this->service->profileSummary($request->user()));
    }
}
