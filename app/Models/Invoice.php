<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'number', 'user_id', 'school_id', 'subscription_id', 'payment_id',
        'plan_key', 'plan_name', 'cycle',
        'amount_paise', 'tax_rate_bps', 'tax_paise', 'total_paise', 'currency',
        'status', 'issued_at', 'paid_at', 'pdf_path', 'email_sent_at',
        'billing_name', 'billing_email', 'billing_address', 'billing_gstin',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'paid_at' => 'datetime',
            'email_sent_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function school(): BelongsTo { return $this->belongsTo(School::class); }
    public function subscription(): BelongsTo { return $this->belongsTo(Subscription::class); }
    public function payment(): BelongsTo { return $this->belongsTo(Payment::class); }

    public function getAmountAttribute(): float    { return $this->amount_paise / 100; }
    public function getTaxAttribute(): float       { return $this->tax_paise / 100; }
    public function getTotalAttribute(): float     { return $this->total_paise / 100; }
    public function getTaxRatePercentAttribute(): float { return $this->tax_rate_bps / 100; }

    public static function nextNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "BDH-INV-{$year}-";
        $last = self::where('number', 'like', $prefix.'%')->orderByDesc('id')->value('number');
        $seq = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;
        return $prefix.str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
