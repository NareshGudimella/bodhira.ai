<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Subscription;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;

class IndividualStudentSeeder extends Seeder
{
    /**
     * A self-enrolled (B2C) student — no school, owns an individual subscription.
     * Demo: Naresh Gudimella · CBSE · Grade 10.
     */
    public function run(): void
    {
        $cbse10 = Syllabus::where('board', 'CBSE')->where('grade', '10')->first()
            ?? Syllabus::where('grade', '10')->first()
            ?? Syllabus::first();

        $user = User::updateOrCreate(
            ['email' => 'naresh@bodhira.test'],
            [
                'name'        => 'Naresh Gudimella',
                'username'    => 'bdh-naresh',
                'role'        => Role::Student->value,
                'school_id'   => null,                 // individual / B2C
                'syllabus_id' => $cbse10?->id,
                'grade'       => '10',
                'status'      => 'active',
                'password'    => 'password',
            ]
        );

        // Active individual subscription so the dashboard (subscribed middleware) lets him in.
        Subscription::updateOrCreate(
            ['subscribable_type' => User::class, 'subscribable_id' => $user->id, 'plan' => 'individual_basic'],
            [
                'status'               => 'active',
                'trial_ends_at'        => null,
                'current_period_start' => now()->toDateString(),
                'current_period_end'   => now()->addMonth()->toDateString(),
                'meta'                 => ['cycle' => 'monthly', 'demo' => true, 'gateway' => 'demo'],
            ]
        );

        $this->command?->info("Individual student ready: naresh@bodhira.test / password (CBSE Grade 10, individual_basic)");
    }
}
