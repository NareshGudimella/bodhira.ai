<?php

namespace App\Services;

use App\Models\Klass;
use App\Models\LiveClass;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class LiveClassService
{
    /** Public Jitsi server — anyone with the room URL can join. */
    public const JITSI_HOST = 'https://meet.jit.si';

    /**
     * Create a live class. Auto-generates a Jitsi room URL when provider=jitsi
     * and no meeting_url was supplied.
     */
    public function schedule(User $teacher, array $data): LiveClass
    {
        $provider = $data['provider'] ?? 'jitsi';
        $room = null;
        $url = $data['meeting_url'] ?? null;

        if ($provider === 'jitsi' && empty($url)) {
            $room = 'bodhira-'.Str::lower(Str::random(8)).'-'.now()->format('Ymd');
            $url = self::JITSI_HOST.'/'.$room;
        }

        return LiveClass::create([
            'host_id'      => $teacher->id,
            'school_id'    => $teacher->school_id,
            'class_id'     => $data['class_id'] ?? null,
            'syllabus_id'  => $data['syllabus_id'] ?? null,
            'subject_id'   => $data['subject_id'] ?? null,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'scheduled_at' => $data['scheduled_at'],
            'duration_min' => (int) ($data['duration_min'] ?? 45),
            'provider'     => $provider,
            'meeting_url'  => $url,
            'meeting_room' => $room,
            'status'       => 'scheduled',
        ]);
    }

    public function cancel(LiveClass $lc): LiveClass
    {
        $lc->update(['status' => 'cancelled']);
        return $lc;
    }

    /** Hosted by a given teacher, ordered by start time. */
    public function listForHost(User $teacher): Collection
    {
        return LiveClass::where('host_id', $teacher->id)
            ->with(['klass', 'syllabus', 'subject'])
            ->orderByDesc('scheduled_at')->get();
    }

    /**
     * Live classes a student can see/join:
     *   B2B: scoped to a class they're enrolled in
     *   B2C: scoped to their syllabus
     */
    public function listForStudent(User $student): Collection
    {
        $classIds = $student->enrolledClasses()->pluck('classes.id');

        return LiveClass::query()
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($student, $classIds) {
                if ($classIds->isNotEmpty()) {
                    $q->orWhereIn('class_id', $classIds);
                }
                if ($student->syllabus_id) {
                    $q->orWhere('syllabus_id', $student->syllabus_id);
                }
                if ($student->school_id) {
                    // School-wide live classes (no specific class)
                    $q->orWhere(function ($w) use ($student) {
                        $w->where('school_id', $student->school_id)
                          ->whereNull('class_id');
                    });
                }
            })
            ->with(['host', 'klass', 'syllabus', 'subject'])
            ->orderBy('scheduled_at')
            ->get();
    }

    /** Record a student joining the meeting. */
    public function recordJoin(LiveClass $lc, User $student): void
    {
        \App\Models\LiveClassAttendee::updateOrCreate(
            ['live_class_id' => $lc->id, 'user_id' => $student->id],
            ['joined_at' => now()]
        );
    }

    /** Available classes the teacher could schedule for. */
    public function teacherScopes(User $teacher): array
    {
        return [
            'classes' => Klass::query()
                ->where(function ($q) use ($teacher) {
                    $q->where('class_teacher_id', $teacher->id)
                      ->orWhereIn('id', \Illuminate\Support\Facades\DB::table('class_subject')
                          ->where('teacher_id', $teacher->id)->pluck('class_id'));
                })
                ->withCount('students')
                ->orderBy('grade')->orderBy('section')
                ->get(),
            'syllabi' => Syllabus::active()->orderBy('sort_order')->orderBy('board')->orderBy('grade')->get(),
        ];
    }
}
