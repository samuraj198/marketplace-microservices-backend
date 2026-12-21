<?php

namespace Tests\Feature;

use App\Models\Attribute;
use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use Tests\TestCase;

class CategoryTest extends TestCase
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

    public function test_category_created_successfully()
    {
        $categoryData = [
            'name' => 'category'
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/categories', $categoryData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'img'
                ]
            ]);

        $this->assertDatabaseHas('categories', [
            'name' => $categoryData['name'],
        ]);
    }

    public function test_category_created_fails_with_name_not_unique()
    {
        $category = Category::factory()->create();
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/categories', [
                'name' => $category->name,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name')
            ->assertJsonPath('errors.name.0', 'Название категории должно быть оригинальным');

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id + 1,
        ]);
    }

    public function test_category_created_fails_with_name_length_longer_than_100()
    {
        $categoryData = [
            'name' => str_repeat('a', 101),
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/categories', [
                'name' => $categoryData['name'],
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('name')
            ->assertJsonPath('errors.name.0', 'Название категории не должно превышать 100 символов');

        $this->assertDatabaseMissing('categories', [
            'name' => $categoryData['name'],
        ]);
    }

    public function test_category_created_fails_because_user_is_not_admin()
    {
        $categoryData = [
            'name' => 'category'
        ];
        $token = $this->getUserToken();

        $response = $this->withToken($token)
            ->postJson('/api/catalog/categories', $categoryData);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseMissing('categories', [
            'name' => $categoryData['name'],
        ]);
    }

    public function test_category_updated_successfully()
    {
        $category = Category::factory()->create([
            'name' => 'text'
        ]);
        $token = $this->getUserToken('admin');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);

        $response = $this->withToken($token)
            ->patchJson('/api/catalog/categories/' . $category->id, [
                'name' => 'category'
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'img'
                ]
            ]);

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'category',
        ]);
    }

    public function test_category_updated_fails_because_user_is_not_admin()
    {
        $category = Category::factory()->create([
            'name' => 'text'
        ]);
        $token = $this->getUserToken();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);

        $response = $this->withToken($token)
            ->patchJson('/api/catalog/categories/' . $category->id, [
                'name' => 'category'
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);
    }

    public function test_category_deleted_successfully()
    {
        $category = Category::factory()->create();
        $token = $this->getUserToken('admin');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/categories/' . $category->id);

        $response->assertStatus(204);

        $this->assertSoftDeleted('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);
    }

    public function test_category_deleted_fails_because_user_is_not_admin()
    {
        $category = Category::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/categories/' . $category->id);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => $category->name,
        ]);
    }

    public function test_attributes_for_category_sync_successfully()
    {
        $attributes = Attribute::factory(3)->create();
        $category = Category::factory()->create();
        $token = $this->getUserToken('admin');

        $this->assertDatabaseMissing('category_attribute', [
            'category_id' => $category->id,
        ]);

        $response = $this->withToken($token)
            ->postJson('/api/catalog/categories/' . $category->id . '/attributes', [
                'attributes' => [$attributes[0]->id, $attributes[1]->id]
            ]);

        $response->assertStatus(204);

        $this->assertDatabaseHas('category_attribute', [
            'category_id' => $category->id,
            'attribute_id' => $attributes[0]->id
        ]);
        $this->assertDatabaseHas('category_attribute', [
            'category_id' => $category->id,
            'attribute_id' => $attributes[1]->id
        ]);
    }

    public function test_attributes_for_category_sync_fails_because_user_is_not_admin()
    {
        $attributes = Attribute::factory(3)->create();
        $category = Category::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseMissing('category_attribute', [
            'category_id' => $category->id,
        ]);

        $response = $this->withToken($token)
            ->postJson('/api/catalog/categories/' . $category->id . '/attributes', [
                'attributes' => [$attributes[0]->id, $attributes[1]->id]
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseMissing('category_attribute', [
            'category_id' => $category->id,
            'attribute_id' => $attributes[0]->id
        ]);
        $this->assertDatabaseMissing('category_attribute', [
            'category_id' => $category->id,
            'attribute_id' => $attributes[1]->id
        ]);
    }

    // Тест для загрузки картинки

    public function test_get_all_categories_successfully()
    {
        Category::factory(3)->create();
        $response = $this->getJson('/api/catalog/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'img'
                    ]
                ]
            ])->assertJsonCount(3, 'data');
    }

    public function test_get_popular_categories_without_limit_successfully()
    {
        Category::factory(10)->create();

        $response = $this->getJson('/api/catalog/categories/popular');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'img'
                    ]
                ]
            ])->assertJsonCount(6, 'data');
    }

    public function test_get_popular_categories_with_limit_successfully()
    {
        Category::factory(10)->create();

        $response = $this->getJson('/api/catalog/categories/popular?limit=4');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'img'
                    ]
                ]
            ])->assertJsonCount(4, 'data');
    }

    public function test_get_popular_categories_with_wrong_limit_successfully()
    {
        Category::factory(14)->create();

        $response = $this->getJson('/api/catalog/categories/popular?limit=14');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'img'
                    ]
                ]
            ])->assertJsonCount(12, 'data');
    }

    public function test_get_category_successfully()
    {
        $category = Category::factory()->create();

        $response = $this->getJson('/api/catalog/categories/' . $category->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'img'
                ]
            ])->assertJsonPath('data.id', $category->id);
    }

    public function test_get_category_fails_with_not_found()
    {
        $product = Category::factory()->create();

        $response = $this->getJson('/api/catalog/categories/' . $product->id + 1);

        $response->assertStatus(404);
    }

    public function test_get_attributes_for_category_successfully()
    {
        $category = Category::factory()->create();
        CategoryAttribute::factory(4)->create([
            'category_id' => $category->id
        ]);

        $response = $this->getJson('/api/catalog/categories/' . $category->id . '/attributes');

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
                                'value'
                            ]
                        ]
                    ]
                ]
            ])->assertJsonCount(4, 'data');
    }
}
