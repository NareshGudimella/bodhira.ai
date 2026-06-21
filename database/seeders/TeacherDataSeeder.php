<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\Klass;
use App\Models\LessonProgress;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TeacherDataSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('email', 'teacher@bodhira.test')->first();
        $student = User::where('email', 'student@bodhira.test')->first();
        $class = Klass::where('grade', '9')->where('section', 'A')->first();

        if (! $teacher || ! $class) {
            return;
        }

        // 1) Two assignments for the class
        $math = Subject::where('school_id', $class->school_id)->where('name', 'Mathematics')->first();
        $a1 = Assignment::firstOrCreate(
            ['teacher_id' => $teacher->id, 'class_id' => $class->id, 'title' => 'Chapter 1 Practice Sheet'],
            [
                'subject_id' => $math?->id,
                'description' => 'Solve problems 1-15 from Number Systems exercise.',
                'due_date' => now()->addDays(7),
                'max_marks' => 50,
                'is_published' => true,
            ]
        );
        $a2 = Assignment::firstOrCreate(
            ['teacher_id' => $teacher->id, 'class_id' => $class->id, 'title' => 'Polynomials Worksheet'],
            [
                'subject_id' => $math?->id,
                'description' => 'Worksheet covering polynomial operations.',
                'due_date' => now()->addDays(14),
                'max_marks' => 30,
                'is_published' => true,
            ]
        );

        // 2) Submission for assignment 1
        if ($student) {
            AssignmentSubmission::firstOrCreate(
                ['assignment_id' => $a1->id, 'student_id' => $student->id],
                [
                    'note' => 'Completed all problems. Q11 was tricky — used substitution method.',
                    'status' => 'submitted',
                    'submitted_at' => now()->subHours(3),
                ]
            );
        }

        // 3) Attendance for last 5 days
        if ($student) {
            for ($i = 1; $i <= 5; $i++) {
                $date = Carbon::today()->subDays($i);
                Attendance::updateOrCreate(
                    ['class_id' => $class->id, 'student_id' => $student->id, 'date' => $date->toDateString()],
                    [
                        'status' => $i === 2 ? 'absent' : 'present',
                        'marked_by' => $teacher->id,
                    ]
                );
            }
        }

        // 4) A completed lesson + quiz attempt so dashboards have data
        if ($student && $math) {
            $firstLesson = $math->chapters()->first()?->lessons()->first();
            if ($firstLesson) {
                LessonProgress::updateOrCreate(
                    ['student_id' => $student->id, 'lesson_id' => $firstLesson->id],
                    [
                        'status' => 'completed',
                        'watched_seconds' => $firstLesson->duration_sec,
                        'progress_percent' => 100,
                        'last_viewed_at' => now()->subHour(),
                        'completed_at' => now()->subHour(),
                    ]
                );
            }

            $quiz = Quiz::where('subject_id', $math->id)->where('created_by', $teacher->id)->first();
            if ($quiz && QuizAttempt::where('student_id', $student->id)->where('quiz_id', $quiz->id)->doesntExist()) {
                $attempt = QuizAttempt::create([
                    'quiz_id' => $quiz->id,
                    'student_id' => $student->id,
                    'status' => 'submitted',
                    'total_marks' => $quiz->total_marks,
                    'started_at' => now()->subMinutes(20),
                    'submitted_at' => now()->subMinutes(10),
                    'score' => 0,
                ]);

                $score = 0;
                foreach ($quiz->questions as $i => $q) {
                    $correct = $i % 2 === 0;
                    $given = $correct ? $q->correct_answer : ['Z'];
                    QuizAnswer::create([
                        'attempt_id' => $attempt->id,
                        'question_id' => $q->id,
                        'answer' => $given,
                        'is_correct' => $correct,
                        'marks_awarded' => $correct ? $q->marks : 0,
                    ]);
                    if ($correct) $score += $q->marks;
                }
                $attempt->update(['score' => $score]);
            }
        }
    }
}
