<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\LiveClass;
use App\Services\LiveClassService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveClassApiController extends ApiController
{
    public function __construct(protected LiveClassService $service) {}

    public function index(Request $request): JsonResponse
    {
        $student = $request->user();
        $all = $this->service->listForStudent($student);

        return $this->ok([
            'live_now' => $all->filter(fn ($c) => $c->is_live)->values()->map(fn ($c) => $this->serialise($c))->all(),
            'upcoming' => $all->filter(fn ($c) => $c->is_scheduled)->values()->map(fn ($c) => $this->serialise($c))->all(),
            'past'     => $all->filter(fn ($c) => $c->is_ended)->take(20)->values()->map(fn ($c) => $this->serialise($c))->all(),
        ]);
    }

    public function show(Request $request, LiveClass $live): JsonResponse
    {
        if (! $this->canAccess($request, $live)) {
            return $this->fail('You are not in the audience for this live class.', 403);
        }
        $live->load(['host', 'klass', 'syllabus', 'subject']);

        return $this->ok($this->serialise($live, detail: true));
    }

    public function join(Request $request, LiveClass $live): JsonResponse
    {
        if (! $this->canAccess($request, $live)) {
            return $this->fail('You are not in the audience for this live class.', 403);
        }
        if ($live->live_status === 'cancelled') {
            return $this->fail('This class was cancelled.', 410);
        }
        if (empty($live->meeting_url)) {
            return $this->fail('No meeting URL configured for this class.', 422);
        }

        $this->service->recordJoin($live, $request->user());

        return $this->ok([
            'meeting_url' => $live->meeting_url,
            'provider'    => $live->provider,
            'live_status' => $live->live_status,
        ], 'Recorded join.');
    }

    protected function canAccess(Request $request, LiveClass $live): bool
    {
        $u = $request->user();
        $classIds = $u->enrolledClasses()->pluck('classes.id')->all();

        return ($live->class_id && in_array($live->class_id, $classIds, true))
            || ($live->syllabus_id && $u->syllabus_id === $live->syllabus_id)
            || ($live->school_id && $u->school_id === $live->school_id && $live->class_id === null);
    }

    protected function serialise(LiveClass $lc, bool $detail = false): array
    {
        $base = [
            'id'           => $lc->id,
            'title'        => $lc->title,
            'scheduled_at' => $lc->scheduled_at?->toIso8601String(),
            'duration_min' => $lc->duration_min,
            'host_name'    => $lc->host?->name,
            'live_status'  => $lc->live_status,
            'subject_id'   => $lc->subject_id,
        ];
        if ($detail) {
            $base['description'] = $lc->description;
            $base['provider']    = $lc->provider;
            $base['meeting_url'] = in_array($lc->live_status, ['live', 'scheduled']) ? $lc->meeting_url : null;
            $base['subject']     = $lc->subject?->name;
        }
        return $base;
    }
}
