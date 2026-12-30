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
        CartItem::where('product_id', $this->productData['product_id'])
            ->update($this->productData);
        Log::info("В каталоге обновили данные товара с id $this->productData['product_id'].
        Данные в корзине обновлены.");
    }
}
