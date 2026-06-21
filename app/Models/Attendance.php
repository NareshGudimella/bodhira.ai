<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $table = 'attendance';

    protected $fillable = [
        'class_id', 'student_id', 'date',
        'status', 'marked_by', 'remarks',
    ];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function klass(): BelongsTo { return $this->belongsTo(Klass::class, 'class_id'); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function markedBy(): BelongsTo { return $this->belongsTo(User::class, 'marked_by'); }
}
