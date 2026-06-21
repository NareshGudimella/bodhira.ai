<?php

namespace Database\Seeders;

use App\Models\Cms\BlogCategory;
use App\Models\Cms\BlogPost;
use App\Models\Cms\Faq;
use App\Models\Cms\Feature;
use App\Models\Cms\MenuItem;
use App\Models\Cms\NavigationMenu;
use App\Models\Cms\Page;
use App\Models\Cms\Service;
use App\Models\Cms\SocialLink;
use App\Models\Cms\TeamMember;
use App\Models\Cms\Testimonial;
use App\Models\User;
use App\Services\Cms\SettingsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the marketing CMS with the content currently hard-coded in the public
 * Blade pages, so the dynamic site renders identically on day one and every
 * field becomes editable from the admin panel.
 */
class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->navigation();
        $this->social();
        $this->blocks();
        $this->pages();
        $this->blog();
    }

    protected function settings(): void
    {
        $settings = app(SettingsService::class);

        $settings->setMany([
            'general.site_name'      => 'Bodhira.ai',
            'general.tagline'        => 'Modern Digital Learning for Schools',
            'general.logo_light'     => '/assets/img/logo.png',
            'general.logo_dark'      => '/assets/img/logo-white.png',
            'general.favicon'        => '/assets/img/favicon.png',
            'general.default_og'     => '/assets/img/og-default.png',

            'brand.primary_color'    => '#C49560',
            'brand.secondary_color'  => '#2A0E13',
            'brand.accent_color'     => '#EF4444',
            'brand.font_display'     => 'Poppins',
            'brand.font_body'        => 'Inter',

            'contact.email'          => 'hello@bodhira.com',
            'contact.phone'          => '+91 90000 00000',
            'contact.whatsapp'       => '+91 90000 00000',
            'contact.address'        => 'Hyderabad, Telangana, India',
            'contact.map_embed'      => '',

            'seo.title_suffix'       => ' — Bodhira.ai',
            'seo.meta_description'   => 'One smart platform for every subject, every class, every student.',
            'seo.robots'             => 'index, follow',
            'seo.ga_id'              => '',
            'seo.gtm_id'             => '',
            'seo.fb_pixel'           => '',
            'seo.sitemap_enabled'    => true,

            'footer.about'           => 'Bodhira.ai is a modern learning platform built around the way your school already teaches.',
            'footer.copyright'       => '© '.date('Y').' Bodhira.ai. All rights reserved.',

            'theme.mode'             => 'light',
            'theme.radius'           => '16',
        ]);
    }

    protected function navigation(): void
    {
        $header = NavigationMenu::updateOrCreate(['key' => 'header'], ['name' => 'Header Menu']);
        $footer = NavigationMenu::updateOrCreate(['key' => 'footer_primary'], ['name' => 'Footer — Company']);

        $headerItems = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'About', 'url' => '/about'],
            ['label' => 'Features', 'url' => '/features'],
            ['label' => 'Pricing', 'url' => '/pricing'],
            ['label' => 'Blog', 'url' => '/blog'],
            ['label' => 'Contact', 'url' => '/contact'],
        ];
        foreach ($headerItems as $i => $item) {
            MenuItem::updateOrCreate(
                ['navigation_menu_id' => $header->id, 'label' => $item['label']],
                ['url' => $item['url'], 'sort_order' => $i, 'is_active' => true],
            );
        }

        $footerItems = [
            ['label' => 'About Us', 'url' => '/about'],
            ['label' => 'Features', 'url' => '/features'],
            ['label' => 'Pricing', 'url' => '/pricing'],
            ['label' => 'Privacy Policy', 'url' => '/privacy'],
            ['label' => 'Terms', 'url' => '/terms'],
        ];
        foreach ($footerItems as $i => $item) {
            MenuItem::updateOrCreate(
                ['navigation_menu_id' => $footer->id, 'label' => $item['label']],
                ['url' => $item['url'], 'sort_order' => $i, 'is_active' => true],
            );
        }
    }

    protected function social(): void
    {
        $links = [
            ['platform' => 'facebook',  'url' => 'https://facebook.com/bodhira',  'icon' => 'fab fa-facebook-f'],
            ['platform' => 'x',         'url' => 'https://x.com/bodhira',         'icon' => 'fab fa-x-twitter'],
            ['platform' => 'instagram', 'url' => 'https://instagram.com/bodhira', 'icon' => 'fab fa-instagram'],
            ['platform' => 'linkedin',  'url' => 'https://linkedin.com/company/bodhira', 'icon' => 'fab fa-linkedin-in'],
            ['platform' => 'youtube',   'url' => 'https://youtube.com/@bodhira',  'icon' => 'fab fa-youtube'],
        ];
        foreach ($links as $i => $l) {
            SocialLink::updateOrCreate(
                ['platform' => $l['platform']],
                ['url' => $l['url'], 'icon' => $l['icon'], 'sort_order' => $i, 'is_active' => true],
            );
        }
    }

    protected function blocks(): void
    {
        $services = [
            ['icon' => 'fa-book-open', 'title' => 'Full Syllabus Library', 'excerpt' => 'CBSE, ICSE & State boards — chapters, lessons and notes for every class.'],
            ['icon' => 'fa-video',     'title' => 'Live & Recorded Classes', 'excerpt' => 'Teachers run live sessions; students rewatch anytime.'],
            ['icon' => 'fa-robot',     'title' => 'AI Doubt Solver', 'excerpt' => 'Instant, syllabus-aware answers to student questions, 24/7.'],
            ['icon' => 'fa-chart-line','title' => 'Progress Analytics', 'excerpt' => 'See every student. Help every student. Real-time insight for teachers & parents.'],
        ];
        foreach ($services as $i => $s) {
            Service::updateOrCreate(
                ['slug' => Str::slug($s['title'])],
                ['icon' => $s['icon'], 'title' => $s['title'], 'excerpt' => $s['excerpt'], 'sort_order' => $i, 'is_active' => true, 'is_featured' => $i < 3],
            );
        }

        $features = [
            ['icon' => 'fa-layer-group', 'title' => 'Built around your syllabus', 'description' => 'Everything maps to the board and grade you already teach.'],
            ['icon' => 'fa-users',       'title' => 'One platform for everyone', 'description' => 'Students, teachers and parents in a single connected workspace.'],
            ['icon' => 'fa-shield-halved','title' => 'Safe & private',           'description' => 'DPDP-compliant, role-based access and audited admin actions.'],
            ['icon' => 'fa-mobile-screen','title' => 'Works on any device',       'description' => 'Mobile-first web plus native apps — learning anywhere.'],
        ];
        foreach ($features as $i => $f) {
            Feature::updateOrCreate(
                ['title' => $f['title']],
                ['icon' => $f['icon'], 'description' => $f['description'], 'sort_order' => $i, 'is_active' => true],
            );
        }

        $faqs = [
            ['q' => 'Which boards do you support?', 'a' => 'CBSE, ICSE and major State boards, with more added regularly.'],
            ['q' => 'Can parents track progress?', 'a' => 'Yes — parents get a dedicated dashboard with attendance, marks and activity.'],
            ['q' => 'Is there a free trial?', 'a' => 'Most plans include a trial. See the Pricing page for current offers.'],
            ['q' => 'Do teachers need training?', 'a' => 'No — the platform mirrors how schools already teach, so onboarding is quick.'],
        ];
        foreach ($faqs as $i => $f) {
            Faq::updateOrCreate(
                ['question' => $f['q']],
                ['answer' => $f['a'], 'category' => 'General', 'sort_order' => $i, 'is_active' => true],
            );
        }

        $testimonials = [
            ['name' => 'Anjali Rao',   'role' => 'Principal', 'company' => 'Sunrise Public School', 'quote' => 'Bodhira.ai fit into how we already teach — adoption was effortless and parents love the visibility.', 'rating' => 5],
            ['name' => 'Vikram Mehta', 'role' => 'Parent',    'company' => '', 'quote' => 'I finally see how my daughter is doing every week, not just at exam time.', 'rating' => 5],
            ['name' => 'Sara Iqbal',   'role' => 'Teacher',   'company' => 'Greenwood High', 'quote' => 'Live classes, quizzes and the AI doubt-solver in one place saves me hours every week.', 'rating' => 5],
        ];
        foreach ($testimonials as $i => $t) {
            Testimonial::updateOrCreate(
                ['name' => $t['name']],
                ['role' => $t['role'], 'company' => $t['company'], 'quote' => $t['quote'], 'rating' => $t['rating'], 'sort_order' => $i, 'is_featured' => true, 'is_active' => true],
            );
        }

        $team = [
            ['name' => 'Founder Name', 'role' => 'Founder & CEO'],
            ['name' => 'CTO Name',     'role' => 'Chief Technology Officer'],
            ['name' => 'Head of Curriculum', 'role' => 'Academics'],
        ];
        foreach ($team as $i => $m) {
            TeamMember::updateOrCreate(
                ['name' => $m['name']],
                ['role' => $m['role'], 'sort_order' => $i, 'is_active' => true],
            );
        }
    }

    protected function pages(): void
    {
        // HOME — composed of ordered section blocks mirroring the current home.blade.php.
        $home = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'name' => 'Home', 'template' => 'home', 'status' => 'published', 'is_system' => true,
                'meta_title' => 'Bodhira.ai — Modern Digital Learning for Schools',
                'meta_description' => 'One smart platform for every subject, every class, every student.',
                'sort_order' => 0,
            ],
        );
        $home->sections()->delete();
        $homeSections = [
            ['type' => 'hero', 'eyebrow' => 'Bodhira.ai', 'heading' => 'One Smart Platform for Every Subject, Every Class, Every Student',
             'subheading' => 'Live classes, full syllabus, AI doubt-solving and progress tracking — built around the way your school already teaches.',
             'data' => ['primary_cta' => ['label' => 'Get Started', 'url' => '/register/student'], 'secondary_cta' => ['label' => 'Watch demo', 'url' => '#demo']]],
            ['type' => 'stats', 'heading' => 'Trusted by schools', 'data' => ['items' => [
                ['value' => '7+', 'label' => 'Schools'],
                ['value' => '50k+', 'label' => 'Lessons delivered'],
                ['value' => '12', 'label' => 'Modules'],
                ['value' => '99.9%', 'label' => 'Uptime'],
            ]]],
            ['type' => 'about', 'eyebrow' => 'How it works', 'heading' => 'How Bodhira.ai Works for Your School, Students & Parents',
             'body' => 'A single connected workspace where teachers teach, students learn, and parents stay informed.'],
            ['type' => 'services', 'eyebrow' => 'What you get', 'heading' => 'Every Major Subject. Every Class. One Platform.'],
            ['type' => 'features', 'eyebrow' => 'Why Bodhira.ai', 'heading' => 'Built Around the Way Your School Already Teaches'],
            ['type' => 'testimonials', 'eyebrow' => 'Loved by educators', 'heading' => 'See Every Student. Help Every Student.'],
            ['type' => 'faq', 'eyebrow' => 'Questions', 'heading' => 'Frequently Asked Questions'],
            ['type' => 'cta', 'heading' => 'Ready to bring your school online?',
             'subheading' => 'Start in minutes — no credit card required.',
             'data' => ['primary_cta' => ['label' => 'Get Started', 'url' => '/register/student']]],
        ];
        foreach ($homeSections as $i => $s) {
            $home->sections()->create(array_merge($s, ['sort_order' => $i, 'is_active' => true]));
        }

        // Simple system pages — hero + rich text, editable later.
        $simple = [
            'about'    => ['name' => 'About', 'heading' => 'About Bodhira.ai', 'sub' => 'Modern learning, built for Indian classrooms.'],
            'features' => ['name' => 'Features', 'heading' => 'Everything your school needs', 'sub' => 'A complete toolkit for teaching, learning and reporting.'],
            'contact'  => ['name' => 'Contact', 'heading' => 'Talk to us', 'sub' => 'We usually reply within one business day.'],
            'blog'     => ['name' => 'Blog', 'heading' => 'Bodhira.ai Blog', 'sub' => 'Ideas on teaching, learning and EdTech.'],
        ];
        foreach ($simple as $slug => $cfg) {
            $page = Page::updateOrCreate(
                ['slug' => $slug],
                ['name' => $cfg['name'], 'template' => 'default', 'status' => 'published', 'is_system' => true,
                 'meta_title' => $cfg['name'].' — Bodhira.ai', 'meta_description' => $cfg['sub']],
            );
            $page->sections()->delete();
            $page->sections()->create([
                'type' => 'hero', 'heading' => $cfg['heading'], 'subheading' => $cfg['sub'],
                'sort_order' => 0, 'is_active' => true,
            ]);
            if ($slug === 'contact') {
                $page->sections()->create(['type' => 'contact_form', 'heading' => 'Send us a message', 'sort_order' => 1, 'is_active' => true]);
            }
        }
    }

    protected function blog(): void
    {
        $cat = BlogCategory::updateOrCreate(
            ['slug' => 'announcements'],
            ['name' => 'Announcements', 'description' => 'Product news and updates', 'is_active' => true],
        );

        $author = User::query()->where('email', 'super@bodhira.test')->first()
            ?? User::query()->first();

        $posts = [
            ['title' => 'Welcome to the new Bodhira.ai', 'excerpt' => 'A faster, fully dynamic platform for schools.'],
            ['title' => 'Live classes, reimagined', 'excerpt' => 'How our new live class engine helps teachers.'],
            ['title' => 'Helping parents stay involved', 'excerpt' => 'The parent dashboard explained.'],
        ];
        foreach ($posts as $i => $p) {
            BlogPost::updateOrCreate(
                ['slug' => Str::slug($p['title'])],
                [
                    'blog_category_id' => $cat->id,
                    'author_id' => $author?->id,
                    'title' => $p['title'],
                    'excerpt' => $p['excerpt'],
                    'body' => '<p>'.$p['excerpt'].'</p><p>Full article content is managed from the CMS.</p>',
                    'status' => 'published',
                    'published_at' => now()->subDays($i),
                    'is_featured' => $i === 0,
                    'reading_minutes' => 3,
                ],
            );
        }
    }
}
