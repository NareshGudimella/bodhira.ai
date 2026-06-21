<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign In');
    }

    public function test_user_can_login_via_web_with_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'demo@bodhira.test',
            'password' => Hash::make('secret123'),
            'role' => Role::Student,
            'status' => 'active',
        ]);

        $this->post('/login', [
            'identifier' => 'demo@bodhira.test',
            'password' => 'secret123',
        ])->assertRedirect('/student');
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'demo2@bodhira.test',
            'password' => Hash::make('right'),
        ]);

        $this->post('/login', [
            'identifier' => 'demo2@bodhira.test',
            'password' => 'wrong',
        ])->assertSessionHasErrors('identifier');
    }

    public function test_api_login_returns_token(): void
    {
        User::factory()->create([
            'email' => 'apidemo@bodhira.test',
            'password' => Hash::make('secret123'),
            'role' => Role::Student,
            'status' => 'active',
        ]);

        $r = $this->postJson('/api/v1/auth/login', [
            'identifier' => 'apidemo@bodhira.test',
            'password' => 'secret123',
        ]);
        $r->assertOk();
        $r->assertJsonStructure(['success', 'data' => ['user', 'token', 'token_type']]);
        $this->assertNotEmpty($r->json('data.token'));
    }

    public function test_authenticated_api_call_with_token(): void
    {
        $user = User::factory()->create(['role' => Role::Student, 'status' => 'active']);
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_role_middleware_blocks_wrong_role(): void
    {
        $student = User::factory()->create(['role' => Role::Student, 'status' => 'active']);
        $token = $student->createToken('test', ['role:student'])->plainTextToken;

        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/teacher/home')
            ->assertForbidden();
    }

    public function test_ping_is_public(): void
    {
        $this->getJson('/api/v1/ping')->assertOk()->assertJsonPath('success', true);
    }
}
