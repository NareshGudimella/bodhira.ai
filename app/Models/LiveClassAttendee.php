<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiveClassAttendee extends Model
{
    protected $fillable = ['live_class_id', 'user_id', 'joined_at', 'left_at'];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'left_at' => 'datetime',
        ];
    }

    public function liveClass(): BelongsTo { return $this->belongsTo(LiveClass::class); }
    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
}
