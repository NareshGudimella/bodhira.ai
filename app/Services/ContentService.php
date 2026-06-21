<?php

namespace App\Services;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ContentService
{
    public function library(User $user): array
    {
        $sid = $user->school_id;

        $subjects = Subject::withCount(['chapters', 'quizzes'])
            ->when($sid, fn ($q) => $q->where('school_id', $sid))
            ->orderBy('name')->get();

        $totals = [
            'subjects' => $subjects->count(),
            'chapters' => Chapter::whereIn('subject_id', $subjects->pluck('id'))->count(),
            'lessons' => Lesson::whereHas('chapter', fn ($q) => $q->whereIn('subject_id', $subjects->pluck('id')))->count(),
            'quizzes' => Quiz::whereIn('subject_id', $subjects->pluck('id'))->count(),
        ];

        return [
            'subjects' => $subjects,
            'totals' => $totals,
        ];
    }

    public function chaptersFor(Subject $subject): Collection
    {
        return $subject->chapters()->withCount('lessons')->orderBy('sort_order')->get();
    }

    public function createChapter(Subject $subject, array $data): Chapter
    {
        return Chapter::create([
            'subject_id' => $subject->id,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::random(4),
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $subject->chapters()->max('sort_order') + 1),
            'is_published' => (bool) ($data['is_published'] ?? true),
        ]);
    }

    public function updateChapter(Chapter $chapter, array $data): Chapter
    {
        $chapter->fill([
            'title' => $data['title'] ?? $chapter->title,
            'description' => $data['description'] ?? $chapter->description,
            'sort_order' => $data['sort_order'] ?? $chapter->sort_order,
            'is_published' => isset($data['is_published']) ? (bool) $data['is_published'] : $chapter->is_published,
        ])->save();
        return $chapter;
    }

    public function deleteChapter(Chapter $chapter): void
    {
        $chapter->delete();
    }

    public function createLesson(Chapter $chapter, array $data): Lesson
    {
        return Lesson::create([
            'chapter_id' => $chapter->id,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::random(4),
            'type' => $data['type'] ?? 'video',
            'thumbnail' => $data['thumbnail'] ?? null,
            'content_url' => $data['content_url'] ?? null,
            'content_body' => $data['content_body'] ?? null,
            'duration_sec' => (int) ($data['duration_sec'] ?? 0),
            'sort_order' => (int) ($data['sort_order'] ?? $chapter->lessons()->max('sort_order') + 1),
            'is_free' => (bool) ($data['is_free'] ?? false),
            'is_published' => (bool) ($data['is_published'] ?? true),
        ]);
    }

    /**
     * Update an existing lesson's details. Only keys present in $data are
     * changed; the slug is kept stable so existing links don't break.
     */
    public function updateLesson(Lesson $lesson, array $data): Lesson
    {
        $lesson->fill([
            'title' => $data['title'] ?? $lesson->title,
            'type' => $data['type'] ?? $lesson->type,
            'thumbnail' => array_key_exists('thumbnail', $data) ? $data['thumbnail'] : $lesson->thumbnail,
            'content_url' => array_key_exists('content_url', $data) ? $data['content_url'] : $lesson->content_url,
            'content_body' => array_key_exists('content_body', $data) ? $data['content_body'] : $lesson->content_body,
            'duration_sec' => (int) ($data['duration_sec'] ?? $lesson->duration_sec),
            'sort_order' => (int) ($data['sort_order'] ?? $lesson->sort_order),
            'is_free' => (bool) ($data['is_free'] ?? false),
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]);
        $lesson->save();

        return $lesson;
    }

    public function deleteLesson(Lesson $lesson): void
    {
        $lesson->delete();
    }

    public function createQuiz(User $author, array $data): Quiz
    {
        return Quiz::create([
            'school_id' => $author->school_id,
            'subject_id' => $data['subject_id'] ?? null,
            'chapter_id' => $data['chapter_id'] ?? null,
            'created_by' => $author->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_min' => (int) ($data['duration_min'] ?? 15),
            'total_marks' => 0,
            'pass_marks' => (int) ($data['pass_marks'] ?? 0),
            'shuffle_questions' => (bool) ($data['shuffle_questions'] ?? true),
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]);
    }

    public function updateQuiz(Quiz $quiz, array $data): Quiz
    {
        $quiz->fill(collect($data)->only([
            'title', 'description', 'duration_min', 'pass_marks',
            'shuffle_questions', 'is_published', 'subject_id', 'chapter_id',
        ])->all())->save();
        return $quiz;
    }

    public function addQuestion(Quiz $quiz, array $data): Question
    {
        $options = $this->cleanOptions($data['options'] ?? []);
        $correct = is_array($data['correct_answer'] ?? null)
            ? $data['correct_answer']
            : array_filter(array_map('trim', explode(',', (string) ($data['correct_answer'] ?? ''))));

        $q = Question::create([
            'quiz_id' => $quiz->id,
            'body' => $data['body'],
            'type' => $data['type'] ?? 'mcq',
            'marks' => (int) ($data['marks'] ?? 1),
            'options' => $options,
            'correct_answer' => array_values($correct),
            'explanation' => $data['explanation'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $quiz->questions()->max('sort_order') + 1),
        ]);

        $this->recomputeQuizMarks($quiz);
        return $q;
    }

    public function deleteQuestion(Question $question): void
    {
        $quiz = $question->quiz;
        $question->delete();
        if ($quiz) {
            $this->recomputeQuizMarks($quiz);
        }
    }

    protected function recomputeQuizMarks(Quiz $quiz): void
    {
        $quiz->total_marks = (int) $quiz->questions()->sum('marks');
        if ($quiz->pass_marks > $quiz->total_marks) {
            $quiz->pass_marks = $quiz->total_marks;
        }
        $quiz->save();
    }

    protected function cleanOptions(array $options): array
    {
        $clean = [];
        foreach ($options as $i => $opt) {
            if (is_string($opt)) {
                $text = trim($opt);
                if ($text === '') continue;
                $clean[] = ['key' => chr(65 + $i), 'text' => $text];
            } elseif (is_array($opt)) {
                $text = trim((string) ($opt['text'] ?? ''));
                if ($text === '') continue;
                $clean[] = [
                    'key' => $opt['key'] ?? chr(65 + count($clean)),
                    'text' => $text,
                ];
            }
        }
        return $clean;
    }
}
