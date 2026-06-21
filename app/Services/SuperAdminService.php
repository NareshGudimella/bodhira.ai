<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Services\ColorExtractor;
use App\Services\FileUploadService;
use App\Models\Klass;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class SuperAdminService
{
    /** Monthly per-school revenue assumption by plan, in rupees. */
    public const PLAN_PRICING = [
        'free' => 0,
        'starter' => 9999,
        'pro' => 24999,
        'enterprise' => 99999,
    ];

    /** B2C individual plans (in rupees / month). */
    public const INDIVIDUAL_PLANS = [
        'individual_basic' => [
            'name' => 'Individual Basic',
            'tagline' => 'Full syllabus access',
            'features' => ['All chapters & lessons', 'Quizzes & progress tracking', 'Email support'],
            'monthly' => 299,
            'yearly' => 2499,
        ],
        'individual_premium' => [
            'name' => 'Individual Premium',
            'tagline' => 'Everything, plus the AI tutor',
            'features' => ['Everything in Basic', 'AI doubt solver (unlimited)', 'Downloadable PDFs', 'Priority support'],
            'monthly' => 599,
            'yearly' => 4999,
        ],
    ];

    public const TRIAL_DAYS = 7;

    public function dashboard(): array
    {
        $totalSchools = School::count();
        $activeSchools = School::where('status', 'active')->count();
        $totalStudents = User::where('role', Role::Student->value)->count();
        $totalTeachers = User::where('role', Role::Teacher->value)->count();
        $totalParents = User::where('role', Role::Parent->value)->count();
        $totalUsers = User::count();
        $totalClasses = Klass::count();

        $mrr = School::where('status', 'active')->get()
            ->sum(fn ($s) => self::PLAN_PRICING[$s->plan] ?? 0);

        $signups7d = User::where('created_at', '>=', now()->subDays(7))->count();
        $signups30d = User::where('created_at', '>=', now()->subDays(30))->count();

        $aiSessions = AiChatSession::count();
        $aiMessages = AiChatMessage::count();
        $lessonViews = LessonProgress::count();

        $platformGrowth = collect(range(0, 6))->map(function ($i) {
            $date = Carbon::today()->subDays(6 - $i);
            return [
                'date' => $date->format('M j'),
                'users' => User::whereDate('created_at', $date)->count(),
                'attempts' => QuizAttempt::whereDate('submitted_at', $date)->count(),
            ];
        })->all();

        $topSchools = School::withCount(['users', 'classes'])
            ->orderByDesc('users_count')->limit(5)->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'code' => $s->code,
                'plan' => $s->plan,
                'users_count' => $s->users_count,
                'classes_count' => $s->classes_count,
                'status' => $s->status,
            ])->all();

        return [
            'platform' => [
                'schools_total' => $totalSchools,
                'schools_active' => $activeSchools,
                'users_total' => $totalUsers,
                'students' => $totalStudents,
                'teachers' => $totalTeachers,
                'parents' => $totalParents,
                'classes' => $totalClasses,
                'mrr' => $mrr,
                'arr_projection' => $mrr * 12,
                'signups_7d' => $signups7d,
                'signups_30d' => $signups30d,
                'ai_sessions' => $aiSessions,
                'ai_messages' => $aiMessages,
                'lesson_views' => $lessonViews,
            ],
            'growth' => $platformGrowth,
            'top_schools' => $topSchools,
        ];
    }

    public function schoolsQuery(?string $search = null, ?string $status = null, ?string $plan = null): Builder
    {
        $q = School::withCount(['users', 'classes']);
        if ($search) {
            $like = '%'.$search.'%';
            $q->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('code', 'like', $like)->orWhere('email', 'like', $like));
        }
        if ($status) {
            $q->where('status', $status);
        }
        if ($plan) {
            $q->where('plan', $plan);
        }
        return $q->orderBy('name');
    }

    public function paginatedSchools(?string $search = null, ?string $status = null, ?string $plan = null, int $perPage = 20): LengthAwarePaginator
    {
        return $this->schoolsQuery($search, $status, $plan)->paginate($perPage)->withQueryString();
    }

    public function schoolDetail(School $school): array
    {
        $school->loadCount(['users', 'classes', 'subjects']);

        $studentIds = User::where('school_id', $school->id)
            ->where('role', Role::Student->value)->pluck('id');

        $attendanceTotal = DB::table('attendance')->whereIn('student_id', $studentIds)->count();
        $attendancePresent = DB::table('attendance')->whereIn('student_id', $studentIds)->where('status', 'present')->count();
        $attendancePercent = $attendanceTotal > 0 ? (int) round($attendancePresent / $attendanceTotal * 100) : 0;

        $attempts = QuizAttempt::whereIn('student_id', $studentIds)->where('status', 'submitted')->get();
        $avgQuiz = $attempts->count() > 0
            ? (int) round($attempts->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0))
            : 0;

        $admins = User::where('school_id', $school->id)->where('role', Role::Admin->value)->get();

        return [
            'school' => $school,
            'stats' => [
                'students' => User::where('school_id', $school->id)->where('role', Role::Student->value)->count(),
                'teachers' => User::where('school_id', $school->id)->where('role', Role::Teacher->value)->count(),
                'parents' => User::where('school_id', $school->id)->where('role', Role::Parent->value)->count(),
                'classes' => $school->classes_count,
                'subjects' => $school->subjects_count,
                'attendance_percent' => $attendancePercent,
                'avg_quiz_percent' => $avgQuiz,
                'mrr' => self::PLAN_PRICING[$school->plan] ?? 0,
            ],
            'admins' => $admins,
        ];
    }

    public function createSchool(array $data, ?UploadedFile $logo = null): School
    {
        $school = School::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(4),
            'code' => $data['code'] ?? strtoupper(Str::random(6)),
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'country' => $data['country'] ?? 'India',
            'plan' => $data['plan'] ?? 'free',
            'plan_expires_at' => $data['plan_expires_at'] ?? null,
            'max_teachers' => $data['max_teachers'] ?? 10,
            'max_students' => $data['max_students'] ?? 500,
            'ai_daily_token_limit' => $data['ai_daily_token_limit'] ?? config('app.ai_daily_token_limit', 5000),
            'status' => 'active',
        ]);

        if (! empty($data['syllabi'])) {
            $school->syllabi()->sync($data['syllabi']);
        }

        if ($logo) {
            $this->attachLogo($school, $logo);
        }

        return $school;
    }

    public function updateSchool(School $school, array $data, ?UploadedFile $logo = null): School
    {
        $school->fill(collect($data)->only([
            'name', 'email', 'phone', 'city', 'state', 'country',
            'plan', 'plan_expires_at',
            'max_teachers', 'max_students', 'ai_daily_token_limit',
        ])->all())->save();

        if (array_key_exists('syllabi', $data)) {
            $school->syllabi()->sync($data['syllabi'] ?? []);
        }

        if ($logo) {
            $this->attachLogo($school, $logo);
        }

        return $school;
    }

    /**
     * Upload the logo, extract a colour palette from it, and persist both
     * `schools.logo` and `schools.settings.theme`.
     */
    public function attachLogo(School $school, UploadedFile $logo): void
    {
        $uploads = app(FileUploadService::class);
        $extractor = app(ColorExtractor::class);

        // Remove the previous logo file if there was one.
        if ($school->logo) {
            $uploads->delete($school->logo);
        }

        $logoUrl = $uploads->store($logo, 'image', "schools/{$school->id}/logo");

        $theme = $extractor->themeFromImage($logo->getRealPath());

        $settings = $school->settings ?? [];
        $settings['theme'] = $theme;

        $school->forceFill([
            'logo' => $logoUrl,
            'settings' => $settings,
        ])->save();
    }

    public function toggleSchoolStatus(School $school): School
    {
        $school->status = $school->status === 'active' ? 'inactive' : 'active';
        $school->save();
        return $school;
    }

    public function platformUsersQuery(?string $role = null, ?int $schoolId = null, ?string $search = null): Builder
    {
        $q = User::with('school');
        if ($role && in_array($role, Role::values(), true)) {
            $q->where('role', $role);
        }
        if ($schoolId) {
            $q->where('school_id', $schoolId);
        }
        if ($search) {
            $like = '%'.$search.'%';
            $q->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like));
        }
        return $q->latest();
    }

    public function paginatedPlatformUsers(?string $role = null, ?int $schoolId = null, ?string $search = null, int $perPage = 25): LengthAwarePaginator
    {
        return $this->platformUsersQuery($role, $schoolId, $search)->paginate($perPage)->withQueryString();
    }

    public function revenue(): array
    {
        $schools = School::get();
        $byPlan = $schools->groupBy('plan')->map(function ($group, $plan) {
            $count = $group->count();
            $price = self::PLAN_PRICING[$plan] ?? 0;
            return [
                'plan' => $plan,
                'count' => $count,
                'price' => $price,
                'mrr_contribution' => $count * $price,
            ];
        })->values()->sortByDesc('mrr_contribution')->values()->all();

        $mrr = collect($byPlan)->sum('mrr_contribution');

        $byStatus = [
            'active' => $schools->where('status', 'active')->count(),
            'inactive' => $schools->where('status', 'inactive')->count(),
            'suspended' => $schools->where('status', 'suspended')->count(),
        ];

        $expiringSoon = School::whereNotNull('plan_expires_at')
            ->whereBetween('plan_expires_at', [now(), now()->addDays(30)])
            ->orderBy('plan_expires_at')
            ->get(['id', 'name', 'plan', 'plan_expires_at']);

        return [
            'mrr' => $mrr,
            'arr' => $mrr * 12,
            'by_plan' => $byPlan,
            'by_status' => $byStatus,
            'expiring_soon' => $expiringSoon,
        ];
    }

    public function aiUsage(): array
    {
        $sessions = AiChatSession::count();
        $messages = AiChatMessage::count();
        $tokens = (int) AiChatMessage::sum('tokens');

        $topUsers = AiChatSession::selectRaw('user_id, COUNT(*) as session_count')
            ->groupBy('user_id')
            ->orderByDesc('session_count')
            ->limit(5)->get()
            ->load('user')
            ->map(fn ($row) => [
                'name' => $row->user?->name ?? 'Unknown',
                'role' => $row->user?->role?->value,
                'sessions' => $row->session_count,
            ])->all();

        $last14Days = collect(range(0, 13))->map(function ($i) {
            $date = Carbon::today()->subDays(13 - $i);
            return [
                'date' => $date->format('M j'),
                'sessions' => AiChatSession::whereDate('created_at', $date)->count(),
                'lessons' => LessonProgress::whereDate('last_viewed_at', $date)->count(),
                'attempts' => QuizAttempt::whereDate('submitted_at', $date)->count(),
            ];
        })->all();

        return [
            'totals' => [
                'sessions' => $sessions,
                'messages' => $messages,
                'tokens' => $tokens,
                'avg_messages_per_session' => $sessions > 0 ? round($messages / $sessions, 1) : 0,
            ],
            'top_users' => $topUsers,
            'engagement_14d' => $last14Days,
        ];
    }

    public function systemHealth(): array
    {
        $checks = [];

        // DB check
        try {
            $start = microtime(true);
            DB::select('SELECT 1');
            $checks[] = [
                'name' => 'MySQL Database',
                'status' => 'healthy',
                'detail' => DB::connection()->getDatabaseName(),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
            ];
        } catch (Throwable $e) {
            $checks[] = ['name' => 'MySQL Database', 'status' => 'down', 'detail' => $e->getMessage(), 'latency_ms' => null];
        }

        // Cache check
        try {
            $start = microtime(true);
            cache()->put('health_check', '1', 5);
            $val = cache()->get('health_check');
            $checks[] = [
                'name' => 'Cache',
                'status' => $val === '1' ? 'healthy' : 'degraded',
                'detail' => config('cache.default'),
                'latency_ms' => round((microtime(true) - $start) * 1000, 1),
            ];
        } catch (Throwable $e) {
            $checks[] = ['name' => 'Cache', 'status' => 'down', 'detail' => $e->getMessage(), 'latency_ms' => null];
        }

        // Queue check
        $checks[] = [
            'name' => 'Queue',
            'status' => 'healthy',
            'detail' => config('queue.default'),
            'latency_ms' => null,
        ];

        // Storage check
        try {
            $bytes = @disk_free_space(storage_path());
            $checks[] = [
                'name' => 'Storage',
                'status' => $bytes !== false ? 'healthy' : 'degraded',
                'detail' => $bytes !== false ? round($bytes / 1024 / 1024 / 1024, 2).' GB free' : 'unknown',
                'latency_ms' => null,
            ];
        } catch (Throwable $e) {
            $checks[] = ['name' => 'Storage', 'status' => 'down', 'detail' => $e->getMessage(), 'latency_ms' => null];
        }

        $overall = collect($checks)->every(fn ($c) => $c['status'] === 'healthy')
            ? 'healthy'
            : (collect($checks)->contains(fn ($c) => $c['status'] === 'down') ? 'down' : 'degraded');

        return [
            'overall' => $overall,
            'checks' => $checks,
            'environment' => app()->environment(),
            'laravel_version' => app()->version(),
            'php_version' => PHP_VERSION,
            'app_url' => config('app.url'),
            'checked_at' => now()->toIso8601String(),
        ];
    }
}
