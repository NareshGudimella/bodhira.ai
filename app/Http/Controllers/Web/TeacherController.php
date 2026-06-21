<?php

namespace App\Http\Controllers\Web;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Klass;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\User;
use App\Services\AdminService;
use App\Services\FileUploadService;
use App\Services\TeacherService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function __construct(
        protected TeacherService $service,
        protected FileUploadService $uploads,
        protected AdminService $admin,
    ) {}

    public function home()
    {
        $data = $this->service->dashboard(Auth::user());
        return view('teacher.home', $data);
    }

    public function classes()
    {
        $classes = $this->service->classesTaught(Auth::user());
        return view('teacher.classes', compact('classes'));
    }

    public function classShow(Klass $class)
    {
        $this->guard($class);
        $data = $this->service->classDetail($class);
        return view('teacher.class', $data);
    }

    public function student(User $student)
    {
        abort_unless($this->service->teachesStudent(Auth::user(), $student), 403);
        $data = $this->service->studentProfile($student);
        return view('teacher.student', $data);
    }

    /** Teacher adds a new student (with profile) and enrols them in this class. */
    public function storeStudent(Request $request, Klass $class)
    {
        $this->guard($class);

        $data = $request->validateWithBag('addStudent', [
            'name'     => ['required', 'string', 'max:255'],
            'roll_no'  => ['nullable', 'string', 'max:30'],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'dob'      => ['nullable', 'date', 'before:today'],
            'gender'   => ['nullable', 'in:male,female,other'],
            'password' => ['nullable', 'string', 'min:6'],
            'avatar'   => ['nullable', 'image', 'max:4096'],
        ]);

        $teacher = Auth::user();

        // Respect the school's student seat cap set by the platform admin.
        $school = $teacher->school;
        if ($school && $school->studentCount() >= $school->max_students) {
            return back()->withInput()
                ->withErrors(['name' => "Student limit reached ({$school->max_students}). Contact your school admin to raise it."], 'addStudent');
        }

        // Create the student account (auto-generates a school login username).
        $student = $this->admin->createUser($teacher, [
            'name'     => $data['name'],
            'email'    => $data['email'] ?? null,
            'phone'    => $data['phone'] ?? null,
            'gender'   => $data['gender'] ?? null,
            'dob'      => $data['dob'] ?? null,
            'password' => $data['password'] ?? null,
            'role'     => Role::Student->value,
            'grade'    => $class->grade,
        ]);

        if ($request->hasFile('avatar')) {
            $student->update(['avatar' => $this->uploads->storeCloud($request->file('avatar'), 'image')]);
        }

        // Enrol in this class with the given roll number (no duplicate rows).
        $class->students()->syncWithoutDetaching([
            $student->id => ['roll_no' => $data['roll_no'] ?? null],
        ]);

        return back()->with('status', "✓ {$student->name} added to {$class->label}.");
    }

    /** Ensure the teacher owns the class and the student is enrolled in it. */
    protected function guardStudent(Klass $class, User $student): void
    {
        $this->guard($class);
        abort_unless($class->students()->whereKey($student->id)->exists(), 404);
    }

    /** Edit a student's profile + roll number for this class. */
    public function updateStudent(Request $request, Klass $class, User $student)
    {
        $this->guardStudent($class, $student);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'roll_no'  => ['nullable', 'string', 'max:30'],
            'email'    => ['nullable', 'email', 'max:255', "unique:users,email,{$student->id}"],
            'phone'    => ['nullable', 'string', 'max:30'],
            'dob'      => ['nullable', 'date', 'before:today'],
            'gender'   => ['nullable', 'in:male,female,other'],
            'password' => ['nullable', 'string', 'min:6'],
            'avatar'   => ['nullable', 'image', 'max:4096'],
        ]);

        $student->fill([
            'name'   => $data['name'],
            'email'  => $data['email'] ?? null,
            'phone'  => $data['phone'] ?? null,
            'gender' => $data['gender'] ?? null,
            'dob'    => $data['dob'] ?? null,
        ]);
        if (! empty($data['password'])) {
            $student->password = $data['password'];
        }
        if ($request->hasFile('avatar')) {
            $old = $student->avatar;
            $student->avatar = $this->uploads->storeCloud($request->file('avatar'), 'image');
            $this->uploads->deleteCloud($old);
        }
        $student->save();

        $class->students()->updateExistingPivot($student->id, ['roll_no' => $data['roll_no'] ?? null]);

        return back()->with('status', "✓ {$student->name}'s profile updated.");
    }

    /** Activate / hold / block a student account. */
    public function studentStatus(Request $request, Klass $class, User $student)
    {
        $this->guardStudent($class, $student);

        $data = $request->validate([
            'status' => ['required', 'in:active,on_hold,blocked'],
        ]);

        $student->update(['status' => $data['status']]);

        $label = ['active' => 'activated', 'on_hold' => 'put on hold', 'blocked' => 'blocked'][$data['status']];

        return back()->with('status', "✓ {$student->name} has been {$label}.");
    }

    /** Permanently delete a student account. */
    public function removeStudent(Klass $class, User $student)
    {
        $this->guardStudent($class, $student);

        $name = $student->name;
        $this->uploads->deleteCloud($student->avatar);
        $student->delete();

        return back()->with('status', "🗑 {$name} has been deleted.");
    }

    public function attendanceForm(Request $request, Klass $class)
    {
        $this->guard($class);
        $date = $request->date('date') ?: today();
        $data = $this->service->attendanceFor($class, $date);
        return view('teacher.attendance', $data);
    }

    public function saveAttendance(Request $request, Klass $class)
    {
        $this->guard($class);
        $data = $request->validate([
            'date' => ['required', 'date'],
            'records' => ['required', 'array'],
            'records.*' => ['required', 'in:present,absent,late,excused'],
        ]);

        $count = $this->service->saveAttendance(
            $class,
            Auth::user(),
            Carbon::parse($data['date']),
            $data['records']
        );

        return redirect()->route('teacher.attendance', ['class' => $class, 'date' => $data['date']])
            ->with('status', "Attendance saved for {$count} students.");
    }

    public function assignments()
    {
        $assignments = $this->service->assignmentsByTeacher(Auth::user());
        return view('teacher.assignments', compact('assignments'));
    }

    public function assignmentCreate()
    {
        $classes = $this->service->classesTaught(Auth::user());
        $subjects = Subject::where(function ($q) {
                $u = Auth::user();
                if ($u->school_id) $q->where('school_id', $u->school_id);
            })->orderBy('name')->get();
        return view('teacher.assignment-create', compact('classes', 'subjects'));
    }

    public function assignmentStore(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
            'max_marks' => ['required', 'integer', 'min:1', 'max:1000'],
            'attachment' => ['nullable', 'file', 'max:51200'],
        ]);

        $class = Klass::findOrFail($data['class_id']);
        $this->guard($class);

        if ($request->hasFile('attachment')) {
            $data['attachment_url'] = $this->uploads->store($request->file('attachment'), 'doc', "assignments/{$class->id}");
        }
        unset($data['attachment']);

        $a = $this->service->createAssignment(Auth::user(), $data);

        return redirect()->route('teacher.assignment', $a)->with('status', 'Assignment created.');
    }

    public function assignmentShow(Assignment $assignment)
    {
        if ($assignment->teacher_id !== Auth::id()) abort(403);
        $data = $this->service->assignmentDetail($assignment);
        return view('teacher.assignment', $data);
    }

    public function gradeForm(AssignmentSubmission $submission)
    {
        if ($submission->assignment?->teacher_id !== Auth::id()) abort(403);
        $submission->load(['assignment', 'student']);
        return view('teacher.grade', compact('submission'));
    }

    public function gradeSave(Request $request, AssignmentSubmission $submission)
    {
        if ($submission->assignment?->teacher_id !== Auth::id()) abort(403);
        $data = $request->validate([
            'score' => ['required', 'integer', 'min:0'],
            'feedback' => ['nullable', 'string'],
        ]);

        $this->service->gradeSubmission($submission, Auth::user(), (int) $data['score'], $data['feedback'] ?? null);

        return redirect()->route('teacher.assignment', $submission->assignment_id)
            ->with('status', 'Submission graded.');
    }

    public function quizzes()
    {
        $quizzes = $this->service->quizzesByTeacher(Auth::user());
        return view('teacher.quizzes', compact('quizzes'));
    }

    public function quizAnalytics(Quiz $quiz)
    {
        if ($quiz->created_by !== Auth::id()) abort(403);
        $data = $this->service->quizAnalytics($quiz);
        return view('teacher.quiz-analytics', $data);
    }

    protected function guard(Klass $class): void
    {
        if (! $this->service->teachesClass(Auth::user(), $class)) abort(403);
    }
}
