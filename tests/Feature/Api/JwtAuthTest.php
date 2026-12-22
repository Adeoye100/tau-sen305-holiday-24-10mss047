<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_jwt_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Adeoye Opeyemi',
            'email' => 'adeoye@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email', 'created_at'],
            ])
            ->assertJsonPath('token_type', 'bearer')
            ->assertJsonPath('user.email', 'adeoye@example.com');

        $this->assertDatabaseHas('users', ['email' => 'adeoye@example.com']);
    }

    public function test_register_returns_422_on_invalid_payload(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'A',
            'email' => 'not-an-email',
            'password' => 'short',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_user_can_login_and_fetch_profile_with_bearer_token(): void
    {
        $user = User::factory()->create([
            'email' => 'student@tau.edu.ng',
            'password' => 'secret1234',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'student@tau.edu.ng',
            'password' => 'secret1234',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user']);

        $token = $login->json('access_token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', 'student@tau.edu.ng');
    }

    public function test_login_returns_401_for_wrong_credentials(): void
    {
        User::factory()->create([
            'email' => 'student@tau.edu.ng',
            'password' => 'secret1234',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'student@tau.edu.ng',
            'password' => 'wrong-password',
        ])->assertUnauthorized();
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_user_can_refresh_and_logout_invalidates_token(): void
    {
        $user = User::factory()->create([
            'password' => 'secret1234',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret1234',
        ])->assertOk();

        $token = $login->json('access_token');

        $refreshed = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/refresh')
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user']);

        $newToken = $refreshed->json('access_token');
        $this->assertNotSame($token, $newToken);

        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        JWTAuth::unsetToken();

        $this->withHeader('Authorization', 'Bearer '.$newToken)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logged out successfully.');

        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        JWTAuth::unsetToken();

        $this->withHeader('Authorization', 'Bearer '.$newToken)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }
}
