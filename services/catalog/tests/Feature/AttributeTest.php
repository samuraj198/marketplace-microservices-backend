<?php

namespace Tests\Feature;

use App\Models\Attribute;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use Tests\TestCase;

class AttributeTest extends TestCase
{
    use RefreshDatabase;

    private function getUserToken(string $role = 'user')
    {
        $payload = JWTFactory::customClaims([
            'sub' => 1,
            'role' => $role,
        ])->make();

        $token = JWTAuth::encode($payload)->get();

        return $token;
    }

    public function test_attribute_created_successfully()
    {
        $data = [
            'name' => 'Attribute test',
            'slug' => 'attribute_test',
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/attributes', $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'slug',
                ]
            ]);
    }

    public function test_attribute_created_fails_because_user_is_not_admin()
    {
        $data = [
            'name' => 'Attribute test',
            'slug' => 'attribute_test',
        ];
        $token = $this->getUserToken();

        $response = $this->withToken($token)
            ->postJson('/api/catalog/attributes', $data);
        $this->assertDatabaseMissing('attributes', [
            'slug' => $data['slug']
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');
    }

    public function test_attribute_created_fails_with_slug_does_not_unique()
    {
        $attribute = Attribute::factory()->create();
        $token  = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/attributes', [
                'name' => $attribute->name,
                'slug' => $attribute->slug,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('slug')
            ->assertJsonPath('errors.slug.0', 'Атрибут с таким slug уже существует');
    }

    public function test_attribute_updated_successfully()
    {
        $attribute = Attribute::factory()->create();
        $token = $this->getUserToken('admin');

        $this->assertDatabaseHas('attributes', [
            'name' => $attribute->name
        ]);
        $response = $this->withToken($token)
            ->patchJson('/api/catalog/attributes/' . $attribute->id, [
                'name' => 'New name'
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'slug'
                ]
            ]);

        $this->assertDatabaseHas('attributes', [
            'name' => 'New name'
        ]);
    }

    public function test_attribute_updated_fails_because_user_is_not_admin()
    {
        $attribute = Attribute::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseHas('attributes', [
            'name' => $attribute->name
        ]);
        $response = $this->withToken($token)
            ->patchJson('/api/catalog/attributes/' . $attribute->id, [
                'name' => 'New name'
            ]);
        $this->assertDatabaseHas('attributes', [
            'name' => $attribute->name
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');
    }

    public function test_attribute_deleted_successfully()
    {
        $attribute = Attribute::factory()->create();
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/attributes/' . $attribute->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('attributes', [
            'slug' => $attribute->slug
        ]);
    }

    public function test_attribute_deleted_fails_because_user_is_not_admin()
    {
        $attribute = Attribute::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseHas('attributes', [
            'name' => $attribute->name
        ]);
        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/attributes/' . $attribute->id, [
                'name' => 'New name'
            ]);
        $this->assertDatabaseHas('attributes', [
            'name' => $attribute->name
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');
    }

    public function test_get_all_attributes_successfully()
    {
        Attribute::factory(5)->create();

        $response = $this->getJson('/api/catalog/attributes');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'values' => [
                            '*' => [
                                'id',
                                'name'
                            ]
                        ]
                    ]
                ]
            ])->assertJsonCount(5, 'data');
    }
}
