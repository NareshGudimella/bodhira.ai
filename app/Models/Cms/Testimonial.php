<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'role', 'company', 'avatar_url', 'quote', 'rating',
        'sort_order', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'int',
            'is_featured' => 'bool',
            'is_active' => 'bool',
        ];
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
