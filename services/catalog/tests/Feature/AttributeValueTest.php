<?php

namespace Tests\Feature;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;
use Tests\TestCase;

class AttributeValueTest extends TestCase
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

    public function test_attribute_value_created_successfully()
    {
        $attribute = Attribute::factory()->create();
        $attributeValueData = [
            'attribute_id' => $attribute->id,
            'value' => 'some value',
        ];
        $token = $this->getUserToken('admin');

        $response = $this->withToken($token)
            ->postJson('/api/catalog/attributes/' . $attribute->id . '/values', $attributeValueData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'attribute_id',
                    'value'
                ]
            ]);

        $this->assertDatabaseHas('attribute_values', [
            'attribute_id' => $attribute->id,
            'value' => 'some value',
        ]);
    }

    public function test_attribute_value_created_fails_because_user_is_not_admin()
    {
        $attribute = Attribute::factory()->create();
        $attributeValueData = [
            'attribute_id' => $attribute->id,
            'value' => 'some value',
        ];
        $token = $this->getUserToken();

        $response = $this->withToken($token)
            ->postJson('/api/catalog/attributes/' . $attribute->id . '/values', $attributeValueData);

        $this->assertDatabaseMissing('attribute_values', [
            'attribute_id' => $attribute->id,
            'value' => 'some value',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');
    }

    public function test_attribute_value_updated_successfully()
    {
        $attributeValue = AttributeValue::factory()->create();
        $token = $this->getUserToken('admin');

        $this->assertDatabaseHas('attribute_values', [
            'attribute_id' => $attributeValue->attribute_id,
            'value' => $attributeValue->value,
        ]);

        $response = $this->withToken($token)
            ->patchJson('/api/catalog/attribute-values/' . $attributeValue->id, [
                'value' => 'updated value'
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'attribute_id',
                    'value'
                ]
            ]);

        $this->assertDatabaseHas('attribute_values', [
            'attribute_id' => $attributeValue->attribute_id,
            'value' => 'updated value',
        ]);
    }

    public function test_attribute_value_updated_fails_because_user_is_not_admin()
    {
        $attributeValue = AttributeValue::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseHas('attribute_values', [
            'attribute_id' => $attributeValue->attribute_id,
            'value' => $attributeValue->value,
        ]);

        $response = $this->withToken($token)
            ->patchJson('/api/catalog/attribute-values/' . $attributeValue->id, [
                'value' => 'updated value'
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseMissing('attribute_values', [
            'attribute_id' => $attributeValue->attribute_id,
            'value' => 'updated value',
        ]);
    }

    public function test_attribute_value_deleted_successfully()
    {
        $attributeValue = AttributeValue::factory()->create();
        $token = $this->getUserToken('admin');

        $this->assertDatabaseHas('attribute_values', [
            'id' => $attributeValue->id,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/attribute-values/' . $attributeValue->id);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('attribute_values', [
            'id' => $attributeValue->id,
        ]);
    }

    public function test_attribute_value_deleted_fails_because_user_is_not_admin()
    {
        $attributeValue = AttributeValue::factory()->create();
        $token = $this->getUserToken();

        $this->assertDatabaseHas('attribute_values', [
            'id' => $attributeValue->id,
        ]);

        $response = $this->withToken($token)
            ->deleteJson('/api/catalog/attribute-values/' . $attributeValue->id);

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertDatabaseHas('attribute_values', [
            'id' => $attributeValue->id,
        ]);
    }
}
