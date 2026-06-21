<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'role', 'photo_url', 'bio', 'socials', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'socials' => 'array',
            'is_active' => 'bool',
        ];
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
