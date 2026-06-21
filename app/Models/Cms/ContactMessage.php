<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'status', 'source', 'ip_address', 'user_agent',
    ];

    public function scopeNew($q)
    {
        return $q->where('status', 'new');
    }
}
