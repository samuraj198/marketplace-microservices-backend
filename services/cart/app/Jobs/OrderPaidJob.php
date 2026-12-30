<?php

namespace App\Jobs;

use App\Models\CartItem;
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
    public function handle(): void
    {
        CartItem::where('user_id', $this->userId)->delete();
        Log::info("Заказ оплачен. Корзина пользователя с id $this->userId очищена.");
    }
}
