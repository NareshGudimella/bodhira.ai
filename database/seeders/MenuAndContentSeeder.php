<?php

namespace Database\Seeders;

use App\Models\Cms\BlogCategory;
use App\Models\Cms\BlogPost;
use App\Models\Cms\Faq;
use App\Models\Cms\MenuItem;
use App\Models\Cms\NavigationMenu;
use App\Models\Cms\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class MenuAndContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedHeaderMenu();
        $this->seedSuccessStories();
        $this->seedFaqs();
        $this->seedPageSeo();
    }

    private function seedHeaderMenu(): void
    {
        $menu = NavigationMenu::updateOrCreate(['key' => 'header'], ['name' => 'Header Menu']);

        $items = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'About Us', 'url' => '/about'],
            ['label' => 'Courses', 'url' => '/courses'],
            ['label' => 'LMS Platform', 'url' => '/features'],
            ['label' => 'Success Stories', 'url' => '/success-stories'],
            ['label' => 'Blogs & Articles', 'url' => '/blog'],
            ['label' => 'Pricing', 'url' => '/pricing'],
            ['label' => 'FAQ', 'url' => '/faq'],
            ['label' => 'Contact Us', 'url' => '/contact'],
        ];

        // Reset header items so the menu matches exactly.
        MenuItem::where('navigation_menu_id', $menu->id)->delete();
        foreach ($items as $i => $item) {
            MenuItem::create([
                'navigation_menu_id' => $menu->id,
                'label' => $item['label'],
                'url' => $item['url'],
                'target' => '_self',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
        $this->command?->info('Header menu seeded ('.count($items).' items).');
    }

    private function seedSuccessStories(): void
    {
        $cat = BlogCategory::updateOrCreate(
            ['slug' => 'success-stories'],
            ['name' => 'Success Stories', 'description' => 'Real results from schools using Bodhira.ai.', 'sort_order' => 1, 'is_active' => true],
        );

        $stories = [
            [
                'title' => 'How a CBSE School Cut Doubt-Clearing Time in Half',
                'excerpt' => 'A 1,200-student school used visual lessons and the AI assistant to help students resolve doubts instantly — freeing teachers for deeper teaching.',
            ],
            [
                'title' => 'Parents Finally See Their Child\'s Progress in Real Time',
                'excerpt' => 'With the parent dashboard, families track lessons watched, quiz scores and weak areas — and attendance — without calling the school.',
            ],
            [
                'title' => 'From Chalkboard to Visual Learning in One Term',
                'excerpt' => 'A government-aided school adopted Bodhira.ai and saw measurable gains in engagement and test scores within a single academic term.',
            ],
        ];

        foreach ($stories as $i => $s) {
            BlogPost::updateOrCreate(
                ['slug' => Str::slug($s['title'])],
                [
                    'blog_category_id' => $cat->id,
                    'title' => $s['title'],
                    'excerpt' => $s['excerpt'],
                    'body' => '<p>'.$s['excerpt'].'</p><p>This is a sample success story. Replace it from the CMS → Blog manager with your real case study, photos and outcomes.</p>',
                    'status' => 'published',
                    'published_at' => Carbon::parse('2026-06-01')->subDays($i * 5),
                    'reading_minutes' => 3,
                ],
            );
        }
        $this->command?->info('Success Stories category + '.count($stories).' posts seeded.');
    }

    private function seedFaqs(): void
    {
        $faqs = [
            ['General', 'What is Bodhira.ai?', "Bodhira.ai is a complete digital learning platform for schools — combining visual video lessons, an AI learning assistant, smart assessments, attendance, assignments and parent engagement in one place."],
            ['General', 'Which classes and boards do you support?', "Bodhira.ai covers Class 1 to Class 12 across major subjects, aligned to CBSE and state curricula."],
            ['General', 'Does Bodhira.ai work on a mobile phone?', "Yes. Bodhira.ai is mobile-first. Students can watch lessons, take quizzes and ask the AI on a phone, tablet or laptop — videos resume where they paused, even on another device."],
            ['For Students', 'How does the “Ask AI” feature work?', "While watching a lesson, a student can click “Ask AI”, type a question and get a clear explanation in simple words. The AI uses that lesson's content, so the answer always matches what the student is studying."],
            ['For Students', 'What happens after each lesson?', "Each topic ends with an auto-graded quiz. Scores appear instantly and weak areas are flagged so students know exactly what to revise."],
            ['For Parents', 'Do parents get their own login?', "Yes. Each parent gets a separate login linked to their child and can see lessons watched, quiz scores, weak subjects, attendance and teacher notes in real time."],
            ['For Schools', 'How do schools get started?', "Book a demo and our team sets up your classes, sections and a school-admin login, then helps you add students and map teachers to subjects — usually within a week."],
            ['For Schools', 'Is our data secure?', "Yes. Data is encrypted in transit and at rest, access is role-based, and we comply with India's Digital Personal Data Protection Act, 2023."],
        ];

        foreach ($faqs as $i => [$category, $q, $a]) {
            Faq::updateOrCreate(
                ['question' => $q],
                ['category' => $category, 'answer' => $a, 'sort_order' => $i, 'is_active' => true],
            );
        }
        $this->command?->info(count($faqs).' FAQs seeded.');
    }

    private function seedPageSeo(): void
    {
        $pages = [
            'courses' => [
                'name' => 'Courses',
                'meta_title' => 'Courses — Every Subject, Every Class | Bodhira.ai',
                'meta_description' => 'Explore Bodhira.ai courses: visual video lessons, notes, quizzes and an AI assistant across Maths, Science, English, Social Studies and more — Class 1 to 12.',
                'meta_keywords' => 'Bodhira.ai courses, online courses for schools, CBSE video lessons, class 10 courses, visual learning subjects',
            ],
            'faq' => [
                'name' => 'FAQ',
                'meta_title' => 'FAQ — Frequently Asked Questions | Bodhira.ai',
                'meta_description' => 'Answers to common questions about Bodhira.ai — features, AI learning assistant, parent access, school onboarding, pricing and data security.',
                'meta_keywords' => 'Bodhira.ai FAQ, frequently asked questions, school LMS questions, AI learning assistant FAQ',
            ],
            'success-stories' => [
                'name' => 'Success Stories',
                'meta_title' => 'Success Stories — Schools Growing with Bodhira.ai',
                'meta_description' => 'Real stories from schools, teachers and parents who transformed learning with Bodhira.ai — visual lessons, AI support and measurable results.',
                'meta_keywords' => 'Bodhira.ai success stories, school case studies, edtech results, visual learning outcomes',
            ],
        ];

        foreach ($pages as $slug => $attrs) {
            $page = Page::firstOrNew(['slug' => $slug]);
            if (! $page->exists) {
                $page->name = $attrs['name'];
                $page->template = 'default';
                $page->status = 'published';
                $page->is_system = true;
            }
            $page->fill($attrs);
            $page->save();
        }
        $this->command?->info('Page SEO seeded for courses, faq, success-stories.');
    }
}
