<?php

namespace App\Http\Controllers\Api\V1\SuperAdmin;

use App\Enums\Role;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\School;
use App\Services\SuperAdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SuperAdminApiController extends ApiController
{
    public function __construct(protected SuperAdminService $service) {}

    public function home(): JsonResponse
    {
        return $this->ok($this->service->dashboard());
    }

    public function schools(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'suspended'])],
            'plan' => ['nullable', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $page = $this->service->paginatedSchools(
            $data['q'] ?? null,
            $data['status'] ?? null,
            $data['plan'] ?? null,
            (int) ($data['per_page'] ?? 20)
        );

        return $this->ok($page->getCollection()->map(fn ($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'code' => $s->code,
            'email' => $s->email,
            'plan' => $s->plan,
            'status' => $s->status,
            'users_count' => $s->users_count,
            'classes_count' => $s->classes_count,
            'plan_expires_at' => $s->plan_expires_at?->toDateString(),
        ]), null, 200, [
            'current_page' => $page->currentPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
        ]);
    }

    public function schoolShow(School $school): JsonResponse
    {
        return $this->ok($this->service->schoolDetail($school));
    }

    public function createSchool(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'code' => ['nullable', 'string', 'max:20', 'unique:schools,code'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'plan' => ['nullable', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'plan_expires_at' => ['nullable', 'date'],
        ]);
        $school = $this->service->createSchool($data);
        return $this->ok(['id' => $school->id, 'code' => $school->code], 'School created.', 201);
    }

    public function updateSchool(Request $request, School $school): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'plan' => ['nullable', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'plan_expires_at' => ['nullable', 'date'],
        ]);
        $this->service->updateSchool($school, $data);
        return $this->ok(['id' => $school->id], 'School updated.');
    }

    public function toggleSchool(School $school): JsonResponse
    {
        $s = $this->service->toggleSchoolStatus($school);
        return $this->ok(['status' => $s->status], 'Status toggled.');
    }

    public function users(Request $request): JsonResponse
    {
        $data = $request->validate([
            'role' => ['nullable', Rule::in(Role::values())],
            'school_id' => ['nullable', 'exists:schools,id'],
            'q' => ['nullable', 'string', 'max:120'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $page = $this->service->paginatedPlatformUsers(
            $data['role'] ?? null,
            isset($data['school_id']) ? (int) $data['school_id'] : null,
            $data['q'] ?? null,
            (int) ($data['per_page'] ?? 25)
        );

        return $this->ok($page->getCollection()->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role' => $u->role?->value,
            'school' => $u->school?->name,
            'status' => $u->status,
            'created_at' => $u->created_at?->toIso8601String(),
        ]), null, 200, [
            'current_page' => $page->currentPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
        ]);
    }

    public function revenue(): JsonResponse
    {
        return $this->ok($this->service->revenue());
    }

    public function aiUsage(): JsonResponse
    {
        return $this->ok($this->service->aiUsage());
    }

    public function health(): JsonResponse
    {
        return $this->ok($this->service->systemHealth());
    }
}
