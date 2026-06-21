<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'chapter_id', 'title', 'slug', 'type', 'thumbnail',
        'content_url', 'content_body', 'duration_sec',
        'sort_order', 'is_free', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_free' => 'bool',
            'is_published' => 'bool',
        ];
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class);
    }
}
