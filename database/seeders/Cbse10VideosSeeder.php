<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Gives every Grade-10 CBSE subject one real first chapter with 5 video topics,
 * each pointing at a playable demo video. The video is fully editable from the
 * Super Admin (Content Library → subject → chapter → lesson → Edit) so real
 * lessons can be uploaded later. Lessons are free + published so the demo
 * student can play them immediately.
 */
class Cbse10VideosSeeder extends Seeder
{
    /** Shared demo video (streamed via /media with range support). */
    protected const DEMO = '/media/lessons/demo/lesson-demo.mp4';

    public function run(): void
    {
        $map = [
            'mathematics' => ['Chapter 1: Real Numbers', 'real-numbers', [
                'Introduction to Real Numbers',
                'The Fundamental Theorem of Arithmetic',
                'Revisiting Irrational Numbers',
                'Rational Numbers and Their Decimal Expansions',
                'HCF and LCM — Solved Problems',
            ]],
            'science' => ['Chapter 1: Chemical Reactions and Equations', 'chemical-reactions-and-equations', [
                'Chemical Equations',
                'Balancing Chemical Equations',
                'Types of Chemical Reactions',
                'Oxidation and Reduction',
                'Effects of Oxidation — Corrosion & Rancidity',
            ]],
            'social-studies' => ['History · Chapter 1: The Rise of Nationalism in Europe', 'rise-of-nationalism-in-europe', [
                'The French Revolution and the Idea of the Nation',
                'The Making of Nationalism in Europe',
                'The Age of Revolutions: 1830–1848',
                'The Making of Germany and Italy',
                'Visualising the Nation & Nationalism and Imperialism',
            ]],
            'english' => ['First Flight · Chapter 1: A Letter to God', 'a-letter-to-god', [
                'Introduction & About the Author',
                'Summary of "A Letter to God"',
                'Theme: Faith and Human Nature',
                'Character Sketch: Lencho',
                'Key Questions & Word Meanings',
            ]],
            'hindi' => ['क्षितिज · पाठ 1: सूरदास के पद', 'surdas-ke-pad', [
                'कवि परिचय — सूरदास',
                'पद 1 — सप्रसंग व्याख्या',
                'पद 2 — सप्रसंग व्याख्या',
                'काव्य सौंदर्य',
                'अभ्यास एवं प्रश्नोत्तर',
            ]],
            'computer-applications' => ['Chapter 1: Networking & the Internet', 'networking-and-internet', [
                'Introduction to Computer Networks',
                'Types of Networks (LAN, MAN, WAN)',
                'Network Topologies',
                'The Internet and the World Wide Web',
                'Basics of Network Security',
            ]],
        ];

        foreach ($map as $slug => [$chapterTitle, $chapterSlug, $topics]) {
            $subject = Subject::where('slug', $slug)->where('grade', '10')->first();
            if (! $subject) {
                continue;
            }

            $chapter = Chapter::updateOrCreate(
                ['subject_id' => $subject->id, 'slug' => $chapterSlug],
                ['title' => $chapterTitle, 'sort_order' => 1, 'is_published' => true],
            );

            foreach ($topics as $i => $topicTitle) {
                Lesson::updateOrCreate(
                    ['chapter_id' => $chapter->id, 'slug' => Str::slug($topicTitle) ?: 'topic-'.($i + 1)],
                    [
                        'title' => $topicTitle,
                        'type' => 'video',
                        'content_url' => self::DEMO,
                        'duration_sec' => 300,
                        'sort_order' => $i + 1,
                        'is_free' => true,
                        'is_published' => true,
                    ],
                );
            }
        }
    }
}
