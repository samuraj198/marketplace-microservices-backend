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
        CartItem::where('product_id', $this->productId)->delete();
        Log::info("Удаленный из каталога товар убран из корзины.");
    }
}
