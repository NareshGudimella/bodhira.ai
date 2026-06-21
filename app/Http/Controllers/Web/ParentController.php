<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ParentService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    public function __construct(protected ParentService $service) {}

    public function home()
    {
        $data = $this->service->dashboard(Auth::user());
        return view('parent.home', $data);
    }

    public function child(User $student)
    {
        $this->guard($student);
        $data = $this->service->childOverview($student);
        return view('parent.child', $data);
    }

    public function attendance(Request $request, User $student)
    {
        $this->guard($student);
        $month = $request->filled('month') ? Carbon::parse($request->string('month').'-01') : null;
        $data = $this->service->childAttendance($student, $month);
        return view('parent.attendance', $data);
    }

    public function performance(User $student)
    {
        $this->guard($student);
        $data = $this->service->childPerformance($student);
        return view('parent.performance', $data);
    }

    public function assignments(User $student)
    {
        $this->guard($student);
        $data = $this->service->childAssignments($student);
        return view('parent.assignments', $data);
    }

    protected function guard(User $student): void
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $this->service->guardChild($user, $student)) {
            abort(403);
        }
    }
}
