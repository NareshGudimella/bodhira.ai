<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Subscription extends Model
{
    protected $fillable = [
        'subscribable_type', 'subscribable_id',
        'plan', 'status', 'trial_ends_at',
        'current_period_start', 'current_period_end',
        'source_payment_id', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime',
            'current_period_start' => 'date',
            'current_period_end' => 'date',
            'meta' => 'array',
        ];
    }

    public function subscribable(): MorphTo
    {
        return $this->morphTo();
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'source_payment_id');
    }

    public function isActive(): bool
    {
        return match ($this->status) {
            'trialing' => $this->trial_ends_at && $this->trial_ends_at->isFuture(),
            'active' => $this->current_period_end && $this->current_period_end->isFuture(),
            default => false,
        };
    }

    public function isInTrial(): bool
    {
        return $this->status === 'trialing' && $this->trial_ends_at?->isFuture();
    }

    public function daysRemaining(): int
    {
        if ($this->isInTrial()) {
            return (int) max(0, now()->diffInDays($this->trial_ends_at, false));
        }
        if ($this->current_period_end) {
            return (int) max(0, now()->diffInDays($this->current_period_end, false));
        }
        return 0;
    }
}
