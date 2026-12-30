<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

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
        //
    }
}
