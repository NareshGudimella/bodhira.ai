<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'school_id', 'syllabus_id', 'name', 'slug', 'grade',
        'icon', 'color', 'description',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function syllabus(): BelongsTo
    {
        return $this->belongsTo(Syllabus::class);
    }

    /** Where this subject came from — useful in dashboards. */
    public function getOwnerLabelAttribute(): string
    {
        if ($this->syllabus_id && ! $this->school_id) return 'Platform';
        if ($this->school_id && ! $this->syllabus_id) return 'School';
        if ($this->school_id && $this->syllabus_id) return 'School (from Platform)';
        return 'Unowned';
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('sort_order');
    }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(Klass::class, 'class_subject', 'subject_id', 'class_id')
            ->withPivot('teacher_id')->withTimestamps();
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}
