<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class CategoryService
{
    public function getAll(): Collection
    {
        return Category::all();
    }

    public function getPopular(int $limit): Collection
    {
        return Category::limit($limit)->get();
    }

    public function store(array $data): Category
    {
        Log::info("CategoryService: creating category", [
            'name' => $data['name'],
        ]);

        try {
            $category = Category::create($data);

            Log::info("CategoryService: created category", [
                'category_id' => $category->id,
            ]);

            return $category;
        } catch (\Throwable $e) {
            Log::error("CategoryService: creating category failed", [
                'name' => $data['name'],
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }

    public function update(Category $category, array $data): Category
    {
        Log::info("CategoryService: updating category", [
            'category_id' => $category->id
        ]);

        try {
            $category->update($data);

            Log::info("CategoryService: updated category", [
                'category_id' => $category->id,
                'changed_columns' => $category->getChanges()
            ]);

            return $category;
        } catch (\Throwable $e) {
            Log::error("CategoryService: updating category failed", [
                'category_id' => $category->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }

    }

    public function getAttributes(Category $category)
    {
        return $category->attributes()->with('values')->get();
    }

    public function destroy(Category $category): void
    {
        $categoryId = $category->id;

        Log::info("CategoryService: deleting category", [
            'category_id' => $categoryId,
        ]);

        try {
            $deleted = Category::whereKey($categoryId)->delete();

            Log::info("CategoryService: deleted category", [
                'category_id' => $categoryId,
                'deleted_rows' => $deleted
            ]);
        } catch (\Throwable $e) {
            Log::error("CategoryService: deleting category failed", [
                'category_id' => $categoryId,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }
}
