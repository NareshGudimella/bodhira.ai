<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentEnquiry extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'grade', 'board',
        'city', 'school_name', 'message', 'status',
    ];

    protected $attributes = ['status' => 'new'];

    public const STATUSES = ['new', 'contacted', 'enrolled', 'closed'];
}
