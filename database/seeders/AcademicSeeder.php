<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Klass;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AcademicSeeder extends Seeder
{
    /**
     * Public sample MP4s — verified to respond with HTTP 206 Partial Content
     * (needed for HTML5 video scrubbing / range requests / fullscreen seek).
     */
    protected const SAMPLE_VIDEOS = [
        'https://download.blender.org/peach/bigbuckbunny_movies/BigBuckBunny_320x180.mp4',
        'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4',
        'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4',
        'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4',
        'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',
        'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4',
        'https://test-videos.co.uk/vids/jellyfish/mp4/h264/360/Jellyfish_360_10s_1MB.mp4',
        'https://www.w3schools.com/html/mov_bbb.mp4',
        'https://www.learningcontainer.com/wp-content/uploads/2020/05/sample-mp4-file.mp4',
    ];

    protected const SAMPLE_PDFS = [
        'https://www.africau.edu/images/default/sample.pdf',
        'https://www.orimi.com/pdf-test.pdf',
        'https://www.adobe.com/support/products/enterprise/knowledgecenter/media/c4611_sample_explain.pdf',
    ];

    public function run(): void
    {
        $school = School::where('code', 'BDH001')->first();
        if (! $school) {
            return;
        }

        $teacher = User::where('email', 'teacher@bodhira.test')->first();
        $klass = Klass::where('school_id', $school->id)->where('grade', '9')->first();

        $subjects = [
            ['name' => 'Mathematics',      'icon' => '🧮', 'color' => '#06B6D4'],
            ['name' => 'Science',          'icon' => '🔬', 'color' => '#10B981'],
            ['name' => 'English',          'icon' => '📖', 'color' => '#F59E0B'],
            ['name' => 'Social Studies',   'icon' => '🌏', 'color' => '#EF4444'],
            ['name' => 'Computer Science', 'icon' => '💻', 'color' => '#8B5CF6'],
        ];

        $videoCursor = 0;
        $pdfCursor = 0;

        foreach ($subjects as $i => $row) {
            $subject = Subject::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'slug' => Str::slug($row['name']),
                    'grade' => '9',
                ],
                [
                    'name' => $row['name'],
                    'icon' => $row['icon'],
                    'color' => $row['color'],
                    'description' => "Grade 9 {$row['name']} syllabus aligned with NCERT.",
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]
            );

            if ($klass) {
                $klass->subjects()->syncWithoutDetaching([
                    $subject->id => ['teacher_id' => $teacher?->id],
                ]);
            }

            $chapters = $this->chaptersFor($row['name']);

            foreach ($chapters as $cIndex => $chapterDef) {
                $cNum = $cIndex + 1;
                $chapter = Chapter::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'slug' => Str::slug("ch-{$cNum}-{$row['name']}"),
                    ],
                    [
                        'title' => "Chapter {$cNum}: {$chapterDef['title']}",
                        'description' => $chapterDef['description'],
                        'sort_order' => $cNum,
                        'is_published' => true,
                    ]
                );

                foreach ($chapterDef['lessons'] as $lIndex => $lessonDef) {
                    $lNum = $lIndex + 1;
                    $type = $lessonDef['type'] ?? ($lNum === count($chapterDef['lessons']) ? 'pdf' : 'video');

                    if ($type === 'video') {
                        $url = self::SAMPLE_VIDEOS[$videoCursor % count(self::SAMPLE_VIDEOS)];
                        $videoCursor++;
                        $duration = $lessonDef['duration_sec'] ?? random_int(180, 720);
                    } else {
                        $url = self::SAMPLE_PDFS[$pdfCursor % count(self::SAMPLE_PDFS)];
                        $pdfCursor++;
                        $duration = 0;
                    }

                    $thumb = $type === 'video'
                        ? 'https://picsum.photos/seed/'.Str::slug("{$row['name']}-{$cNum}-{$lNum}").'/640/360'
                        : null;

                    Lesson::updateOrCreate(
                        [
                            'chapter_id' => $chapter->id,
                            'slug' => Str::slug("lesson-{$cNum}-{$lNum}-{$row['name']}"),
                        ],
                        [
                            'title' => "{$cNum}.{$lNum} {$lessonDef['title']}",
                            'type' => $type,
                            'thumbnail' => $thumb,
                            'content_url' => $url,
                            'content_body' => $this->noteFor($row['name'], $chapterDef['title'], $lessonDef['title']),
                            'duration_sec' => $duration,
                            'sort_order' => $lNum,
                            'is_free' => $lNum === 1,   // first lesson of every chapter is free
                            'is_published' => true,
                        ]
                    );
                }

                // Sample quiz per chapter
                $quiz = Quiz::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                        'title' => "Quiz - {$chapter->title}",
                    ],
                    [
                        'school_id' => $school->id,
                        'created_by' => $teacher?->id,
                        'description' => 'Quick check of your understanding.',
                        'duration_min' => 10,
                        'total_marks' => 10,
                        'pass_marks' => 4,
                        'is_published' => true,
                    ]
                );

                if ($quiz->questions()->count() === 0) {
                    foreach (range(1, 5) as $q) {
                        Question::create([
                            'quiz_id' => $quiz->id,
                            'body' => "Sample question {$q} for {$chapter->title}?",
                            'type' => 'mcq',
                            'marks' => 2,
                            'options' => [
                                ['key' => 'A', 'text' => 'Option A'],
                                ['key' => 'B', 'text' => 'Option B'],
                                ['key' => 'C', 'text' => 'Option C'],
                                ['key' => 'D', 'text' => 'Option D'],
                            ],
                            'correct_answer' => ['B'],
                            'sort_order' => $q,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Build a readable study note for a lesson so every topic has content.
     */
    protected function noteFor(string $subject, string $chapter, string $lesson): string
    {
        return implode("\n", [
            "OVERVIEW",
            "In this lesson on \"{$lesson}\" — part of {$chapter} in {$subject} — you'll build a clear, exam-ready understanding of the core idea and learn exactly how and where to apply it.",
            "",
            "KEY POINTS",
            "• {$lesson} is a foundational concept in this chapter — get the definitions right first.",
            "• Focus on the properties and the conditions under which each rule applies.",
            "• Work through the solved examples step by step before trying problems on your own.",
            "• Connect this topic back to what you already learned earlier in {$chapter}.",
            "",
            "HOW TO APPROACH PROBLEMS",
            "Identify what is given and what is being asked, choose the right rule or formula, then solve one step at a time. Re-check every step and make sure your final answer is reasonable.",
            "",
            "COMMON MISTAKES",
            "• Skipping steps and losing track of signs or units.",
            "• Memorising without understanding why a rule works.",
            "• Not revising the note before attempting the quiz.",
            "",
            "SUMMARY",
            "You now know the essentials of \"{$lesson}\". Revise these notes, practise a few problems, then take the chapter quiz to lock in your learning. Stuck anywhere? Use the AI Doubt Solver for instant help.",
        ]);
    }

    /**
     * Per-subject chapter and lesson plan. Lessons are video unless `type` is set.
     */
    protected function chaptersFor(string $subject): array
    {
        return match ($subject) {
            'Mathematics' => [
                [
                    'title' => 'Number Systems',
                    'description' => 'Rational and irrational numbers on the number line, real numbers and their operations.',
                    'lessons' => [
                        ['title' => 'Introduction to Rational Numbers', 'duration_sec' => 420],
                        ['title' => 'Irrational Numbers on the Number Line', 'duration_sec' => 510],
                        ['title' => 'Operations on Real Numbers', 'duration_sec' => 480],
                        ['title' => 'Number Systems — Practice Sheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Polynomials',
                    'description' => 'Degree, zeros, remainder theorem, and factor theorem with worked examples.',
                    'lessons' => [
                        ['title' => 'What is a Polynomial?', 'duration_sec' => 360],
                        ['title' => 'Zeros of Polynomials', 'duration_sec' => 540],
                        ['title' => 'Factor Theorem with Examples', 'duration_sec' => 600],
                        ['title' => 'Polynomials Worksheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Linear Equations',
                    'description' => 'Solving linear equations in one and two variables; graphing.',
                    'lessons' => [
                        ['title' => 'Linear Equations in One Variable', 'duration_sec' => 450],
                        ['title' => 'Linear Equations in Two Variables', 'duration_sec' => 510],
                        ['title' => 'Graphing Linear Equations', 'duration_sec' => 540],
                        ['title' => 'Linear Equations — Practice Sheet', 'type' => 'pdf'],
                    ],
                ],
            ],

            'Science' => [
                [
                    'title' => 'Matter Around Us',
                    'description' => 'States of matter, physical and chemical changes, mixtures and compounds.',
                    'lessons' => [
                        ['title' => 'States of Matter', 'duration_sec' => 480],
                        ['title' => 'Changes in States of Matter', 'duration_sec' => 420],
                        ['title' => 'Mixtures vs Compounds', 'duration_sec' => 540],
                        ['title' => 'Lab Notes — Matter', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Cell — The Unit of Life',
                    'description' => 'Discovery of the cell, plant vs animal cells, organelles and their functions.',
                    'lessons' => [
                        ['title' => 'Discovery of the Cell', 'duration_sec' => 360],
                        ['title' => 'Plant vs Animal Cells', 'duration_sec' => 510],
                        ['title' => 'Cell Organelles', 'duration_sec' => 600],
                        ['title' => 'Cell Diagram Sheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Motion',
                    'description' => 'Distance, displacement, speed, velocity, acceleration with worked numericals.',
                    'lessons' => [
                        ['title' => 'Distance and Displacement', 'duration_sec' => 420],
                        ['title' => 'Speed, Velocity, Acceleration', 'duration_sec' => 540],
                        ['title' => 'Graphs of Motion', 'duration_sec' => 510],
                        ['title' => 'Motion — Numerical Problems', 'type' => 'pdf'],
                    ],
                ],
            ],

            'English' => [
                [
                    'title' => 'The Lost Child',
                    'description' => 'Mulk Raj Anand\'s short story — characters, setting, and themes.',
                    'lessons' => [
                        ['title' => 'Reading the Story Aloud', 'duration_sec' => 540],
                        ['title' => 'Characters and Themes', 'duration_sec' => 420],
                        ['title' => "Author's Style and Symbolism", 'duration_sec' => 480],
                        ['title' => 'The Lost Child — Comprehension Sheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Beehive Poems',
                    'description' => 'Selected poems from the NCERT Beehive textbook with poetic devices.',
                    'lessons' => [
                        ['title' => 'The Road Not Taken — Robert Frost', 'duration_sec' => 360],
                        ['title' => 'Wind — Subramania Bharati', 'duration_sec' => 420],
                        ['title' => 'Rain on the Roof — Coates Kinney', 'duration_sec' => 390],
                        ['title' => 'Poetry Analysis Worksheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Reading Skills',
                    'description' => 'Skimming, scanning, inferring meaning, and note-making practice.',
                    'lessons' => [
                        ['title' => 'Skimming and Scanning', 'duration_sec' => 300],
                        ['title' => 'Inferring Meaning from Context', 'duration_sec' => 420],
                        ['title' => 'Effective Note Making', 'duration_sec' => 480],
                        ['title' => 'Practice Reading Passages', 'type' => 'pdf'],
                    ],
                ],
            ],

            'Social Studies' => [
                [
                    'title' => 'India — Size & Location',
                    'description' => 'India\'s position on the globe, neighbours, time zones, and physical features.',
                    'lessons' => [
                        ['title' => "India's Position on the Globe", 'duration_sec' => 420],
                        ['title' => 'Neighbours and Borders', 'duration_sec' => 480],
                        ['title' => 'Time Zones and Standard Meridian', 'duration_sec' => 360],
                        ['title' => 'India Map Activity Sheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'The French Revolution',
                    'description' => 'Causes, key events 1789-1794, outcomes, and global impact.',
                    'lessons' => [
                        ['title' => 'Causes of the French Revolution', 'duration_sec' => 540],
                        ['title' => 'Key Events 1789–1794', 'duration_sec' => 600],
                        ['title' => 'Outcomes and Global Impact', 'duration_sec' => 510],
                        ['title' => 'French Revolution Timeline', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Democracy in the Contemporary World',
                    'description' => 'Definition, features, and democracy around the world.',
                    'lessons' => [
                        ['title' => 'What is Democracy?', 'duration_sec' => 360],
                        ['title' => 'Features of Democracy', 'duration_sec' => 480],
                        ['title' => 'Democracies Around the World', 'duration_sec' => 540],
                        ['title' => 'Democracy Case Study Sheet', 'type' => 'pdf'],
                    ],
                ],
            ],

            'Computer Science' => [
                [
                    'title' => 'Introduction to Computers',
                    'description' => 'History, components, and types of software with examples.',
                    'lessons' => [
                        ['title' => 'A Brief History of Computing', 'duration_sec' => 480],
                        ['title' => 'Components of a Computer System', 'duration_sec' => 510],
                        ['title' => 'Types of Software', 'duration_sec' => 420],
                        ['title' => 'Computing Glossary Sheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Data Representation',
                    'description' => 'Binary, ASCII, Unicode, and conversion techniques.',
                    'lessons' => [
                        ['title' => 'The Binary Number System', 'duration_sec' => 540],
                        ['title' => 'ASCII and Unicode Explained', 'duration_sec' => 420],
                        ['title' => 'Decimal to Binary Conversion', 'duration_sec' => 480],
                        ['title' => 'Conversion Practice Sheet', 'type' => 'pdf'],
                    ],
                ],
                [
                    'title' => 'Algorithms & Flowcharts',
                    'description' => 'Designing algorithms, drawing flowcharts, sample problems.',
                    'lessons' => [
                        ['title' => 'What is an Algorithm?', 'duration_sec' => 360],
                        ['title' => 'Drawing Flowcharts', 'duration_sec' => 420],
                        ['title' => 'Sample Problem — Sum of N Numbers', 'duration_sec' => 480],
                        ['title' => 'Flowchart Exercise Sheet', 'type' => 'pdf'],
                    ],
                ],
            ],

            default => [],
        };
    }
}
