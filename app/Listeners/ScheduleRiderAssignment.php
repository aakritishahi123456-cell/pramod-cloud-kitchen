<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\AssignRiderJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class ScheduleRiderAssignment
{
    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        // Dispatch the job to the 'logistics' queue for processing.
        // This keeps the customer's web request fast.
        AssignRiderJob::dispatch($event->order)->onQueue('logistics');
    }
}