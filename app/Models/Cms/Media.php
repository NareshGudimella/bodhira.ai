<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'media_folder_id', 'disk', 'path', 'url', 'mime', 'size',
        'width', 'height', 'alt', 'title', 'original_name',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'int',
            'width' => 'int',
            'height' => 'int',
        ];
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'media_folder_id');
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }
}
