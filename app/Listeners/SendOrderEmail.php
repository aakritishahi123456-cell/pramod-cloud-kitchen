<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\SendOrderEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderEmail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct(
        public int $delay = 5 // 5 seconds delay
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        try {
            // Dispatch email job with delay for better UX
            SendOrderEmailJob::dispatch($event->order)
                ->delay(now()->addSeconds($this->delay));
                
            Log::info('Order email job dispatched', [
                'order_id' => $event->order->id,
                'user_id' => $event->order->user_id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch order email job', [
                'order_id' => $event->order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(OrderPlaced $event, \Throwable $exception): void
    {
        Log::error('Order email listener failed', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
