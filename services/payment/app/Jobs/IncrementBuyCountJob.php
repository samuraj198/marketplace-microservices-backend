<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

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
        //
    }
}
