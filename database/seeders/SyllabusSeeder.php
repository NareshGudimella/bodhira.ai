<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Subject;
use App\Models\Syllabus;
use Illuminate\Database\Seeder;

class SyllabusSeeder extends Seeder
{
    public function run(): void
    {
        $boards = [
            ['board' => 'CBSE',      'grade' => '9', 'name' => 'CBSE Grade 9',                  'sort_order' => 10, 'description' => 'NCERT-aligned CBSE syllabus for Class 9.'],
            ['board' => 'ICSE',      'grade' => '9', 'name' => 'ICSE Grade 9',                  'sort_order' => 20, 'description' => 'ICSE Class 9 syllabus.'],
            ['board' => 'STATE_MH',  'grade' => '9', 'name' => 'Maharashtra State Board · Grade 9', 'sort_order' => 30, 'description' => 'Maharashtra SSC Board Class 9 syllabus.'],
            ['board' => 'CBSE',      'grade' => '10','name' => 'CBSE Grade 10',                 'sort_order' => 40, 'description' => 'NCERT-aligned CBSE syllabus for Class 10.'],
        ];

        foreach ($boards as $row) {
            Syllabus::updateOrCreate(
                ['board' => $row['board'], 'grade' => $row['grade']],
                array_merge($row, [
                    'slug' => strtolower(str_replace('_', '-', $row['board'])).'-grade-'.$row['grade'],
                    'is_active' => true,
                ])
            );
        }

        // Back-link the existing Bodhira Demo Grade 9 subjects to CBSE 9 so the
        // 60 lessons immediately serve both B2B and B2C demo flows.
        $cbse9 = Syllabus::where('board', 'CBSE')->where('grade', '9')->first();
        $school = School::where('code', 'BDH001')->first();

        if ($cbse9 && $school) {
            Subject::where('school_id', $school->id)
                ->where('grade', '9')
                ->update(['syllabus_id' => $cbse9->id]);

            $school->syllabi()->syncWithoutDetaching([$cbse9->id]);
        }
    }
}
