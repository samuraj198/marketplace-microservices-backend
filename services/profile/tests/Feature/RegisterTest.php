<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private $userData = [
        'name' => 'Test',
        'email' => 'test@test.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    public function test_user_register_successfully()
    {
        $response = $this->postJson('/api/profile/register', $this->userData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'token'
                ]
            ]);

        $this->assertNotEmpty($response->json('data.user'));
        $this->assertNotEmpty($response->json('data.token'));

        $this->assertDatabaseHas('users', [
            'email' => $this->userData['email'],
        ]);
        $this->assertDatabaseMissing('users', [
            'password' => $this->userData['password']
        ]);
    }

    public function test_register_fails_with_duplicate_email()
    {
        User::factory()->create([
            'email' => $this->userData['email']
        ]);
        $response = $this->postJson('/api/profile/register', $this->userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email')
            ->assertJsonPath('errors.email.0', 'Пользователь с такой почтой уже зарегистрирован');
    }

    public function test_register_fails_when_passwords_do_not_match()
    {
        $this->userData['password_confirmation'] = 'anotherPassword';

        $response = $this->postJson('/api/profile/register', $this->userData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('password')
            ->assertJsonPath('errors.password.0', 'Пароли не совпадают');
    }
}
