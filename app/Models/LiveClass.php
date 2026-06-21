<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class LiveClass extends Model
{
    protected $fillable = [
        'host_id', 'school_id', 'class_id', 'syllabus_id', 'subject_id',
        'title', 'description',
        'scheduled_at', 'duration_min',
        'provider', 'meeting_url', 'meeting_room', 'recording_url',
        'status', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function host(): BelongsTo     { return $this->belongsTo(User::class, 'host_id'); }
    public function school(): BelongsTo   { return $this->belongsTo(School::class); }
    public function klass(): BelongsTo    { return $this->belongsTo(Klass::class, 'class_id'); }
    public function syllabus(): BelongsTo { return $this->belongsTo(Syllabus::class); }
    public function subject(): BelongsTo  { return $this->belongsTo(Subject::class); }

    public function attendees(): HasMany { return $this->hasMany(LiveClassAttendee::class); }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'live_class_attendees')
            ->withPivot(['joined_at', 'left_at'])->withTimestamps();
    }

    public function endsAt(): Carbon
    {
        return $this->scheduled_at->copy()->addMinutes($this->duration_min);
    }

    /** Derived runtime status. */
    public function getLiveStatusAttribute(): string
    {
        if ($this->status === 'cancelled') return 'cancelled';
        $now = now();
        if ($now->lt($this->scheduled_at)) return 'scheduled';
        if ($now->lte($this->endsAt())) return 'live';
        return 'ended';
    }

    public function getIsLiveAttribute(): bool      { return $this->live_status === 'live'; }
    public function getIsScheduledAttribute(): bool { return $this->live_status === 'scheduled'; }
    public function getIsEndedAttribute(): bool     { return $this->live_status === 'ended'; }
}
