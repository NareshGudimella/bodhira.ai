<?php

namespace App\Http\Controllers\Api\V1\Parent;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\User;
use App\Services\ParentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ParentApiController extends ApiController
{
    public function __construct(protected ParentService $service) {}

    public function home(Request $request): JsonResponse
    {
        return $this->ok($this->service->dashboard($request->user()));
    }

    public function children(Request $request): JsonResponse
    {
        return $this->ok($this->service->childrenOf($request->user())->map(fn ($c) => [
            'id' => $c->id,
            'name' => $c->name,
            'grade' => $c->grade,
            'relation' => $c->pivot?->relation,
        ]));
    }

    public function child(Request $request, User $student): JsonResponse
    {
        $this->guard($request, $student);
        return $this->ok($this->service->childOverview($student));
    }

    public function attendance(Request $request, User $student): JsonResponse
    {
        $this->guard($request, $student);
        $month = $request->filled('month') ? Carbon::parse($request->string('month').'-01') : null;
        return $this->ok($this->service->childAttendance($student, $month));
    }

    public function performance(Request $request, User $student): JsonResponse
    {
        $this->guard($request, $student);
        return $this->ok($this->service->childPerformance($student));
    }

    public function assignments(Request $request, User $student): JsonResponse
    {
        $this->guard($request, $student);
        return $this->ok($this->service->childAssignments($student));
    }

    protected function guard(Request $request, User $student): void
    {
        if (! $this->service->guardChild($request->user(), $student)) {
            abort(403, 'You are not linked to this student.');
        }
    }
}
