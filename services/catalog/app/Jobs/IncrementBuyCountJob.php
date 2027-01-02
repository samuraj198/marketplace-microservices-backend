<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class IncrementBuyCountJob implements ShouldQueue
{
    use Queueable;
    public function __construct(private array $productsData)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("IncrementBuyCountJob: started", [
            'products_count' => count($this->productsData)
        ]);
        $failedIds = [];
        try {
            foreach ($this->productsData as $item) {
                $updated = Product::where('id', $item['product_id'])->increment('buy_count', $item['quantity']);

                if ($updated === 0) {
                    $failedIds[] = $item['product_id'];
                }
            }

            if (!empty($failedIds)) {
                Log::warning("IncrementBuyCountJob: some products not found", [
                    'product_ids' => $failedIds
                ]);
            }


            Log::info("IncrementBuyCountJob: success", [
                'products_count' => count($this->productsData),
                'products_success' => count($this->productsData) - count($failedIds),
                'products_failed' => count($failedIds)
            ]);
        } catch (\Throwable $e) {
            Log::error("IncrementBuyCountJob: failed", [
                'products_count' => count($this->productsData),
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }
}
