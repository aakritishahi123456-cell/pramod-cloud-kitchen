<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\NotifyAdminJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyAdmin implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct(
        public int $delay = 15 // 15 seconds delay
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        try {
            // Dispatch admin notification job
            NotifyAdminJob::dispatch(
                'new_order',
                [
                    'order_id' => $event->order->id,
                    'customer_name' => $event->order->user->name,
                    'customer_email' => $event->order->user->email,
                    'total_amount' => $event->order->total_amount,
                    'delivery_address' => $event->order->delivery_address,
                    'order_items' => $event->order->items->map(function ($item) {
                        return [
                            'name' => $item->menuItem->name,
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                        ];
                    })->toArray(),
                ]
            )->delay(now()->addSeconds($this->delay));

            Log::info('Admin notification job dispatched', [
                'order_id' => $event->order->id,
                'user_id' => $event->order->user_id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch admin notification job', [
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
        Log::error('Admin notification listener failed', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
