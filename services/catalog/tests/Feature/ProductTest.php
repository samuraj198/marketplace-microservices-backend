<?php

namespace Tests\Feature;

use App\Models\Attribute;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use Tests\TestCase;

class ProductTest extends TestCase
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

    public function test_product_created_successfully()
    {
        $category = Category::factory()->create();
        $productData = [
            'name' => 'product',
            'description' => 'product description',
            'category_id' => $category->id,
            'quantity' => 10,
            'price' => 10000,
            'article' => 'ART-123456'
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/products', $productData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'description',
                    'category' => [
                        'id',
                        'name'
                    ],
                    'attributes' => [
                        '*' => [
                            'id',
                            'name',
                            'slug',
                            'value'
                        ]
                    ],
                    'quantity',
                    'img',
                    'price',
                    'article',
                    'created_at'
                ]
            ]);

        $this->assertDatabaseHas('products', $productData);
    }

    public function test_product_created_fails_with_category_not_exists()
    {
        $productData = [
            'name' => 'product',
            'description' => 'product description',
            'category_id' => 1,
            'quantity' => 10,
            'price' => 10000,
            'article' => 'ART-123456'
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/products', $productData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('category_id')
            ->assertJsonPath('errors.category_id.0', 'Категории с таким идентификатором не существует');

        $this->assertDatabaseMissing('products', $productData);
    }

    public function test_product_created_fails_with_impossible_attributes()
    {

        $category = Category::factory()->create();
        $attributes = Attribute::factory(2)->create();
        CategoryAttribute::factory()->create([
            'category_id' => $category->id,
            'attribute_id' => $attributes[0]->id,
        ]);
        $token = $this->getUserToken('admin');

        $productData = [
            'name' => 'product',
            'description' => 'product description',
            'attributes' => [$attributes[1]->id],
            'category_id' => $category->id,
            'quantity' => 10,
            'price' => 10000,
            'article' => 'ART-123456'
        ];

        $response = $this->withToken($token)
            ->postJson('/api/catalog/products', $productData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('attributes')
            ->assertJsonPath('errors.attributes.0', 'Вы выбрали неверные атрибуты для этой категории товара');
    }

    public function test_product_created_fails_with_article_not_unique()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'article' => 'ART-123456'
        ]);
        $productData = [
            'name' => 'product',
            'description' => 'product description',
            'category_id' => $category->id,
            'quantity' => 10,
            'price' => 10000,
            'article' => $product->article
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/products', $productData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('article')
            ->assertJsonPath('errors.article.0', 'Артикул товара должен быть уникальным');
    }

    public function test_product_created_fails_with_user_not_admin()
    {
        $category = Category::factory()->create();
        $productData = [
            'name' => 'product',
            'description' => 'product description',
            'category_id' => $category->id,
            'quantity' => 10,
            'price' => 10000,
            'article' => 'ART-123456'
        ];
        $token = $this->getUserToken();

        $response = $this->withToken($token)
            ->postJson('/api/catalog/products', $productData);

        $response->assertStatus(403)
            ->assertJsonStructure([
                'message'
            ])->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseMissing('products', $productData);
    }

    public function test_product_updated_successfully()
    {
        $product = Product::factory()->create();
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->patchJson('/api/catalog/products/' . $product->id, [
                'name' => 'updated product',
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'description',
                    'category' => [
                        'id',
                        'name'
                    ],
                    'attributes' => [
                        '*' => [
                            'id',
                            'name',
                            'slug',
                            'value'
                        ]
                    ],
                    'quantity',
                    'img',
                    'price',
                    'article',
                    'created_at'
                ]
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'updated product',
        ]);
    }

    public function test_product_updated_fails_with_user_not_admin()
    {
        $product = Product::factory()->create();
        $token = $this->getUserToken();

        $response = $this->withToken($token)
            ->patchJson('/api/catalog/products/' . $product->id, [
                'name' => 'updated product',
            ]);

        $response->assertStatus(403)
            ->assertJsonStructure([
                'message'
            ])->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
            'name' => 'updated product',
        ]);
    }

    public function test_product_deleted_successfully()
    {
        $product = Product::factory()->create();
        $token = $this->getUserToken('admin');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/products/' . $product->id);

        $response->assertStatus(204);

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
        ]);
    }

    public function test_product_deleted_fails_with_user_not_admin()
    {
        $product = Product::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/products/' . $product->id);

        $response->assertStatus(403)
            ->assertJsonStructure([
                'message'
            ])->assertJsonPath('message', 'Forbidden.');

        $this->assertNotSoftDeleted('products', [
            'id' => $product->id,
        ]);
    }

    public function test_get_all_products_successfully()
    {
        Product::factory(4)->create();

        $response = $this->getJson('/api/catalog/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'category' => [
                            'id',
                            'name'
                        ],
                        'attributes' => [
                            '*' => [
                                'id',
                                'name',
                                'slug',
                                'value'
                            ]
                        ],
                        'quantity',
                        'img',
                        'price',
                        'article',
                        'created_at'
                    ]
                ]
            ])->assertJsonCount(4, 'data');
    }

    public function test_get_newest_products_with_limit_successfully()
    {
        Product::factory(4)->create();

        $response = $this->getJson('/api/catalog/products/newest?limit=2');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'category' => [
                            'id',
                            'name'
                        ],
                        'attributes' => [
                            '*' => [
                                'id',
                                'name',
                                'slug',
                                'value'
                            ]
                        ],
                        'quantity',
                        'img',
                        'price',
                        'article',
                        'created_at'
                    ]
                ]
            ])->assertJsonCount(2, 'data');
    }

    public function test_get_newest_products_without_limit_successfully()
    {
        Product::factory(8)->create();

        $response = $this->getJson('/api/catalog/products/newest');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'category' => [
                            'id',
                            'name'
                        ],
                        'attributes' => [
                            '*' => [
                                'id',
                                'name',
                                'slug',
                                'value'
                            ]
                        ],
                        'quantity',
                        'img',
                        'price',
                        'article',
                        'created_at'
                    ]
                ]
            ])->assertJsonCount(6, 'data');
    }

    public function test_get_newest_products_with_wrong_limit_successfully()
    {
        Product::factory(15)->create();

        $response = $this->getJson('/api/catalog/products/newest?limit=15');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'category' => [
                            'id',
                            'name'
                        ],
                        'attributes' => [
                            '*' => [
                                'id',
                                'name',
                                'slug',
                                'value'
                            ]
                        ],
                        'quantity',
                        'img',
                        'price',
                        'article',
                        'created_at'
                    ]
                ]
            ])->assertJsonCount(12, 'data');
    }

    public function test_get_product_successfully()
    {
        $product = Product::factory()->create();

        $response = $this->getJson('/api/catalog/products/' . $product->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'description',
                    'category' => [
                        'id',
                        'name'
                    ],
                    'attributes' => [
                        '*' => [
                            'id',
                            'name',
                            'slug',
                            'value'
                        ]
                    ],
                    'quantity',
                    'img',
                    'price',
                    'article',
                    'created_at'
                ]
            ])->assertJsonPath('data.id', $product->id);
    }

    public function test_get_product_fails_with_not_found()
    {
        $product = Product::factory()->create();

        $response = $this->getJson('/api/catalog/products/' . $product->id + 1);

        $response->assertStatus(404);
    }
}
