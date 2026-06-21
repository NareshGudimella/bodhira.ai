<?php

namespace App\Models;

use App\Enums\Role;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail, CanResetPassword
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    protected $fillable = [
        'school_id', 'syllabus_id', 'name', 'email', 'phone', 'username', 'password',
        'role', 'avatar', 'dob', 'gender', 'grade', 'status', 'locale',
        'otp', 'otp_expires_at', 'last_login_at',
        'email_verified_at', 'phone_verified_at',
    ];

    protected $hidden = [
        'password', 'remember_token', 'otp', 'otp_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'last_login_at' => 'datetime',
            'dob' => 'date',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function syllabus(): BelongsTo
    {
        return $this->belongsTo(Syllabus::class);
    }

    public function subscription(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Subscription::class, 'subscribable')->latestOfMany();
    }

    public function classesTaught(): HasMany
    {
        return $this->hasMany(Klass::class, 'class_teacher_id');
    }

    public function enrolledClasses(): BelongsToMany
    {
        return $this->belongsToMany(Klass::class, 'class_student', 'student_id', 'class_id')
            ->withPivot('roll_no')->withTimestamps();
    }

    public function children(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'parent_student', 'parent_id', 'student_id')
            ->withPivot('relation')->withTimestamps();
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'parent_student', 'student_id', 'parent_id')
            ->withPivot('relation')->withTimestamps();
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class, 'student_id');
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'student_id');
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class, 'student_id');
    }

    /** Total XP (50 per completed lesson + 10 per quiz mark) — matches StudentService. */
    public function xpPoints(): int
    {
        $lessonXp = LessonProgress::where('student_id', $this->id)
            ->where('status', 'completed')->count() * 50;
        $quizXp = (int) QuizAttempt::where('student_id', $this->id)
            ->where('status', 'submitted')->sum('score') * 10;

        return $lessonXp + $quizXp;
    }

    public function aiChatSessions(): HasMany
    {
        return $this->hasMany(AiChatSession::class);
    }

    public function hasRole(Role|string ...$roles): bool
    {
        $values = array_map(fn ($r) => $r instanceof Role ? $r->value : $r, $roles);

        return in_array($this->role?->value, $values, true);
    }

    public function isStudent(): bool { return $this->role === Role::Student; }
    public function isTeacher(): bool { return $this->role === Role::Teacher; }
    public function isParent(): bool { return $this->role === Role::Parent; }
    public function isAdmin(): bool { return $this->role === Role::Admin; }
    public function isSuperAdmin(): bool { return $this->role === Role::SuperAdmin; }
}
