<?php

namespace App\Http\Controllers\Web;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Klass;
use App\Models\Subject;
use App\Models\User;
use App\Services\AdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function __construct(protected AdminService $service) {}

    public function home()
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $this->service->dashboard($admin);
        return view('admin.home', $data);
    }

    public function users(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $role = $request->string('role')->toString() ?: null;
        $q = $request->string('q')->toString() ?: null;
        $users = $this->service->paginatedUsers($admin, $role, $q);

        return view('admin.users', compact('users', 'role', 'q'));
    }

    public function userCreate()
    {
        /** @var User $admin */
        $admin = Auth::user();

        return view('admin.user-form', ['user' => null, 'seats' => $this->seatInfo($admin)]);
    }

    public function userStore(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $this->validateUser($request);
        $this->enforceSeatCap($admin, $data['role']);
        $user = $this->service->createUser($admin, $data);
        return redirect()->route('admin.users')->with('status', "User {$user->name} created.");
    }

    /** Seat usage vs the caps the super admin set on this school. */
    protected function seatInfo(User $admin): ?array
    {
        $school = $admin->school;
        if (! $school) {
            return null;
        }

        return [
            'teachers_used' => $school->teacherCount(),
            'teachers_max' => $school->max_teachers,
            'students_used' => $school->studentCount(),
            'students_max' => $school->max_students,
        ];
    }

    /** Block creating a teacher/student once the school's seat cap is hit. */
    protected function enforceSeatCap(User $admin, string $role): void
    {
        $school = $admin->school;
        if (! $school) {
            return;
        }

        if ($role === Role::Teacher->value && $school->teacherCount() >= $school->max_teachers) {
            throw ValidationException::withMessages([
                'role' => "Teacher limit reached ({$school->max_teachers}). Contact the platform admin to raise it.",
            ]);
        }

        if ($role === Role::Student->value && $school->studentCount() >= $school->max_students) {
            throw ValidationException::withMessages([
                'role' => "Student limit reached ({$school->max_students}). Contact the platform admin to raise it.",
            ]);
        }
    }

    public function userEdit(User $user)
    {
        $this->guard($user);
        $linkable = [];
        if ($user->role === Role::Parent) {
            $linked = $user->children()->pluck('users.id');
            $linkable = User::where('school_id', $user->school_id)
                ->where('role', Role::Student->value)
                ->whereNotIn('id', $linked)
                ->orderBy('name')->get(['id', 'name', 'grade']);
        }
        if ($user->role === Role::Student) {
            $linked = $user->parents()->pluck('users.id');
            $linkable = User::where('school_id', $user->school_id)
                ->where('role', Role::Parent->value)
                ->whereNotIn('id', $linked)
                ->orderBy('name')->get(['id', 'name', 'phone']);
        }

        return view('admin.user-form', compact('user', 'linkable'));
    }

    public function userUpdate(Request $request, User $user)
    {
        $this->guard($user);
        /** @var User $admin */
        $admin = Auth::user();
        $data = $this->validateUser($request, $user);
        $this->service->updateUser($admin, $user, $data);
        return redirect()->route('admin.user.edit', $user)->with('status', 'User updated.');
    }

    public function userToggle(User $user)
    {
        $this->guard($user);
        /** @var User $admin */
        $admin = Auth::user();
        $u = $this->service->toggleUserStatus($admin, $user);
        return back()->with('status', "User {$u->name} is now {$u->status}.");
    }

    public function linkChild(Request $request, User $user)
    {
        $this->guard($user);
        /** @var User $admin */
        $admin = Auth::user();
        $data = $request->validate([
            'student_id' => ['required_without:parent_id', 'nullable', 'exists:users,id'],
            'parent_id' => ['required_without:student_id', 'nullable', 'exists:users,id'],
            'relation' => ['nullable', 'string', 'max:20'],
        ]);
        if ($user->role === Role::Parent) {
            $this->service->linkParentChild($admin, $user->id, (int) $data['student_id'], $data['relation'] ?? null);
        } else {
            $this->service->linkParentChild($admin, (int) $data['parent_id'], $user->id, $data['relation'] ?? null);
        }
        return back()->with('status', 'Link added.');
    }

    public function unlinkChild(User $user, User $other)
    {
        $this->guard($user);
        /** @var User $admin */
        $admin = Auth::user();
        if ($user->role === Role::Parent) {
            $this->service->unlinkParentChild($admin, $user->id, $other->id);
        } else {
            $this->service->unlinkParentChild($admin, $other->id, $user->id);
        }
        return back()->with('status', 'Link removed.');
    }

    public function classes()
    {
        /** @var User $admin */
        $admin = Auth::user();
        $classes = $this->service->classesQuery($admin)->get();
        return view('admin.classes', compact('classes'));
    }

    public function classCreate()
    {
        /** @var User $admin */
        $admin = Auth::user();
        $teachers = User::where('school_id', $admin->school_id)
            ->where('role', Role::Teacher->value)
            ->orderBy('name')->get(['id', 'name']);
        return view('admin.class-form', compact('teachers'));
    }

    public function classStore(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $request->validate([
            'grade' => ['required', 'string', 'max:10'],
            'section' => ['required', 'string', 'max:10'],
            'academic_year' => ['nullable', 'string', 'max:9'],
            'class_teacher_id' => ['nullable', 'exists:users,id'],
        ]);
        $klass = $this->service->createClass($admin, $data);
        return redirect()->route('admin.class', $klass)->with('status', 'Class created.');
    }

    public function classShow(Klass $class)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $this->service->classDetail($admin, $class);
        return view('admin.class', $data);
    }

    public function classEnroll(Request $request, Klass $class)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'roll_no' => ['nullable', 'string', 'max:20'],
        ]);
        $this->service->enrollStudent($admin, $class, (int) $data['student_id'], $data['roll_no'] ?? null);
        return back()->with('status', 'Student enrolled.');
    }

    public function classUnenroll(Klass $class, User $student)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $this->service->unenrollStudent($admin, $class, $student->id);
        return back()->with('status', 'Student removed.');
    }

    public function classLinkSubject(Request $request, Klass $class)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
        ]);
        $this->service->linkSubject($admin, $class, (int) $data['subject_id'], $data['teacher_id'] ?? null);
        return back()->with('status', 'Subject linked.');
    }

    public function classUnlinkSubject(Klass $class, Subject $subject)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $this->service->unlinkSubject($admin, $class, $subject->id);
        return back()->with('status', 'Subject unlinked.');
    }

    public function subjects()
    {
        /** @var User $admin */
        $admin = Auth::user();
        $subjects = $this->service->subjectsList($admin);
        return view('admin.subjects', compact('subjects'));
    }

    public function subjectStore(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'grade' => ['nullable', 'string', 'max:10'],
            'icon' => ['nullable', 'string', 'max:8'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);
        $this->service->createSubject($admin, $data);
        return back()->with('status', 'Subject created.');
    }

    public function subjectDelete(Subject $subject)
    {
        /** @var User $admin */
        $admin = Auth::user();
        $this->service->deleteSubject($admin, $subject);
        return back()->with('status', 'Subject deleted.');
    }

    public function analytics()
    {
        /** @var User $admin */
        $admin = Auth::user();
        $data = $this->service->analytics($admin);
        return view('admin.analytics', $data);
    }

    protected function guard(User $user): void
    {
        if ($user->school_id !== Auth::user()->school_id) abort(403);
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
