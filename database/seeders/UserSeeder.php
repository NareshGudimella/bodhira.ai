<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Klass;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('code', 'BDH001')->first();

        $defaults = [
            'password' => 'password',
            'status' => 'active',
        ];

        // Super Admin (no school — platform level)
        User::updateOrCreate(
            ['email' => 'super@bodhira.test'],
            array_merge($defaults, [
                'name' => 'Platform Super Admin',
                'phone' => '+911000000001',
                'username' => 'super',
                'role' => Role::SuperAdmin,
            ])
        );

        // School Admin
        User::updateOrCreate(
            ['email' => 'admin@bodhira.test'],
            array_merge($defaults, [
                'name' => 'School Admin',
                'phone' => '+911000000002',
                'username' => 'admin',
                'school_id' => $school?->id,
                'role' => Role::Admin,
            ])
        );

        // Teacher
        $teacher = User::updateOrCreate(
            ['email' => 'teacher@bodhira.test'],
            array_merge($defaults, [
                'name' => 'Anita Sharma',
                'phone' => '+911000000003',
                'username' => 'anita',
                'school_id' => $school?->id,
                'role' => Role::Teacher,
                'gender' => 'female',
            ])
        );

        // Student — uses parent's phone AND a school-issued username.
        // Showcases the Option A pattern: phone is the parent's; student logs in
        // by `bdh001-9-rahul` (school code + grade + name) instead of a phone.
        $student = User::updateOrCreate(
            ['email' => 'student@bodhira.test'],
            array_merge($defaults, [
                'name' => 'Rahul Verma',
                'phone' => null, // student has no phone — uses parent's
                'username' => 'bdh001-9-rahul',
                'school_id' => $school?->id,
                'role' => Role::Student,
                'grade' => '9',
                'gender' => 'male',
                'dob' => '2011-04-15',
            ])
        );

        // Parent of Rahul
        $parent = User::updateOrCreate(
            ['email' => 'parent@bodhira.test'],
            array_merge($defaults, [
                'name' => 'Suresh Verma',
                'phone' => '+911000000005',
                'username' => 'suresh',
                'school_id' => $school?->id,
                'role' => Role::Parent,
            ])
        );

        $parent->children()->syncWithoutDetaching([
            $student->id => ['relation' => 'father'],
        ]);

        // Build a class & enroll student, assign teacher.
        if ($school) {
            $klass = Klass::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'grade' => '9',
                    'section' => 'A',
                    'academic_year' => '2026-27',
                ],
                ['class_teacher_id' => $teacher->id]
            );

            $klass->students()->syncWithoutDetaching([
                $student->id => ['roll_no' => '09A01'],
            ]);
        }
    }
}
