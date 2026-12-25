<?php

namespace Tests\Feature;

use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;
    private function getUserToken(string $role = 'user')
    {
        $user_id = 1;
        $payload = JWTFactory::customClaims([
            'sub' => $user_id,
            'role' => $role,
        ])->make();

        $token = JWTAuth::encode($payload)->get();

        return [$token, $user_id];
    }

    public function test_get_products_in_cart_successfully()
    {
        [$token, $user_id] = $this->getUserToken();
        CartItem::factory(2)->create([
            'user_id' => $user_id,
        ]);

        $response = $this->withToken($token)
            ->getJson('/api/cart/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'product_name',
                        'product_id',
                        'quantity',
                        'img',
                        'price'
                    ]
                ]
            ])->assertJsonCount(2, 'data');
    }

    public function test_cart_item_created_successfully()
    {
        $token = $this->getUserToken()[0];
        $cartItemData = [
            'id' => 1,
            'product_name' => 'product_name',
            'product_id' => 2,
            'quantity' => 5,
            'price' => 2300
        ];

        $response = $this->withToken($token)
            ->postJson('/api/cart/products', $cartItemData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'product_name',
                    'product_id',
                    'quantity',
                    'img',
                    'price'
                ]
            ]);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $cartItemData['product_id'],
            'product_name' => $cartItemData['product_name'],
        ]);
    }

    public function test_cart_item_quantity_updated_successfully()
    {
        [$token, $user_id] = $this->getUserToken();
        $cartItem = CartItem::factory()->create([
            'user_id' => $user_id,
            'quantity' => 5,
        ]);

        $response = $this->withToken($token)
            ->patchJson('/api/cart/' . $cartItem->id, [
                'quantity' => 6,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'product_name',
                    'product_id',
                    'quantity',
                    'img',
                    'price'
                ]
            ])->assertJsonPath('data.quantity', 6);

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 6,
        ]);
    }

    public function test_cart_item_quantity_deleted_with_quantity_is_zero()
    {
        [$token, $user_id] = $this->getUserToken();
        $cartItem = CartItem::factory()->create([
            'user_id' => $user_id,
        ]);

        $response = $this->withToken($token)
            ->patchJson('/api/cart/' . $cartItem->id, [
                'quantity' => 0,
            ]);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    public function test_cart_item_deleted_successfully()
    {
        [$token, $user_id] = $this->getUserToken();
        $cartItem = CartItem::factory()->create([
            'user_id' => $user_id,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/cart/' . $cartItem->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    public function test_clear_cart_successfully()
    {
        [$token, $user_id] = $this->getUserToken();
        CartItem::factory(4)->create([
            'user_id' => $user_id,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/cart/products');

        $response->assertStatus(204);

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user_id,
        ]);
    }
}
