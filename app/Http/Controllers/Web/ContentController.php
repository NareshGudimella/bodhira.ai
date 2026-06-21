<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\User;
use App\Services\ContentService;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class ContentController extends Controller
{
    public function __construct(
        protected ContentService $service,
        protected FileUploadService $uploads,
    ) {
        View::composer('content.*', function ($view) {
            /** @var User|null $u */
            $u = Auth::user();
            $layout = match (true) {
                $u && $u->isSuperAdmin() => 'layouts.super',
                $u && $u->isAdmin()      => 'layouts.admin',
                default                  => 'layouts.teacher',
            };
            $view->with('layout', $layout);
        });
    }

    public function library()
    {
        /** @var User $u */
        $u = Auth::user();
        $data = $this->service->library($u);
        return view('content.library', $data);
    }

    public function subject(Subject $subject)
    {
        $this->guardSubject($subject);
        $chapters = $this->service->chaptersFor($subject);
        return view('content.subject', compact('subject', 'chapters'));
    }

    public function chapterStore(Request $request, Subject $subject)
    {
        $this->guardSubject($subject);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $this->service->createChapter($subject, $data);
        return back()->with('status', 'Chapter created.');
    }

    public function chapterDelete(Chapter $chapter)
    {
        $this->guardSubject($chapter->subject);
        $subject = $chapter->subject;
        $this->service->deleteChapter($chapter);
        return redirect()->route('content.subject', $subject)->with('status', 'Chapter deleted.');
    }

    public function chapter(Chapter $chapter)
    {
        $this->guardSubject($chapter->subject);
        $chapter->load(['subject', 'lessons']);
        return view('content.chapter', compact('chapter'));
    }

    public function lessonStore(Request $request, Chapter $chapter)
    {
        $this->guardSubject($chapter->subject);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'type' => ['required', Rule::in(['video', 'pdf', 'text'])],
            'content_url' => ['nullable', 'url'],
            'content_file' => ['nullable', 'file', 'max:204800'],
            'content_body' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'url'],
            'thumbnail_file' => ['nullable', 'image', 'max:10240'],
            // Auto-extracted from the uploaded video by the form's JS; a JPEG data URL.
            'thumbnail_data' => ['nullable', 'string', 'max:5000000'],
            'duration_sec' => ['nullable', 'integer', 'min:0'],
            'is_free' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('content_file')) {
            $category = $data['type'] === 'pdf' ? 'pdf' : 'video';
            $data['content_url'] = $this->uploads->store($request->file('content_file'), $category, "lessons/{$chapter->id}");
        }

        // Thumbnail precedence: explicit URL → explicit upload → auto-extracted from video
        if ($request->hasFile('thumbnail_file')) {
            $data['thumbnail'] = $this->uploads->store($request->file('thumbnail_file'), 'image', "lessons/{$chapter->id}/thumbnails");
        } elseif (empty($data['thumbnail']) && ! empty($data['thumbnail_data'])) {
            $data['thumbnail'] = $this->saveDataUrlThumbnail($data['thumbnail_data'], $chapter->id);
        }

        unset($data['content_file'], $data['thumbnail_file'], $data['thumbnail_data']);

        $this->service->createLesson($chapter, $data);
        return back()->with('status', 'Lesson added.');
    }

    /**
     * Decode a `data:image/jpeg;base64,…` URL into a file on the public disk and
     * return its URL. Returns null on a malformed input.
     */
    protected function saveDataUrlThumbnail(string $dataUrl, int $chapterId): ?string
    {
        if (! preg_match('#^data:image/(jpeg|png|webp);base64,(.+)$#', $dataUrl, $m)) {
            return null;
        }
        $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $bytes = base64_decode($m[2], true);
        if ($bytes === false || strlen($bytes) > 5 * 1024 * 1024) {
            return null;
        }

        $name = 'auto-'.\Illuminate\Support\Str::random(10).'.'.$ext;
        $path = "lessons/{$chapterId}/thumbnails/{$name}";
        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $bytes);

        return $this->uploads->publicUrl($path);
    }

    public function lessonEdit(Lesson $lesson)
    {
        $this->guardSubject($lesson->chapter?->subject);
        $lesson->load('chapter.subject');
        return view('content.lesson-edit', compact('lesson'));
    }

    public function lessonUpdate(Request $request, Lesson $lesson)
    {
        $this->guardSubject($lesson->chapter?->subject);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'type' => ['required', Rule::in(['video', 'pdf', 'text'])],
            'content_url' => ['nullable', 'url'],
            'content_file' => ['nullable', 'file', 'max:204800'],
            'content_body' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'url'],
            'thumbnail_file' => ['nullable', 'image', 'max:10240'],
            // Auto-extracted from the uploaded video by the form's JS; a JPEG data URL.
            'thumbnail_data' => ['nullable', 'string', 'max:5000000'],
            'duration_sec' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_free' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        // Replacement video / PDF — store the new file and delete the old one.
        if ($request->hasFile('content_file')) {
            $category = $data['type'] === 'pdf' ? 'pdf' : 'video';
            $new = $this->uploads->store($request->file('content_file'), $category, "lessons/{$lesson->chapter_id}");
            $this->uploads->delete($lesson->content_url);
            $data['content_url'] = $new;
        } else {
            // Keep the existing media unless a URL was explicitly provided.
            $data['content_url'] = $request->filled('content_url') ? $request->input('content_url') : $lesson->content_url;
        }

        // Thumbnail precedence: explicit upload → auto-extracted video frame →
        // explicitly typed URL → keep the existing thumbnail.
        if ($request->hasFile('thumbnail_file')) {
            $this->uploads->delete($lesson->thumbnail);
            $data['thumbnail'] = $this->uploads->store($request->file('thumbnail_file'), 'image', "lessons/{$lesson->chapter_id}/thumbnails");
        } elseif (! empty($data['thumbnail_data']) && ($auto = $this->saveDataUrlThumbnail($data['thumbnail_data'], $lesson->chapter_id))) {
            $this->uploads->delete($lesson->thumbnail);
            $data['thumbnail'] = $auto;
        } else {
            $data['thumbnail'] = $request->filled('thumbnail') ? $request->input('thumbnail') : $lesson->thumbnail;
        }

        unset($data['content_file'], $data['thumbnail_file'], $data['thumbnail_data']);

        $this->service->updateLesson($lesson, $data);

        return redirect()->route('content.chapter', $lesson->chapter)->with('status', 'Lesson updated.');
    }

    public function lessonDelete(Lesson $lesson)
    {
        $this->guardSubject($lesson->chapter?->subject);
        $chapter = $lesson->chapter;
        $this->service->deleteLesson($lesson);
        return redirect()->route('content.chapter', $chapter)->with('status', 'Lesson deleted.');
    }

    public function quizBuilder()
    {
        /** @var User $u */
        $u = Auth::user();
        $subjects = Subject::when($u->school_id, fn ($q) => $q->where('school_id', $u->school_id))
            ->orderBy('name')->get();
        $quizzes = Quiz::with(['subject', 'chapter'])
            ->withCount('questions')
            ->where('created_by', $u->id)
            ->latest()->get();
        return view('content.quiz-builder', compact('subjects', 'quizzes'));
    }

    public function quizStore(Request $request)
    {
        /** @var User $u */
        $u = Auth::user();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'duration_min' => ['required', 'integer', 'min:1', 'max:300'],
            'pass_marks' => ['nullable', 'integer', 'min:0'],
        ]);
        $quiz = $this->service->createQuiz($u, $data);
        return redirect()->route('content.quiz.edit', $quiz)->with('status', 'Quiz created — add questions below.');
    }

    public function quizEdit(Quiz $quiz)
    {
        $this->guardQuiz($quiz);
        $quiz->load(['questions' => fn ($q) => $q->orderBy('sort_order')]);
        $subjects = Subject::when(Auth::user()->school_id, fn ($q) => $q->where('school_id', Auth::user()->school_id))
            ->orderBy('name')->get();
        $chapters = Chapter::where('subject_id', $quiz->subject_id)->orderBy('sort_order')->get();
        return view('content.quiz-edit', compact('quiz', 'subjects', 'chapters'));
    }

    public function quizUpdate(Request $request, Quiz $quiz)
    {
        $this->guardQuiz($quiz);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'chapter_id' => ['nullable', 'exists:chapters,id'],
            'duration_min' => ['required', 'integer', 'min:1', 'max:300'],
            'pass_marks' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $this->service->updateQuiz($quiz, $data);
        return back()->with('status', 'Quiz updated.');
    }

    public function questionStore(Request $request, Quiz $quiz)
    {
        $this->guardQuiz($quiz);
        $data = $request->validate([
            'body' => ['required', 'string'],
            'type' => ['required', Rule::in(['mcq', 'tf', 'short'])],
            'marks' => ['required', 'integer', 'min:1', 'max:50'],
            'options' => ['nullable', 'array'],
            'options.*' => ['nullable', 'string', 'max:240'],
            'correct_answer' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
        ]);
        $this->service->addQuestion($quiz, $data);
        return back()->with('status', 'Question added.');
    }

    public function questionDelete(Question $question)
    {
        $this->guardQuiz($question->quiz);
        $quiz = $question->quiz;
        $this->service->deleteQuestion($question);
        return redirect()->route('content.quiz.edit', $quiz)->with('status', 'Question removed.');
    }

    protected function guardSubject(?Subject $subject): void
    {
        if (! $subject) abort(404);
        /** @var User $u */
        $u = Auth::user();
        if ($subject->school_id && $u->school_id && $subject->school_id !== $u->school_id) {
            abort(403);
        }
    }

    protected function guardQuiz(?Quiz $quiz): void
    {
        if (! $quiz) abort(404);
        if ($quiz->created_by !== Auth::id()) {
            /** @var User $u */
            $u = Auth::user();
            // Super admin owns all content; admins may edit quizzes in their school.
            if (! $u->isSuperAdmin() && (! $u->isAdmin() || $quiz->school_id !== $u->school_id)) {
                abort(403);
            }
        }
    }
}
