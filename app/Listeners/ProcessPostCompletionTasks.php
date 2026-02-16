<?php

namespace App\Listeners;

use App\Events\OrderCompleted;
use App\Jobs\SendNotificationJob;

class ProcessPostCompletionTasks
{
    public function handle(OrderCompleted $event): void
    {
        // 1. Send "Thank You" notification
        SendNotificationJob::dispatch(
            $event->order->user,
            "Hope you enjoyed your meal! Don't forget to rate us on the app."
        )->onQueue('notifications')->delay(now()->addMinutes(15));

        // 2. Mark rider as available again (Logic from RiderAssignmentService)
        if ($event->order->rider && $event->order->rider->riderProfile) {
            $event->order->rider->riderProfile->update(['is_available' => true]);
        }
    }
}
