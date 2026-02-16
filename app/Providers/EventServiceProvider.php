<?php

namespace App\Providers;

use App\Events\OrderPlaced;
use App\Events\RiderAssigned;
use App\Events\OrderCompleted;
use App\Events\OrderStatusUpdated;
use App\Listeners\SendOrderEmail;
use App\Listeners\SendWhatsAppNotification;
use App\Listeners\NotifyAdmin;
use App\Listeners\UpdateDailyAnalytics;
use App\Listeners\ScheduleRiderAssignment;
use App\Listeners\NotifyCustomerOnAssignment;
use App\Listeners\ProcessPostCompletionTasks;
use App\Listeners\SendOrderNotifications;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        OrderPlaced::class => [
            SendOrderEmail::class,
            SendWhatsAppNotification::class,
            NotifyAdmin::class,
            UpdateDailyAnalytics::class,
        ],
        RiderAssigned::class => [
            NotifyCustomerOnAssignment::class,
        ],
        OrderStatusUpdated::class => [
            // Future status-specific notification logic
        ],
        OrderCompleted::class => [
            ProcessPostCompletionTasks::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}