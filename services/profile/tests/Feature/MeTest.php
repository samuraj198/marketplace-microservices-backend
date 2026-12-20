<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class MeTest extends TestCase
{
    use RefreshDatabase;

    private $userData = [
        'name' => 'Test',
        'email' => 'test@test.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    public function test_user_get_yourself_information_successfully()
    {
        $user = User::factory()->create([
            'email' => $this->userData['email'],
            'password' => $this->userData['password'],
        ]);
        $token = JWTAuth::fromUser($user);

        $response = $this->withToken($token)
            ->getJson('/api/profile/me');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email'
                ]
            ]);
        $this->assertNotEmpty($response->json('data.id'));
    }

    public function test_user_does_not_authenticated()
    {
        $response = $this->getJson('/api/profile/me');

        $response->assertStatus(401)
            ->assertJsonPath('message', 'Unauthenticated.');
    }
}
