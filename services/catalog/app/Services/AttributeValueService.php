<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Support\Facades\Log;

class AttributeValueService
{
    public function store(Attribute $attribute, string $value): AttributeValue
    {
        Log::info('AttributeValueService: creating value for attribute', [
            'attribute_id' => $attribute->id,
            'value' => $value
        ]);
        try {
            $value = $attribute->values()->create([
                'value' => $value
            ]);

            Log::info('AttributeValueService: created value for attribute', [
                'attribute_id' => $attribute->id,
                'value_id' => $value->id
            ]);

            return $value;
        } catch (\Throwable $e) {
            Log::error('AttributeValueService: failed creating value for attribute', [
                'attribute_id' => $attribute->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }

    public function update(AttributeValue $attributeValue, array $data): AttributeValue
    {
        Log::info('AttributeValueService: updating value for attribute', [
            'attribute_value_id' => $attributeValue->id,
        ]);

        try {
            $attributeValue->update($data);

            Log::info('AttributeValueService: updated value for attribute', [
                'attribute_value_id' => $attributeValue->id,
                'changed_columns' => $attributeValue->getChanges()
            ]);

            return $attributeValue;
        } catch (\Throwable $e) {
            Log::error('AttributeValueService: failed updating value for attribute', [
                'attribute_value_id' => $attributeValue->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }

    public function destroy(AttributeValue $attributeValue): void
    {
        $attributeValueId = $attributeValue->id;
        Log::info("AttributeValueService: deleting value for attribute", [
            'attribute_value_id' => $attributeValueId
        ]);

        try {
            $deleted = AttributeValue::whereKey($attributeValueId)->delete();

            Log::info("AttributeValueService: deleted value for attribute", [
                'attribute_value_id' => $attributeValueId,
                'deleted_rows' => $deleted
            ]);
        } catch (\Throwable $e) {
            Log::error('AttributeValueService: failed deleting value for attribute', [
                'attribute_value_id' => $attributeValueId,
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }
}
