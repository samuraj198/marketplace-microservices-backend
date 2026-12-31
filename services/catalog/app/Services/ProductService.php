<?php
declare(strict_types=1);

namespace App\Services;

use App\Jobs\ProductDeletedJob;
use App\Jobs\ProductUpdatedJob;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService
{
    public function getAll(array $data): LengthAwarePaginator
    {
        $query = Product::query();
        if (!empty($data['category_id'])) {
            $query->where('category_id', $data['category_id']);
        }
        if (!empty($data['name'])) {
            $query->where('name', 'like', '%' . $data['name'] . '%');
        }

        return $query->with([
            "category:id,name",
            "attributeValues.attribute:id,name,slug",
            "attributeValues.value:id,value",
        ])->paginate(18);
    }

    public function getNewest(int $limit): Collection
    {
        return Product::with([
            "category:id,name",
            "attributeValues.attribute:id,name,slug",
            "attributeValues.value:id,value",
        ])->orderByDesc('created_at')->limit($limit)->get();
    }

    public function store(array $data): Product
    {
        Log::info("ProductService: creating product", [
            'name' => $data['name'],
        ]);

        try {
            $product = DB::transaction(function () use ($data) {
                $product = Product::create($data);

                if (!empty($data['attributes'])) {
                    $product->attributeValues()->createMany(
                        array_map(fn($attr) => [
                            'attribute_id' => $attr['attribute_id'],
                            'value_id' => $attr['value_id']
                        ], $data['attributes'])
                    );
                }

                return $product;
            });

            Log::info("ProductService: created product", [
                'product_id' => $product->id,
            ]);

            return $product->load([
                "category:id,name",
                "attributeValues.attribute:id,name,slug",
                "attributeValues.value:id,value",
            ]);
        } catch (\Throwable $e) {
            Log::error("ProductService: creating product failed", [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }

    public function update(Product $product, array $data): Product
    {
        Log::info("ProductService: updating product", [
            'product_id' => $product->id
        ]);

        try {
            DB::transaction(function () use ($product, $data) {
                $product->update($data);

                if (array_key_exists('attributes', $data)) {
                    $product->attributeValues()->delete();

                    if (!empty($data['attributes'])) {
                        $product->attributeValues()->createMany(
                            array_map(fn($attr) => [
                                'attribute_id' => $attr['attribute_id'],
                                'value_id' => $attr['value_id']
                            ], $data['attributes'])
                        );
                    }
                }
            });

            if ($product->wasChanged(['name', 'img', 'price'])) {
                $productData = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'img' => $product->img,
                    'price' => $product->price
                ];
                dispatch(new ProductUpdatedJob($productData))
                    ->onConnection('rabbitmq')
                    ->onQueue('cart_queue');
            }

            Log::info("ProductService: updated product", [
                'product_id' => $product->id,
                'changed_columns' => $product->getChanges()
            ]);

            return $product->load([
                "category:id,name",
                "attributeValues.attribute:id,name,slug",
                "attributeValues.value:id,value",
            ]);
        } catch (\Throwable $e) {
            Log::error("ProductService: updating product failed", [
                'product_id' => $product->id,
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }

    public function delete(Product $product): void
    {
        $productId = $product->id;

        Log::info("ProductService: deleting product", [
            'product_id' => $productId
        ]);

        try {
            $deleted = Product::whereKey($productId)->delete();
            if ($deleted > 0) {
                dispatch(new ProductDeletedJob($productId))
                    ->onConnection('rabbitmq')
                    ->onQueue('cart_queue');
            }

            Log::info("ProductService: deleted product", [
                'product_id' => $productId,
                'deleted_rows' => $deleted
            ]);
        } catch (\Throwable $e) {
            Log::error("ProductService: deleted product failed", [
                'product_id' => $productId,
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }
}
