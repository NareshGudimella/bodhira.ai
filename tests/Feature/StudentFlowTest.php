<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Tests\TestCase;

class StudentFlowTest extends TestCase
{
    protected User $student;
    protected Subject $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $school = School::create([
            'name' => 'Test', 'slug' => 'test', 'code' => 'TST', 'plan' => 'pro', 'status' => 'active',
        ]);
        $this->student = User::factory()->create([
            'role' => Role::Student, 'status' => 'active',
            'school_id' => $school->id, 'grade' => '9',
        ]);
        $this->subject = Subject::create([
            'school_id' => $school->id, 'name' => 'Math', 'slug' => 'math-test',
            'grade' => '9', 'is_active' => true,
        ]);
        $chapter = Chapter::create([
            'subject_id' => $this->subject->id, 'title' => 'Ch1', 'slug' => 'ch1-test',
            'sort_order' => 1, 'is_published' => true,
        ]);
        Lesson::create([
            'chapter_id' => $chapter->id, 'title' => 'Lesson 1', 'slug' => 'l1-test',
            'type' => 'video', 'content_url' => 'https://example.com/v.mp4',
            'duration_sec' => 300, 'sort_order' => 1, 'is_published' => true,
        ]);
    }

    public function test_student_home_loads(): void
    {
        $this->actingAs($this->student)->get('/student')->assertOk()->assertSee($this->student->name);
    }

    public function test_student_sees_their_subjects(): void
    {
        $this->actingAs($this->student)->get('/student/subjects')
            ->assertOk()->assertSee('Math');
    }

    public function test_student_cannot_access_teacher_routes(): void
    {
        $this->actingAs($this->student)->get('/teacher')->assertForbidden();
        $this->actingAs($this->student)->get('/admin')->assertForbidden();
        $this->actingAs($this->student)->get('/super')->assertForbidden();
        $this->actingAs($this->student)->get('/parent')->assertForbidden();
    }

    public function test_student_api_home(): void
    {
        $token = $this->student->createToken('t', ['role:student'])->plainTextToken;
        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/student/home')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['student', 'stats', 'subjects']]);
    }
}
