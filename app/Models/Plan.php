<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'key', 'audience', 'name', 'tagline', 'description',
        'features', 'monthly_price', 'yearly_price', 'trial_days',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_featured' => 'bool',
            'is_active' => 'bool',
        ];
    }

    public function priceFor(string $cycle): int
    {
        return match ($cycle) {
            'yearly' => (int) $this->yearly_price,
            default => (int) $this->monthly_price,
        };
    }

    public function pricePaiseFor(string $cycle): int
    {
        return $this->priceFor($cycle) * 100;
    }

    public function scopeIndividual($q)
    {
        return $q->where('audience', 'individual');
    }

    public function scopeSchool($q)
    {
        return $q->where('audience', 'school');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
