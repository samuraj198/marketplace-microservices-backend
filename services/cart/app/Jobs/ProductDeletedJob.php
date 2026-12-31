<?php

namespace App\Jobs;

use App\Models\CartItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProductDeletedJob implements ShouldQueue
{
    use Queueable;
    public function __construct(private $productId)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("ProductDeletedJob: started", [
            'product_id' => $this->productId,
        ]);
        try {
            $deleted = CartItem::where('product_id', $this->productId)->delete();
            Log::info("ProductDeletedJob: success", [
                'product_id' => $this->productId,
                'deleted_rows' => $deleted,
            ]);
        } catch (\Throwable $e) {
            Log::error("ProductDeletedJob: failed", [
                'product_id' => $this->productId,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }
}
