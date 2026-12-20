<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private $userData = [
        'name' => 'Test',
        'email' => 'test@test.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    public function test_user_login_successfully()
    {
        User::factory()->create([
            'email' => $this->userData['email'],
            'password' => $this->userData['password'],
        ]);

        $response = $this->postJson('/api/profile/auth', [
            'email' => $this->userData['email'],
            'password' => $this->userData['password'],
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'token'
                ]
            ]);
        $this->assertNotEmpty($response->json('data.user'));
        $this->assertNotEmpty($response->json('data.token'));
    }

    public function test_auth_fails_because_email_does_not_exist()
    {
        User::factory()->create([
            'email' => $this->userData['email'],
            'password' => $this->userData['password'],
        ]);

        $response = $this->postJson('/api/profile/auth', [
            'email' => 'another@mail.ru',
            'password' => $this->userData['password'],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email')
            ->assertJsonPath('errors.email.0', 'Пользователя с такой почтой не существует');
    }

    public function test_auth_fails_with_wrong_password()
    {
        User::factory()->create([
            'email' => $this->userData['email'],
            'password' => $this->userData['password'],
        ]);

        $response = $this->postJson('/api/profile/auth', [
            'email' => $this->userData['email'],
            'password' => 'wrong_password',
        ]);

        $response->assertStatus(401)
            ->assertJsonStructure([
                'message'
            ])
            ->assertJsonPath('message', 'Неверные данные пользователя');
    }
}
