<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email', 'name', 'status', 'ip_address', 'confirmed_at',
    ];

    protected function casts(): array
    {
        return ['confirmed_at' => 'datetime'];
    }

    public function scopeSubscribed($q)
    {
        return $q->where('status', 'subscribed');
    }
}
