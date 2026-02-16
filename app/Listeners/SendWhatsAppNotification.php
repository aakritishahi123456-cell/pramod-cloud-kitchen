<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\SendWhatsAppNotificationJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendWhatsAppNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct(
        public int $delay = 10 // 10 seconds delay
    ) {}

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        try {
            // Only send WhatsApp if user has phone number
            if (!$event->order->user->phone) {
                Log::info('Skipping WhatsApp notification - no phone number', [
                    'order_id' => $event->order->id,
                    'user_id' => $event->order->user_id
                ]);
                return;
            }

            // Dispatch WhatsApp job with delay
            SendWhatsAppNotificationJob::dispatch(
                $event->order->user,
                'order_placed',
                [
                    'order_id' => $event->order->id,
                    'total_amount' => $event->order->total_amount,
                    'customer_name' => $event->order->user->name,
                ]
            )->delay(now()->addSeconds($this->delay));

            Log::info('WhatsApp notification job dispatched', [
                'order_id' => $event->order->id,
                'user_id' => $event->order->user_id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch WhatsApp notification job', [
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
        Log::error('WhatsApp notification listener failed', [
            'order_id' => $event->order->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
