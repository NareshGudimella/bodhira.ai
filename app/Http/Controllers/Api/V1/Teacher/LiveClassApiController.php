<?php

namespace App\Http\Controllers\Api\V1\Teacher;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\LiveClass;
use App\Notifications\LiveClassScheduled;
use App\Services\LiveClassService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LiveClassApiController extends ApiController
{
    public function __construct(protected LiveClassService $service) {}

    public function index(Request $request): JsonResponse
    {
        $classes = $this->service->listForHost($request->user());

        return $this->ok($classes->map(fn (LiveClass $lc) => $this->serialise($lc))->all());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:200'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'scope_type'   => ['required', Rule::in(['class', 'syllabus', 'school'])],
            'class_id'     => ['nullable', 'exists:classes,id', 'required_if:scope_type,class'],
            'syllabus_id'  => ['nullable', 'exists:syllabi,id', 'required_if:scope_type,syllabus'],
            'subject_id'   => ['nullable', 'exists:subjects,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_min' => ['required', 'integer', 'min:5', 'max:480'],
            'provider'     => ['required', Rule::in(['jitsi', 'external'])],
            'meeting_url'  => ['nullable', 'url', 'max:500', 'required_if:provider,external'],
        ]);

        if ($data['scope_type'] === 'class')         { $data['syllabus_id'] = null; }
        elseif ($data['scope_type'] === 'syllabus')  { $data['class_id'] = null; }
        else                                          { $data['class_id'] = null; $data['syllabus_id'] = null; }

        $lc = $this->service->schedule($request->user(), $data);
        $this->notifyAudience($lc);

        return $this->ok($this->serialise($lc), 'Live class scheduled.', 201);
    }

    public function show(Request $request, LiveClass $live): JsonResponse
    {
        if ($live->host_id !== $request->user()->id) {
            return $this->fail('Forbidden.', 403);
        }
        $live->load(['klass', 'syllabus', 'subject', 'attendees.user']);

        return $this->ok($this->serialise($live, attendees: true));
    }

    public function cancel(Request $request, LiveClass $live): JsonResponse
    {
        if ($live->host_id !== $request->user()->id) {
            return $this->fail('Forbidden.', 403);
        }
        $this->service->cancel($live);

        return $this->ok($this->serialise($live->fresh()), 'Live class cancelled.');
    }

    protected function serialise(LiveClass $lc, bool $attendees = false): array
    {
        $base = [
            'id'           => $lc->id,
            'title'        => $lc->title,
            'description'  => $lc->description,
            'scheduled_at' => $lc->scheduled_at?->toIso8601String(),
            'duration_min' => $lc->duration_min,
            'provider'     => $lc->provider,
            'meeting_url'  => $lc->meeting_url,
            'status'       => $lc->status,
            'live_status'  => $lc->live_status,
            'class_id'     => $lc->class_id,
            'syllabus_id'  => $lc->syllabus_id,
            'subject_id'   => $lc->subject_id,
        ];

        if ($attendees) {
            $base['attendees'] = $lc->attendees->map(fn ($a) => [
                'user_id'   => $a->user_id,
                'name'      => $a->user?->name,
                'joined_at' => $a->joined_at?->toIso8601String(),
                'left_at'   => $a->left_at?->toIso8601String(),
            ])->all();
        }

        return $base;
    }

    protected function notifyAudience(LiveClass $lc): void
    {
        $students = collect();
        if ($lc->class_id) {
            $klass = \App\Models\Klass::find($lc->class_id);
            $students = $klass?->students()->get() ?? collect();
        } elseif ($lc->syllabus_id) {
            $students = \App\Models\User::where('syllabus_id', $lc->syllabus_id)
                ->where('role', \App\Enums\Role::Student->value)->get();
        } elseif ($lc->school_id) {
            $students = \App\Models\User::where('school_id', $lc->school_id)
                ->where('role', \App\Enums\Role::Student->value)->get();
        }
        foreach ($students as $s) {
            $s->notify(new LiveClassScheduled($lc));
        }
    }
}
