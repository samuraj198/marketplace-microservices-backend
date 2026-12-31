<?php

namespace App\Services;

use App\Models\Attribute;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class AttributeService
{
    public function getAll(): Collection
    {
        return Attribute::with('values')->get();
    }

    public function getForCategory(Category $category): Collection
    {
        return $category->attributes()->with('values')->get();
    }

    public function store(array $data): Attribute
    {
        Log::info("AttributeService: creating attribute", [
            'name' => $data['name'],
        ]);
        try {
            $attribute = Attribute::create($data);

            Log::info("AttributeService: attribute created", [
                'attribute_id' => $attribute->id,
            ]);

            return $attribute;
        } catch (\Throwable $e) {
            Log::error("AttributeService: attribute creation failed", [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }

    public function syncAttributes(Category $category, array $data): void
    {
        Log::info("AttributeService: syncing attributes", [
            'category_id' => $category->id,
            'attributes' => $data,
        ]);

        try {
            $category->attributes()->sync($data ?? []);

            Log::info("AttributeService: attributes synced", [
                'category_id' => $category->id
            ]);
        } catch (\Throwable $e) {
            Log::error("AttributeService: syncing attributes error", [
                'category_id' => $category->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }

    }

    public function update(Attribute $attribute, array $data): Attribute
    {
        Log::info("AttributeService: updating attribute", [
            'attribute_id' => $attribute->id
        ]);
        try {
            $attribute->update($data);

            Log::info("AttributeService: attribute updated", [
                'attribute_id' => $attribute->id,
                'changed_columns' => $attribute->getChanges()
            ]);

            return $attribute;
        } catch (\Throwable $e) {
            Log::error("AttributeService: attribute update failed", [
                'attribute_id' => $attribute->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }

    public function destroy(Attribute $attribute): void
    {
        $attributeId = $attribute->id;
        Log::info("AttributeService: deleting attribute", [
            'attribute_id' => $attributeId,
        ]);
        try {
            $attribute->delete();

            Log::info("AttributeService: attribute deleted", [
                'attribute_id' => $attributeId,
            ]);
        } catch (\Throwable $e) {
            Log::error("AttributeService: attribute deletion failed", [
                'attribute_id' => $attributeId,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }
}
