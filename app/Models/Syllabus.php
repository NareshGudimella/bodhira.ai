<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Syllabus extends Model
{
    protected $table = 'syllabi';

    protected $fillable = [
        'board', 'grade', 'name', 'slug',
        'description', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class)->orderBy('sort_order')->orderBy('name');
    }

    public function schools(): BelongsToMany
    {
        return $this->belongsToMany(School::class, 'school_syllabus')->withTimestamps();
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class)->where('role', \App\Enums\Role::Student->value);
    }

    public function getBoardLabelAttribute(): string
    {
        return match (true) {
            $this->board === 'CBSE' => 'CBSE',
            $this->board === 'ICSE' => 'ICSE',
            $this->board === 'IB' => 'IB',
            $this->board === 'CAMBRIDGE' => 'Cambridge',
            str_starts_with($this->board, 'STATE_') => 'State Board · '.substr($this->board, 6),
            default => $this->board,
        };
    }
}
