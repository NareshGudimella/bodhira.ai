<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Services\ContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SyllabusController extends Controller
{
    public function __construct(protected ContentService $content) {}

    public function index()
    {
        $syllabi = Syllabus::withCount(['subjects', 'schools'])
            ->orderBy('sort_order')->orderBy('board')->orderBy('grade')->get();
        return view('super.syllabi.index', compact('syllabi'));
    }

    public function create()
    {
        return view('super.syllabi.form', ['syllabus' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSyllabus($request);
        $data['slug'] = strtolower(str_replace('_', '-', $data['board'])).'-grade-'.$data['grade'];
        $syllabus = Syllabus::create($data);
        return redirect()->route('super.syllabus.show', $syllabus)->with('status', "Syllabus '{$syllabus->name}' created.");
    }

    public function show(Syllabus $syllabus)
    {
        $subjects = $syllabus->subjects()->whereNull('school_id')->withCount('chapters')->get();
        return view('super.syllabi.show', compact('syllabus', 'subjects'));
    }

    public function edit(Syllabus $syllabus)
    {
        return view('super.syllabi.form', compact('syllabus'));
    }

    public function update(Request $request, Syllabus $syllabus)
    {
        $data = $this->validateSyllabus($request, $syllabus);
        $syllabus->fill($data)->save();
        return redirect()->route('super.syllabus.show', $syllabus)->with('status', 'Syllabus updated.');
    }

    public function destroy(Syllabus $syllabus)
    {
        $syllabus->delete();
        return redirect()->route('super.syllabi')->with('status', 'Syllabus deleted.');
    }

    // --- Subjects within a syllabus ---

    public function subjectStore(Request $request, Syllabus $syllabus)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:8'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);
        Subject::create([
            'syllabus_id' => $syllabus->id,
            'school_id' => null,
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(4),
            'grade' => $syllabus->grade,
            'icon' => $data['icon'] ?? '📘',
            'color' => $data['color'] ?? '#C49560',
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);
        return back()->with('status', 'Subject added to syllabus.');
    }

    public function subjectDestroy(Syllabus $syllabus, Subject $subject)
    {
        abort_unless($subject->syllabus_id === $syllabus->id && $subject->school_id === null, 403);
        $subject->delete();
        return back()->with('status', 'Subject removed.');
    }

    public function subjectShow(Syllabus $syllabus, Subject $subject)
    {
        abort_unless($subject->syllabus_id === $syllabus->id && $subject->school_id === null, 404);
        $chapters = $this->content->chaptersFor($subject);
        return view('super.syllabi.subject', compact('syllabus', 'subject', 'chapters'));
    }

    public function chapterStore(Request $request, Syllabus $syllabus, Subject $subject)
    {
        abort_unless($subject->syllabus_id === $syllabus->id && $subject->school_id === null, 404);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
        ]);
        $this->content->createChapter($subject, $data);
        return back()->with('status', 'Chapter added.');
    }

    protected function validateSyllabus(Request $request, ?Syllabus $syllabus = null): array
    {
        $boardGradeUnique = Rule::unique('syllabi')->where(fn ($q) => $q->where('board', $request->input('board')));
        if ($syllabus) {
            $boardGradeUnique->ignore($syllabus->id);
        }

        return $request->validate([
            'board' => ['required', 'string', 'max:30'],
            'grade' => ['required', 'string', 'max:10', $boardGradeUnique],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
