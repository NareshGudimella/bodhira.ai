<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $table = 'quizzes';

    protected $fillable = [
        'school_id', 'subject_id', 'chapter_id', 'created_by',
        'title', 'description', 'duration_min',
        'total_marks', 'pass_marks',
        'shuffle_questions', 'is_published',
        'starts_at', 'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'shuffle_questions' => 'bool',
            'is_published' => 'bool',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function chapter(): BelongsTo { return $this->belongsTo(Chapter::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function questions(): HasMany { return $this->hasMany(Question::class)->orderBy('sort_order'); }
    public function attempts(): HasMany { return $this->hasMany(QuizAttempt::class); }
}
