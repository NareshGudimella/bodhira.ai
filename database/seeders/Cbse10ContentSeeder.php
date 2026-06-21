<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\Syllabus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Grade 10 CBSE catalogue for the demo: a full subject set attached to the
 * "CBSE Grade 10" syllabus so the grade-10 test student sees them, plus a real
 * first chapter of Social Science (History Ch.1) with 5 topics + content.
 * Videos are left empty on purpose — the super admin uploads them per topic
 * via Content Library → subject → chapter → lesson → Edit.
 */
class Cbse10ContentSeeder extends Seeder
{
    public function run(): void
    {
        $syllabus = Syllabus::where('board', 'CBSE')->where('grade', '10')->first()
            ?? Syllabus::firstOrCreate(
                ['board' => 'CBSE', 'grade' => '10'],
                ['title' => 'CBSE Grade 10', 'name' => 'CBSE Grade 10', 'slug' => 'cbse-grade-10', 'is_active' => true],
            );

        // Full grade-10 subject set (platform content: school_id null, syllabus-scoped).
        $subjects = [
            ['name' => 'Social Science', 'slug' => 'social-studies', 'icon' => '🌍', 'color' => '#C2410C', 'desc' => 'History, Geography, Civics & Economics (CBSE Class 10).'],
            ['name' => 'Mathematics',    'slug' => 'mathematics',    'icon' => '➗', 'color' => '#4F46E5', 'desc' => 'CBSE Class 10 Mathematics.'],
            ['name' => 'Science',         'slug' => 'science',         'icon' => '🔬', 'color' => '#059669', 'desc' => 'Physics, Chemistry & Biology (CBSE Class 10).'],
            ['name' => 'English',         'slug' => 'english',         'icon' => '📘', 'color' => '#0EA5E9', 'desc' => 'First Flight & Footprints Without Feet.'],
            ['name' => 'Hindi',           'slug' => 'hindi',           'icon' => '📕', 'color' => '#DC2626', 'desc' => 'क्षितिज एवं कृतिका (CBSE Class 10).'],
            ['name' => 'Computer Applications', 'slug' => 'computer-applications', 'icon' => '💻', 'color' => '#7C3AED', 'desc' => 'CBSE Class 10 Computer Applications.'],
        ];

        $socialId = null;
        foreach ($subjects as $i => $s) {
            $subject = Subject::updateOrCreate(
                ['school_id' => null, 'slug' => $s['slug'], 'grade' => '10'],
                [
                    'syllabus_id' => $syllabus->id,
                    'name' => $s['name'],
                    'icon' => $s['icon'],
                    'color' => $s['color'],
                    'description' => $s['desc'],
                    'sort_order' => $i,
                    'is_active' => true,
                ],
            );
            if ($s['slug'] === 'social-studies') {
                $socialId = $subject->id;
            }
        }

        if ($socialId) {
            $this->socialScienceChapterOne(Subject::find($socialId));
        }
    }

    protected function socialScienceChapterOne(Subject $subject): void
    {
        $chapter = Chapter::updateOrCreate(
            ['subject_id' => $subject->id, 'slug' => 'rise-of-nationalism-in-europe'],
            [
                'title' => 'History · Chapter 1: The Rise of Nationalism in Europe',
                'description' => 'How the idea of the nation-state emerged in 19th-century Europe — from the French Revolution to the unification of Germany and Italy.',
                'sort_order' => 1,
                'is_published' => true,
            ],
        );

        $topics = [
            [
                'title' => 'The French Revolution and the Idea of the Nation',
                'body' => "The first clear expression of nationalism came with the French Revolution in 1789. Political and constitutional changes transferred sovereignty from the monarchy to a body of French citizens. The revolution proclaimed that it was the people who would henceforth constitute the nation and shape its destiny.\n\nMeasures to create a sense of collective identity: the ideas of la patrie (the fatherland) and le citoyen (the citizen); a new French flag (the tricolour) replaced the royal standard; the Estates General was renamed the National Assembly; new hymns were composed and martyrs commemorated. A centralised system of administrative law, a common language, and uniform weights and measures (the metric system) were introduced. French armies later carried the idea of nationalism abroad.",
            ],
            [
                'title' => 'The Making of Nationalism in Europe',
                'body' => "In the mid-18th century Europe had no 'nation-states'. Germany, Italy and Switzerland were divided into kingdoms, duchies and cantons with diverse peoples. The Habsburg Empire that ruled Austria-Hungary was a patchwork of regions and peoples speaking many languages.\n\nA new middle class arose with industrialisation. Educated, liberal middle classes championed the ideas of 'liberalism' — government by consent, the rule of law, and the inviolability of private property. Economically, liberalism stressed freedom of markets; the Zollverein (a customs union, 1834) abolished tariff barriers among German states and created a unified economic territory, fostering national unity.",
            ],
            [
                'title' => 'The Age of Revolutions: 1830–1848',
                'body' => "As conservative regimes tried to consolidate their power after 1815, liberals and nationalists pressed for change. The first upheaval was in France in July 1830. The Bourbon kings were overthrown and a constitutional monarchy set up with Louis Philippe at its head.\n\nThe Greek War of Independence (1821–1832) mobilised nationalist feeling among the educated elite across Europe; poets and artists lauded Greece as the cradle of European civilisation. In 1848, food shortages and economic hardship triggered revolts. Educated middle classes demanded national unification and constitutions, and in many regions women too participated in the political movements.",
            ],
            [
                'title' => 'The Making of Germany and Italy',
                'body' => "Germany: After 1848, nationalist sentiment was harnessed by Prussia. Its chief minister, Otto von Bismarck, led the unification with the help of the Prussian army and bureaucracy. Three wars over seven years — with Austria, Denmark and France — ended in Prussian victory and completed unification. In January 1871, the Prussian king, William I, was proclaimed German Emperor at Versailles.\n\nItaly: Italy was divided into seven states. Giuseppe Mazzini sought a unitary republic. Chief Minister Cavour of Sardinia-Piedmont led the movement, allied with France to defeat Austria (1859). Giuseppe Garibaldi and his armed volunteers ('Red Shirts') marched into southern Italy. In 1861 Victor Emmanuel II was proclaimed king of a united Italy.",
            ],
            [
                'title' => 'Visualising the Nation & Nationalism and Imperialism',
                'body' => "Artists personified the nation as a female figure — an allegory. In France she was christened Marianne, a symbol of the Republic; in Germany, Germania, wearing a crown of oak leaves (oak standing for heroism).\n\nBy the last quarter of the 19th century, nationalism no longer retained its idealist, liberal-democratic sentiment and became a narrow creed with limited ends. The most serious tensions were in the Balkans. As Slavic nationalities struggled to define their identity and independence, the region became an area of intense conflict — and the scene of big-power rivalry that helped lead to the First World War.",
            ],
        ];

        foreach ($topics as $i => $t) {
            Lesson::updateOrCreate(
                ['chapter_id' => $chapter->id, 'slug' => Str::slug($t['title'])],
                [
                    'title' => $t['title'],
                    'type' => 'text',          // Super admin can switch to "video" and upload per topic.
                    'content_body' => $t['body'],
                    'duration_sec' => 0,
                    'sort_order' => $i + 1,
                    'is_free' => true,         // First chapter free so the test student can open it.
                    'is_published' => true,
                ],
            );
        }
    }
}
