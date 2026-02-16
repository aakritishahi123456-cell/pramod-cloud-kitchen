<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\UpdateDailyAnalyticsJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class UpdateDailyAnalytics implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct(
        public int $delay = 30 // 30 seconds delay
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        try {
            // Dispatch analytics update job
            UpdateDailyAnalyticsJob::dispatch(
                $event->order->created_at->toDateString()
            )->delay(now()->addSeconds($this->delay));

            Log::info('Analytics update job dispatched', [
                'order_id' => $event->order->id,
                'date' => $event->order->created_at->toDateString()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch analytics update job', [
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
        Log::error('Analytics update listener failed', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
