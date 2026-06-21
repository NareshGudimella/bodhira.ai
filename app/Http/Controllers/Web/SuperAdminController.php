<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\StudentEnquiry;
use App\Models\Syllabus;
use App\Services\SuperAdminService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{
    public function __construct(protected SuperAdminService $service) {}

    public function home()
    {
        $data = $this->service->dashboard();
        return view('super.home', $data);
    }

    public function schools(Request $request)
    {
        $q = $request->string('q')->toString() ?: null;
        $status = $request->string('status')->toString() ?: null;
        $plan = $request->string('plan')->toString() ?: null;
        $schools = $this->service->paginatedSchools($q, $status, $plan);
        return view('super.schools', compact('schools', 'q', 'status', 'plan'));
    }

    public function schoolCreate()
    {
        return view('super.school-form', ['school' => null, 'syllabi' => $this->syllabusOptions(), 'selectedSyllabi' => []]);
    }

    public function schoolStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'code' => ['nullable', 'string', 'max:20', 'unique:schools,code'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'plan' => ['nullable', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'plan_expires_at' => ['nullable', 'date'],
            'max_teachers' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'max_students' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'ai_daily_token_limit' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'syllabi' => ['nullable', 'array'],
            'syllabi.*' => ['integer', 'exists:syllabi,id'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:5120'],
        ]);
        $school = $this->service->createSchool($data, $request->file('logo'));
        return redirect()->route('super.school', $school)->with('status', "School {$school->name} created (code: {$school->code}).");
    }

    public function schoolShow(School $school)
    {
        $data = $this->service->schoolDetail($school);
        return view('super.school', $data);
    }

    public function schoolEdit(School $school)
    {
        return view('super.school-form', [
            'school' => $school,
            'syllabi' => $this->syllabusOptions(),
            'selectedSyllabi' => $school->syllabi()->pluck('syllabi.id')->all(),
        ]);
    }

    public function schoolUpdate(Request $request, School $school)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'plan' => ['nullable', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'plan_expires_at' => ['nullable', 'date'],
            'max_teachers' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'max_students' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'ai_daily_token_limit' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'syllabi' => ['nullable', 'array'],
            'syllabi.*' => ['integer', 'exists:syllabi,id'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:5120'],
        ]);
        $this->service->updateSchool($school, $data, $request->file('logo'));
        return redirect()->route('super.school', $school)->with('status', 'School updated.');
    }

    /** All active syllabi grouped for the school form's board selector. */
    protected function syllabusOptions()
    {
        return Syllabus::where('is_active', true)
            ->orderBy('board')->orderBy('grade')->orderBy('name')->get();
    }

    public function schoolToggle(School $school)
    {
        $s = $this->service->toggleSchoolStatus($school);
        return back()->with('status', "{$s->name} is now {$s->status}.");
    }

    public function users(Request $request)
    {
        $role = $request->string('role')->toString() ?: null;
        $schoolId = $request->filled('school_id') ? (int) $request->integer('school_id') : null;
        $q = $request->string('q')->toString() ?: null;
        $users = $this->service->paginatedPlatformUsers($role, $schoolId, $q);
        $schools = School::orderBy('name')->get(['id', 'name']);
        return view('super.users', compact('users', 'role', 'schoolId', 'q', 'schools'));
    }

    public function revenue()
    {
        $data = $this->service->revenue();
        return view('super.revenue', $data);
    }

    public function aiUsage()
    {
        $data = $this->service->aiUsage();
        return view('super.ai', $data);
    }

    public function health()
    {
        $data = $this->service->systemHealth();
        return view('super.health', $data);
    }

    /** Interested-student enquiries captured from the public registration form. */
    public function enquiries(Request $request)
    {
        $status = $request->string('status')->toString() ?: null;

        $enquiries = StudentEnquiry::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = StudentEnquiry::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('super.enquiries', compact('enquiries', 'status', 'counts'));
    }

    public function enquiryStatus(Request $request, StudentEnquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(StudentEnquiry::STATUSES)],
        ]);
        $enquiry->update($data);

        return back()->with('status', 'Enquiry updated.');
    }
}
