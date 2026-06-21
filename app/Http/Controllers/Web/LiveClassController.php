<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LiveClass;
use App\Models\User;
use App\Notifications\LiveClassScheduled;
use App\Services\LiveClassService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LiveClassController extends Controller
{
    public function __construct(protected LiveClassService $service) {}

    /* ============ Teacher ============ */

    public function teacherIndex()
    {
        /** @var User $u */
        $u = Auth::user();
        $classes = $this->service->listForHost($u);
        return view('teacher.live.index', compact('classes'));
    }

    public function teacherCreate()
    {
        $scopes = $this->service->teacherScopes(Auth::user());
        return view('teacher.live.form', $scopes + ['liveClass' => null]);
    }

    public function teacherStore(Request $request)
    {
        $data = $this->validateForm($request);
        $lc = $this->service->schedule(Auth::user(), $data);

        $this->notifyAudience($lc);

        return redirect()->route('teacher.live.show', $lc)->with('status', "Live class scheduled. Share the link to invite anyone outside your audience.");
    }

    public function teacherShow(LiveClass $live)
    {
        $this->guardHost($live);
        $live->load(['klass', 'syllabus', 'subject', 'host', 'attendees.user']);
        return view('teacher.live.show', ['live' => $live]);
    }

    public function teacherCancel(LiveClass $live)
    {
        $this->guardHost($live);
        $this->service->cancel($live);
        return back()->with('status', 'Live class cancelled.');
    }

    /* ============ Student ============ */

    public function studentIndex()
    {
        /** @var User $u */
        $u = Auth::user();
        $all = $this->service->listForStudent($u);

        $upcoming = $all->filter(fn ($c) => $c->is_scheduled)->values();
        $liveNow  = $all->filter(fn ($c) => $c->is_live)->values();
        $past     = $all->filter(fn ($c) => $c->is_ended)->take(10)->values();

        return view('student.live.index', compact('upcoming', 'liveNow', 'past'));
    }

    public function studentShow(LiveClass $live)
    {
        $this->guardStudentAccess($live);
        $live->load(['host', 'klass', 'syllabus', 'subject']);
        return view('student.live.show', ['live' => $live]);
    }

    public function studentJoin(LiveClass $live)
    {
        $this->guardStudentAccess($live);
        abort_if($live->live_status === 'cancelled', 410, 'This class was cancelled.');
        abort_if(empty($live->meeting_url), 422, 'No meeting URL configured for this class.');

        $this->service->recordJoin($live, Auth::user());

        return redirect()->away($live->meeting_url);
    }

    /* ============ Helpers ============ */

    protected function validateForm(Request $request): array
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

        // Normalise scope — null the irrelevant FKs based on what the user picked.
        if ($data['scope_type'] === 'class') {
            $data['syllabus_id'] = null;
        } elseif ($data['scope_type'] === 'syllabus') {
            $data['class_id'] = null;
        } else { // 'school' — neither
            $data['class_id'] = null;
            $data['syllabus_id'] = null;
        }

        return $data;
    }

    protected function notifyAudience(LiveClass $lc): void
    {
        $students = collect();

        if ($lc->class_id) {
            $klass = \App\Models\Klass::find($lc->class_id);
            $students = $klass?->students()->get() ?? collect();
        } elseif ($lc->syllabus_id) {
            $students = User::where('syllabus_id', $lc->syllabus_id)
                ->where('role', \App\Enums\Role::Student->value)
                ->get();
        } elseif ($lc->school_id) {
            $students = User::where('school_id', $lc->school_id)
                ->where('role', \App\Enums\Role::Student->value)
                ->get();
        }

        foreach ($students as $s) {
            $s->notify(new LiveClassScheduled($lc));
        }
    }

    protected function guardHost(LiveClass $live): void
    {
        if ($live->host_id !== Auth::id()) {
            /** @var User $u */
            $u = Auth::user();
            if (! $u->isAdmin() || $live->school_id !== $u->school_id) abort(403);
        }
    }

    protected function guardStudentAccess(LiveClass $live): void
    {
        /** @var User $u */
        $u = Auth::user();
        $classIds = $u->enrolledClasses()->pluck('classes.id')->all();

        $ok = ($live->class_id && in_array($live->class_id, $classIds, true))
            || ($live->syllabus_id && $u->syllabus_id === $live->syllabus_id)
            || ($live->school_id && $u->school_id === $live->school_id && $live->class_id === null);

        if (! $ok) abort(403, 'You are not in the audience for this live class.');
    }
}
