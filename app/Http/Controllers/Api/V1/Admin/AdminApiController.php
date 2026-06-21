<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\Role;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Klass;
use App\Models\Subject;
use App\Models\User;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminApiController extends ApiController
{
    public function __construct(protected AdminService $service) {}

    public function home(Request $request): JsonResponse
    {
        return $this->ok($this->service->dashboard($request->user()));
    }

    public function users(Request $request): JsonResponse
    {
        $data = $request->validate([
            'role' => ['nullable', Rule::in(Role::values())],
            'q' => ['nullable', 'string', 'max:120'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $page = $this->service->paginatedUsers(
            $request->user(),
            $data['role'] ?? null,
            $data['q'] ?? null,
            (int) ($data['per_page'] ?? 20)
        );

        return $this->ok($page->getCollection()->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role' => $u->role?->value,
            'grade' => $u->grade,
            'status' => $u->status,
        ]), null, 200, [
            'current_page' => $page->currentPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
        ]);
    }

    public function createUser(Request $request): JsonResponse
    {
        $data = $this->validateUser($request);
        $user = $this->service->createUser($request->user(), $data);
        return $this->ok(['id' => $user->id], 'User created.', 201);
    }

    public function updateUser(Request $request, User $user): JsonResponse
    {
        $data = $this->validateUser($request, $user);
        $u = $this->service->updateUser($request->user(), $user, $data);
        return $this->ok(['id' => $u->id], 'User updated.');
    }

    public function toggleUser(Request $request, User $user): JsonResponse
    {
        $u = $this->service->toggleUserStatus($request->user(), $user);
        return $this->ok(['status' => $u->status], 'User status toggled.');
    }

    public function classes(Request $request): JsonResponse
    {
        $rows = $this->service->classesQuery($request->user())->get();
        return $this->ok($rows->map(fn ($c) => [
            'id' => $c->id,
            'label' => $c->label,
            'grade' => $c->grade,
            'section' => $c->section,
            'academic_year' => $c->academic_year,
            'class_teacher' => $c->classTeacher?->name,
            'students_count' => $c->students_count,
            'subjects_count' => $c->subjects_count,
        ]));
    }

    public function createClass(Request $request): JsonResponse
    {
        $data = $request->validate([
            'grade' => ['required', 'string', 'max:10'],
            'section' => ['required', 'string', 'max:10'],
            'academic_year' => ['nullable', 'string', 'max:9'],
            'class_teacher_id' => ['nullable', 'exists:users,id'],
        ]);
        $klass = $this->service->createClass($request->user(), $data);
        return $this->ok(['id' => $klass->id], 'Class created.', 201);
    }

    public function classShow(Request $request, Klass $class): JsonResponse
    {
        $data = $this->service->classDetail($request->user(), $class);
        $c = $data['class'];
        return $this->ok([
            'class' => [
                'id' => $c->id, 'label' => $c->label, 'grade' => $c->grade, 'section' => $c->section,
                'academic_year' => $c->academic_year, 'class_teacher' => $c->classTeacher?->name,
            ],
            'students' => $c->students->map(fn ($s) => [
                'id' => $s->id, 'name' => $s->name, 'roll_no' => $s->pivot?->roll_no,
            ]),
            'subjects' => $c->subjects->map(fn ($s) => [
                'id' => $s->id, 'name' => $s->name, 'teacher_id' => $s->pivot?->teacher_id,
            ]),
        ]);
    }

    public function enrollStudent(Request $request, Klass $class): JsonResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'roll_no' => ['nullable', 'string', 'max:20'],
        ]);
        $this->service->enrollStudent($request->user(), $class, (int) $data['student_id'], $data['roll_no'] ?? null);
        return $this->ok(null, 'Student enrolled.');
    }

    public function unenrollStudent(Request $request, Klass $class, User $student): JsonResponse
    {
        $this->service->unenrollStudent($request->user(), $class, $student->id);
        return $this->ok(null, 'Student removed.');
    }

    public function linkSubject(Request $request, Klass $class): JsonResponse
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
        ]);
        $this->service->linkSubject($request->user(), $class, (int) $data['subject_id'], $data['teacher_id'] ?? null);
        return $this->ok(null, 'Subject linked.');
    }

    public function unlinkSubject(Request $request, Klass $class, Subject $subject): JsonResponse
    {
        $this->service->unlinkSubject($request->user(), $class, $subject->id);
        return $this->ok(null, 'Subject unlinked.');
    }

    public function subjects(Request $request): JsonResponse
    {
        return $this->ok($this->service->subjectsList($request->user())->map(fn ($s) => [
            'id' => $s->id, 'name' => $s->name, 'slug' => $s->slug, 'grade' => $s->grade,
            'icon' => $s->icon, 'color' => $s->color, 'is_active' => (bool) $s->is_active,
            'chapters_count' => $s->chapters_count,
        ]));
    }

    public function createSubject(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'grade' => ['nullable', 'string', 'max:10'],
            'icon' => ['nullable', 'string', 'max:8'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);
        $s = $this->service->createSubject($request->user(), $data);
        return $this->ok(['id' => $s->id], 'Subject created.', 201);
    }

    public function updateSubject(Request $request, Subject $subject): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'grade' => ['nullable', 'string', 'max:10'],
            'icon' => ['nullable', 'string', 'max:8'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $s = $this->service->updateSubject($request->user(), $subject, $data);
        return $this->ok(['id' => $s->id], 'Subject updated.');
    }

    public function deleteSubject(Request $request, Subject $subject): JsonResponse
    {
        $this->service->deleteSubject($request->user(), $subject);
        return $this->ok(null, 'Subject deleted.');
    }

    public function analytics(Request $request): JsonResponse
    {
        return $this->ok($this->service->analytics($request->user()));
    }

    protected function validateUser(Request $request, ?User $user = null): array
    {
        $uniqueEmail = Rule::unique('users', 'email');
        $uniquePhone = Rule::unique('users', 'phone');
        $uniqueUsername = Rule::unique('users', 'username');
        if ($user) {
            $uniqueEmail->ignore($user->id);
            $uniquePhone->ignore($user->id);
            $uniqueUsername->ignore($user->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160', $uniqueEmail],
            'phone' => ['nullable', 'string', 'max:20', $uniquePhone],
            'username' => ['nullable', 'string', 'max:40', 'regex:/^[a-zA-Z0-9._\-]+$/', $uniqueUsername],
            'role' => ['required', Rule::in([Role::Student->value, Role::Teacher->value, Role::Parent->value])],
            'gender' => ['nullable', 'string', 'max:10'],
            'grade' => ['nullable', 'string', 'max:10'],
            'dob' => ['nullable', 'date'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
        ]);
    }
}
