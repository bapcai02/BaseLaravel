<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class UserIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_requires_jwt_for_users_index(): void
    {
        User::factory()->create();

        $this->getJson('/api/v1/users')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('error.code', 401);
    }

    public function test_it_lists_users_via_service_with_envelope(): void
    {
        $user = User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
        $token = JWTAuth::fromUser($user);

        $response = $this->getJson('/api/v1/users', [
            'Authorization' => 'Bearer '.$token,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.email', 'test@example.com')
            ->assertJsonPath('meta.pagination.total', 1);
    }

    public function test_it_returns_validation_error_envelope_for_invalid_per_page(): void
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);

        $response = $this->getJson('/api/v1/users?per_page=9999', [
            'Authorization' => 'Bearer '.$token,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('error.code', 422)
            ->assertJsonStructure(['error' => ['details']]);
    }
}
