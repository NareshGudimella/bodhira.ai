<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'school_id', 'gateway', 'gateway_payment_id', 'gateway_order_id',
        'plan', 'amount_paise', 'currency', 'status',
        'period_start', 'period_end', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'meta' => 'array',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function getAmountAttribute(): float
    {
        return $this->amount_paise / 100;
    }
}
