<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            // Individuals (B2C)
            [
                'key' => 'individual_basic',
                'audience' => 'individual',
                'name' => 'Individual Basic',
                'tagline' => 'Full syllabus access',
                'description' => 'Everything a student needs to follow the syllabus end-to-end.',
                'features' => [
                    'All chapters & lessons for your board + grade',
                    'Quizzes with progress tracking',
                    'Lesson notes & PDF worksheets',
                    'Email support',
                ],
                'monthly_price' => 299,
                'yearly_price' => 2499,
                'trial_days' => 7,
                'is_featured' => false,
                'sort_order' => 10,
            ],
            [
                'key' => 'individual_premium',
                'audience' => 'individual',
                'name' => 'Individual Premium',
                'tagline' => 'Everything, plus the AI tutor',
                'description' => 'For students who want unlimited AI help and downloads.',
                'features' => [
                    'Everything in Basic',
                    'AI doubt solver (unlimited)',
                    'Downloadable PDFs',
                    'Priority support',
                ],
                'monthly_price' => 599,
                'yearly_price' => 4999,
                'trial_days' => 7,
                'is_featured' => true,
                'sort_order' => 20,
            ],
            // Schools (B2B)
            [
                'key' => 'school_starter',
                'audience' => 'school',
                'name' => 'School Starter',
                'tagline' => 'Up to 5 classes',
                'description' => 'For small schools running a pilot.',
                'features' => ['5 classes', 'Email support', 'Quizzes & assignments'],
                'monthly_price' => 9999,
                'yearly_price' => 99999,
                'trial_days' => 0,
                'sort_order' => 30,
            ],
            [
                'key' => 'school_pro',
                'audience' => 'school',
                'name' => 'School Pro',
                'tagline' => 'Unlimited classes',
                'description' => 'For mid-sized schools.',
                'features' => ['Unlimited classes', 'AI doubt solver', 'Priority support', 'Advanced analytics'],
                'monthly_price' => 24999,
                'yearly_price' => 249999,
                'trial_days' => 0,
                'is_featured' => true,
                'sort_order' => 40,
            ],
            [
                'key' => 'school_enterprise',
                'audience' => 'school',
                'name' => 'School Enterprise',
                'tagline' => 'Multi-campus',
                'description' => 'For enterprise/multi-campus deployments.',
                'features' => ['Multi-campus', 'Dedicated support', 'Custom integrations', 'SLA'],
                'monthly_price' => 99999,
                'yearly_price' => 999999,
                'trial_days' => 0,
                'sort_order' => 50,
            ],
        ];

        foreach ($plans as $p) {
            Plan::updateOrCreate(['key' => $p['key']], array_merge($p, ['is_active' => true]));
        }
    }
}
