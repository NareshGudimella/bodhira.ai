<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    protected $fillable = [
        'page_id', 'type', 'key', 'eyebrow', 'heading', 'subheading',
        'body', 'media_url', 'data', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_active' => 'bool',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /** Convenience accessor for a key inside the flexible data payload. */
    public function get(string $key, $default = null)
    {
        return data_get($this->data, $key, $default);
    }
}
