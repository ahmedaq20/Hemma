<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_uses_username_and_returns_token(): void
    {
        User::factory()->create([
            'username' => 'admin_user',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'username' => 'admin_user',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'username', 'email']])
            ->assertJsonPath('user.username', 'admin_user');
    }

    public function test_api_login_rejects_email_based_payload(): void
    {
        User::factory()->create([
            'username' => 'admin_user',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['username']);
    }

    public function test_web_login_uses_username(): void
    {
        $user = User::factory()->create([
            'username' => 'panel_admin',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post(route('login.store'), [
            'username' => 'panel_admin',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
