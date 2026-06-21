<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug', 'name', 'template', 'status', 'is_system',
        'meta_title', 'meta_description', 'meta_keywords', 'og_image',
        'schema', 'noindex', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'is_system' => 'bool',
            'noindex' => 'bool',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function activeSections(): HasMany
    {
        return $this->sections()->where('is_active', true);
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
