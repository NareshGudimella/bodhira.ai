<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'code', 'email', 'phone', 'logo',
        'address', 'city', 'state', 'country',
        'plan', 'plan_expires_at', 'status', 'settings',
        'max_teachers', 'max_students', 'ai_daily_token_limit',
    ];

    protected function casts(): array
    {
        return [
            'plan_expires_at' => 'date',
            'settings' => 'array',
            'max_teachers' => 'int',
            'max_students' => 'int',
            'ai_daily_token_limit' => 'int',
        ];
    }

    public function teacherCount(): int
    {
        return $this->users()->where('role', 'teacher')->count();
    }

    public function studentCount(): int
    {
        return $this->users()->where('role', 'student')->count();
    }

    public function users(): HasMany { return $this->hasMany(User::class); }
    public function classes(): HasMany { return $this->hasMany(Klass::class); }
    public function subjects(): HasMany { return $this->hasMany(Subject::class); }
    public function announcements(): HasMany { return $this->hasMany(Announcement::class); }

    public function syllabi(): BelongsToMany
    {
        return $this->belongsToMany(Syllabus::class, 'school_syllabus')->withTimestamps();
    }

    public function subscription(): MorphOne
    {
        return $this->morphOne(Subscription::class, 'subscribable')->latestOfMany();
    }
}
