<?php

namespace App\Listeners;

use App\Events\RiderAssigned;
use App\Jobs\SendNotificationJob;

class NotifyCustomerOnAssignment
{
    public function handle(RiderAssigned $event): void
    {
        $message = "Chef has finished! Your rider {$event->rider->name} is on the way to deliver your order #{$event->order->id}.";
        
        SendNotificationJob::dispatch(
            $event->order->user, 
            $message
        )->onQueue('notifications');
    }
}
