<?php

namespace Tests\Feature\Api\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\CreatesApiFixtures;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;
    use CreatesApiFixtures;

    public function test_staff_can_login_with_valid_credentials(): void
    {
        $staff = $this->makeStaff(['user_email' => 'jonna@example.com']);

        $this->postJson('/api/v1/auth/login', [
            'email'    => 'jonna@example.com',
            'password' => 'secret123',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']])
            ->assertJsonPath('user.id', $staff->id)
            ->assertJsonPath('user.email', 'jonna@example.com');
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->makeStaff(['user_email' => 'jonna@example.com']);

        $this->postJson('/api/v1/auth/login', [
            'email'    => 'jonna@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401);
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->postJson('/api/v1/auth/login', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }
}
