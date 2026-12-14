<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    private $userData = [
        'name' => 'Test',
        'email' => 'test@test.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    public function test_user_logout_successfully()
    {
        $user = User::factory()->create([
            'email' => $this->userData['email'],
            'password' => $this->userData['password'],
        ]);
        $token = JWTAuth::fromUser($user);

        $response = $this->withToken($token)
            ->postJson('/api/profile/logout');

        $response->assertStatus(204);
    }

    public function test_user_does_not_authenticated()
    {
        $response = $this->postJson('/api/profile/logout');

        $response->assertStatus(401)
            ->assertJsonPath('message', 'Unauthenticated.');
    }
}
