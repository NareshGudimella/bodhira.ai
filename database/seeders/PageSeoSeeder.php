<?php

namespace Database\Seeders;

use App\Models\Cms\Page;
use Illuminate\Database\Seeder;

class PageSeoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'home' => [
                'meta_title' => 'Bodhira.ai — Visual Learning & AI-Powered Education Platform for Schools',
                'meta_description' => 'Bodhira.ai is a complete digital learning ecosystem with visual lessons, an AI learning assistant, smart assessments, attendance and parent engagement — helping every child Learn, Visualize, Understand and Excel.',
                'meta_keywords' => 'Bodhira.ai, visual learning platform, AI learning assistant, school LMS, CBSE learning app, online education India, smart assessments, student performance analytics, school management software',
            ],
            'about' => [
                'meta_title' => 'About Bodhira.ai — Our Vision & Mission for Modern Education',
                'meta_description' => 'Discover how Bodhira.ai empowers schools, teachers, students and parents with a unified platform built for understanding, not memorisation. Every child can see, experience and excel.',
                'meta_keywords' => 'about Bodhira.ai, education vision, edtech mission, visual learning, unified school platform, modern education India',
            ],
            'features' => [
                'meta_title' => 'Features — Visual Learning, AI Assistant & School Management | Bodhira.ai',
                'meta_description' => 'Explore Bodhira.ai features: visual learning experiences, AI learning assistant, smart assessments, attendance management, assignments, parent engagement portal, teacher tools, analytics and mobile learning.',
                'meta_keywords' => 'Bodhira.ai features, AI learning assistant, visual learning, smart assessments, attendance management, school management software, student performance analytics, parent portal',
            ],
            'contact' => [
                'meta_title' => 'Contact Bodhira.ai — Book a Free Demo for Your School',
                'meta_description' => 'Get in touch with the Bodhira.ai team. Book a free demo and see how our visual, AI-powered learning platform transforms teaching and learning in your school.',
                'meta_keywords' => 'contact Bodhira.ai, book a demo, school demo, edtech contact, Bodhira support, learning platform demo',
            ],
            'pricing' => [
                'name' => 'Pricing',
                'meta_title' => 'Pricing & Plans — Bodhira.ai Learning Platform for Schools',
                'meta_description' => 'Flexible plans for schools of every size. Bring visual learning, an AI learning assistant and complete school management to your classrooms with Bodhira.ai.',
                'meta_keywords' => 'Bodhira.ai pricing, school LMS pricing, edtech plans, learning platform cost, school software pricing India',
            ],
            'blog' => [
                'meta_title' => 'Blog — Insights on Visual Learning, AI & EdTech | Bodhira.ai',
                'meta_description' => 'Ideas, tips and insights on teaching, visual learning, AI in education and modern classroom technology from the Bodhira.ai team.',
                'meta_keywords' => 'Bodhira.ai blog, edtech blog, visual learning, AI in education, teaching tips, classroom technology',
            ],
        ];

        foreach ($data as $slug => $attrs) {
            $page = Page::firstOrNew(['slug' => $slug]);
            if (! $page->exists) {
                $page->name = $attrs['name'] ?? ucfirst($slug);
                $page->template = 'default';
                $page->status = 'published';
                $page->is_system = true;
            }
            $page->fill($attrs);
            $page->save();
            $this->command?->info("SEO updated: {$slug}");
        }
    }
}
