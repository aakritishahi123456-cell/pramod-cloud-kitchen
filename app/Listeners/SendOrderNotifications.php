<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\NewOrderAdminNotification;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderNotifications implements ShouldQueue
{
    public function __construct(protected WhatsAppService $whatsapp) {}

    public function handle(OrderPlaced $event): void
    {
        // 1. Send Email to order@sarthakweb.com
        Mail::to('order@sarthakweb.com')->send(new NewOrderAdminNotification($event->order));

        // 2. Send WhatsApp Notification
        $this->whatsapp->sendOrderNotification($event->order);
    }
}