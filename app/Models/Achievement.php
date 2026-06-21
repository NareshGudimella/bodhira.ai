<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    protected $fillable = ['student_id', 'kind', 'title', 'icon', 'meta', 'earned_at'];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'earned_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
}
