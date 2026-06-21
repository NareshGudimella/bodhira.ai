<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Klass;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminService
{
    public function dashboard(User $admin): array
    {
        $school = $admin->school;
        $sid = $admin->school_id;

        $userCounts = [
            'students' => User::where('school_id', $sid)->where('role', Role::Student->value)->count(),
            'teachers' => User::where('school_id', $sid)->where('role', Role::Teacher->value)->count(),
            'parents' => User::where('school_id', $sid)->where('role', Role::Parent->value)->count(),
        ];

        $classesCount = Klass::where('school_id', $sid)->count();
        $subjectsCount = Subject::where('school_id', $sid)->count();

        $studentIds = User::where('school_id', $sid)->where('role', Role::Student->value)->pluck('id');

        $attendanceToday = Attendance::whereDate('date', today())
            ->whereIn('student_id', $studentIds)
            ->where('status', 'present')->count();

        $totalStudents = $userCounts['students'];
        $attendancePercent = $totalStudents > 0 ? (int) round($attendanceToday / $totalStudents * 100) : 0;

        $activeAssignments = Assignment::whereIn('class_id', Klass::where('school_id', $sid)->pluck('id'))
            ->where('is_published', true)->count();

        $recentSignups = User::where('school_id', $sid)
            ->latest()->limit(6)->get()
            ->map(fn ($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'role' => $u->role?->value,
                'role_label' => $u->role?->label(),
                'created_at' => $u->created_at->diffForHumans(),
            ])->all();

        $recentAttempts = QuizAttempt::with(['student', 'quiz.subject'])
            ->whereIn('student_id', $studentIds)
            ->where('status', 'submitted')
            ->latest('submitted_at')->limit(5)->get()
            ->map(fn ($a) => [
                'student' => $a->student?->name,
                'quiz' => $a->quiz?->title,
                'subject' => $a->quiz?->subject?->name,
                'score' => $a->score,
                'total' => $a->total_marks,
                'percent' => $a->total_marks > 0 ? (int) round($a->score / $a->total_marks * 100) : 0,
                'submitted_at' => $a->submitted_at?->diffForHumans(),
            ])->all();

        return [
            'admin' => ['name' => $admin->name, 'school' => $school?->name, 'school_code' => $school?->code],
            'stats' => [
                'students' => $userCounts['students'],
                'teachers' => $userCounts['teachers'],
                'parents' => $userCounts['parents'],
                'classes' => $classesCount,
                'subjects' => $subjectsCount,
                'attendance_percent' => $attendancePercent,
                'active_assignments' => $activeAssignments,
            ],
            'recent_signups' => $recentSignups,
            'recent_attempts' => $recentAttempts,
        ];
    }

    public function usersQuery(User $admin, ?string $role = null, ?string $search = null): Builder
    {
        $q = User::where('school_id', $admin->school_id);
        if ($role && in_array($role, Role::values(), true)) {
            $q->where('role', $role);
        }
        if ($search) {
            $q->where(function ($x) use ($search) {
                $like = '%'.$search.'%';
                $x->where('name', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('phone', 'like', $like);
            });
        }
        return $q->orderBy('name');
    }

    public function paginatedUsers(User $admin, ?string $role = null, ?string $search = null, int $perPage = 20): LengthAwarePaginator
    {
        return $this->usersQuery($admin, $role, $search)->paginate($perPage)->withQueryString();
    }

    public function createUser(User $admin, array $data): User
    {
        $payload = [
            'school_id' => $admin->school_id,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'gender' => $data['gender'] ?? null,
            'grade' => $data['role'] === Role::Student->value ? ($data['grade'] ?? null) : null,
            'dob' => $data['dob'] ?? null,
            'status' => 'active',
        ];

        // Username: use whatever admin typed, otherwise auto-generate for students.
        $explicit = trim((string) ($data['username'] ?? ''));
        if ($explicit !== '') {
            $payload['username'] = $this->normaliseUsername($explicit);
        } elseif ($data['role'] === Role::Student->value) {
            $payload['username'] = $this->generateStudentUsername($admin, $data['name'], $data['grade'] ?? null);
        }

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }
        return User::create($payload);
    }

    /**
     * Build a school-issued login like `bdh001-9-rahul-01`. Unique-suffix loop
     * guarantees no collision even when two students share a name.
     */
    public function generateStudentUsername(User $admin, string $name, ?string $grade = null): string
    {
        $school = $admin->school;
        $code = strtolower($school?->code ?? 'bdh000');
        $nameSlug = Str::limit(Str::slug($name, '-'), 18, '');
        $grade = $grade ? strtolower($grade) : 'g';

        $base = "{$code}-{$grade}-{$nameSlug}";

        // Try base, then -01, -02, ... until free.
        $candidate = $base;
        $i = 0;
        while (User::where('username', $candidate)->exists()) {
            $i++;
            $candidate = $base.'-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            if ($i > 99) {
                $candidate = $base.'-'.Str::random(4);
                break;
            }
        }
        return $candidate;
    }

    protected function normaliseUsername(string $u): string
    {
        return strtolower(preg_replace('/[^a-z0-9\-_.]/i', '', $u));
    }

    public function updateUser(User $admin, User $user, array $data): User
    {
        $this->guardSameSchool($admin, $user);

        $allowed = collect($data)->only(['name', 'email', 'phone', 'role', 'gender', 'grade', 'dob'])->all();
        if (! empty($data['password'])) {
            $allowed['password'] = $data['password'];
        }
        $user->fill($allowed)->save();
        return $user->fresh();
    }

    public function toggleUserStatus(User $admin, User $user): User
    {
        $this->guardSameSchool($admin, $user);
        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();
        return $user;
    }

    public function classesQuery(User $admin): Builder
    {
        return Klass::with('classTeacher')->withCount('students', 'subjects')
            ->where('school_id', $admin->school_id)
            ->orderBy('grade')->orderBy('section');
    }

    public function createClass(User $admin, array $data): Klass
    {
        return Klass::create([
            'school_id' => $admin->school_id,
            'grade' => $data['grade'],
            'section' => $data['section'],
            'class_teacher_id' => $data['class_teacher_id'] ?? null,
            'academic_year' => $data['academic_year'] ?? null,
        ]);
    }

    public function classDetail(User $admin, Klass $class): array
    {
        $this->guardSameSchool($admin, $class);

        $class->load(['classTeacher', 'students', 'subjects.school']);

        $unenrolled = User::where('school_id', $admin->school_id)
            ->where('role', Role::Student->value)
            ->whereNotIn('id', $class->students->pluck('id'))
            ->orderBy('name')->get(['id', 'name', 'grade']);

        $availableSubjects = Subject::where('school_id', $admin->school_id)
            ->whereNotIn('id', $class->subjects->pluck('id'))
            ->orderBy('name')->get();

        $teachers = User::where('school_id', $admin->school_id)
            ->where('role', Role::Teacher->value)
            ->orderBy('name')->get(['id', 'name']);

        return [
            'class' => $class,
            'available_students' => $unenrolled,
            'available_subjects' => $availableSubjects,
            'teachers' => $teachers,
        ];
    }

    public function enrollStudent(User $admin, Klass $class, int $studentId, ?string $rollNo = null): void
    {
        $this->guardSameSchool($admin, $class);
        $class->students()->syncWithoutDetaching([$studentId => ['roll_no' => $rollNo]]);
    }

    public function unenrollStudent(User $admin, Klass $class, int $studentId): void
    {
        $this->guardSameSchool($admin, $class);
        $class->students()->detach($studentId);
    }

    public function linkSubject(User $admin, Klass $class, int $subjectId, ?int $teacherId): void
    {
        $this->guardSameSchool($admin, $class);
        $class->subjects()->syncWithoutDetaching([$subjectId => ['teacher_id' => $teacherId]]);
    }

    public function unlinkSubject(User $admin, Klass $class, int $subjectId): void
    {
        $this->guardSameSchool($admin, $class);
        $class->subjects()->detach($subjectId);
    }

    public function subjectsList(User $admin): Collection
    {
        return Subject::withCount('chapters')
            ->where('school_id', $admin->school_id)
            ->orderBy('grade')->orderBy('sort_order')->orderBy('name')
            ->get();
    }

    public function createSubject(User $admin, array $data): Subject
    {
        return Subject::create([
            'school_id' => $admin->school_id,
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(4),
            'grade' => $data['grade'] ?? null,
            'icon' => $data['icon'] ?? '📘',
            'color' => $data['color'] ?? '#C49560',
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);
    }

    public function updateSubject(User $admin, Subject $subject, array $data): Subject
    {
        $this->guardSameSchool($admin, $subject);
        $subject->fill(collect($data)->only(['name', 'grade', 'icon', 'color', 'description', 'is_active'])->all())->save();
        return $subject;
    }

    public function deleteSubject(User $admin, Subject $subject): void
    {
        $this->guardSameSchool($admin, $subject);
        $subject->delete();
    }

    public function linkParentChild(User $admin, int $parentId, int $studentId, ?string $relation = null): void
    {
        $parent = User::where('id', $parentId)->where('school_id', $admin->school_id)
            ->where('role', Role::Parent->value)->firstOrFail();
        $student = User::where('id', $studentId)->where('school_id', $admin->school_id)
            ->where('role', Role::Student->value)->firstOrFail();
        $parent->children()->syncWithoutDetaching([$student->id => ['relation' => $relation]]);
    }

    public function unlinkParentChild(User $admin, int $parentId, int $studentId): void
    {
        $parent = User::where('id', $parentId)->where('school_id', $admin->school_id)->firstOrFail();
        $parent->children()->detach($studentId);
    }

    public function analytics(User $admin): array
    {
        $sid = $admin->school_id;
        $classes = Klass::where('school_id', $sid)->withCount('students')->get();
        $studentIds = User::where('school_id', $sid)->where('role', Role::Student->value)->pluck('id');

        $classRows = $classes->map(function ($c) use ($studentIds) {
            $cstudents = $c->students->pluck('id');
            $rawAttendance = Attendance::where('class_id', $c->id)->get();
            $attRate = $rawAttendance->count() > 0
                ? (int) round($rawAttendance->where('status', 'present')->count() / $rawAttendance->count() * 100)
                : 0;
            $attempts = QuizAttempt::whereIn('student_id', $cstudents)
                ->where('status', 'submitted')->get();
            $avgScore = $attempts->count() > 0
                ? (int) round($attempts->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0))
                : 0;
            return [
                'id' => $c->id,
                'label' => $c->label,
                'students' => $c->students_count,
                'attendance_percent' => $attRate,
                'avg_quiz_percent' => $avgScore,
            ];
        })->values()->all();

        $last7DaysAttendance = collect(range(0, 6))->map(function ($i) use ($studentIds) {
            $date = Carbon::today()->subDays(6 - $i);
            $rows = Attendance::whereDate('date', $date)->whereIn('student_id', $studentIds);
            $total = (clone $rows)->count();
            $present = (clone $rows)->where('status', 'present')->count();
            return [
                'date' => $date->format('M j'),
                'percent' => $total > 0 ? (int) round($present / $total * 100) : 0,
            ];
        })->all();

        $lessonsCompleted = LessonProgress::whereIn('student_id', $studentIds)
            ->where('status', 'completed')->count();

        return [
            'classes' => $classRows,
            'attendance_trend' => $last7DaysAttendance,
            'totals' => [
                'lessons_completed' => $lessonsCompleted,
                'quiz_attempts' => QuizAttempt::whereIn('student_id', $studentIds)->where('status', 'submitted')->count(),
                'avg_quiz_percent' => collect($classRows)->avg('avg_quiz_percent') ? (int) round(collect($classRows)->avg('avg_quiz_percent')) : 0,
            ],
        ];
    }

    protected function guardSameSchool(User $admin, $model): void
    {
        if ($model->school_id !== $admin->school_id) {
            abort(403, 'Resource belongs to a different school.');
        }
    }
}
