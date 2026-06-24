<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'type', 'name', 'email', 'phone', 'city', 'board',
        'organization', 'designation', 'student_count',
        'grade', 'message', 'status',
    ];

    public function scopeOfType($q, ?string $type)
    {
        return $type ? $q->where('type', $type) : $q;
    }

    public function isSchool(): bool
    {
        return $this->type === 'school';
    }
}
