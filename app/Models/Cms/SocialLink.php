<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = [
        'platform', 'label', 'url', 'icon', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
