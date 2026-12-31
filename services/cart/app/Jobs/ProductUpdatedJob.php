<?php

namespace App\Jobs;

use App\Models\CartItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProductUpdatedJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private array $productData)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("ProductUpdatedJob: started", [
            'product_id' => $this->productData['product_id'],
            'fields' => array_keys($this->productData),
        ]);
        try {
            $updated = CartItem::where('product_id', $this->productData['product_id'])
                ->update($this->productData);
            Log::info("ProductUpdatedJob: success", [
                'product_id' => $this->productData['product_id'],
                'updated_rows' => $updated
            ]);
        } catch (\Throwable $e) {
            Log::error("ProductUpdatedJob: failed", [
                'product_id' => $this->productData['product_id'],
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }
}
