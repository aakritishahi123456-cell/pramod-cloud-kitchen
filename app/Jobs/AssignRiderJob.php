<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\RiderAssignmentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AssignRiderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     * We allow significant retries because riders might become available 
     * as they finish other deliveries.
     */
    public $tries = 20;

    /**
     * Exponential backoff strategy: 30s, 1m, 2m, 5m, 10m...
     */
    public $backoff = [30, 60, 120, 300, 600];

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected Order $order
    ) {}

    /**
     * Execute the job.
     */
    public function handle(RiderAssignmentService $service): void
    {
        // 1. Refresh order to check current database status
        $this->order->refresh();

        // 2. Only attempt if still pending
        if ($this->order->status !== 'pending') {
            Log::info("AssignRiderJob: Order #{$this->order->id} status changed to '{$this->order->status}'. Skipping.");
            return;
        }

        Log::info("AssignRiderJob: Attempting to match a rider for Order #{$this->order->id}");

        // 3. Delegate to Service Layer
        $rider = $service->autoAssign($this->order);

        // 4. Handle "No Rider" case
        if (!$rider) {
            Log::warning("AssignRiderJob: No riders found for Order #{$this->order->id}. Re-queueing.");
            
            // This leaves the order in 'pending' status.
            // Job will retry based on $backoff and $tries.
            $this->release(60); 
        } else {
            Log::info("AssignRiderJob: Successfully assigned Rider #{$rider->id} to Order #{$this->order->id}");
        }
    }
}