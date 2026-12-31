<?php

namespace App\Jobs;

use App\Models\CartItem;
use App\Services\CartItemService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class OrderPaidJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private int $userId)
    {}

    /**
     * Execute the job.
     */
    public function handle(CartItemService $cartItemService): void
    {
        Log::info("OrderPaidJob: started", [
            'user_id' => $this->userId,
        ]);
        try {
            $cartItemService->clear($this->userId);
            Log::info("OrderPaidJob: success", [
                'user_id' => $this->userId,
            ]);
        } catch (\Throwable $e) {
            Log::error("OrderPaidJob: failed", [
                'user_id' => $this->userId,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }
    }
}
