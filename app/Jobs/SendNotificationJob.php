<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 5;

    /**
     * The backoff strategy for retries.
     */
    public $backoff = [10, 30, 60];

    public function __construct(
        protected User $user,
        protected string $message,
        protected string $channel = 'whatsapp'
    ) {}

    public function handle(): void
    {
        Log::info("NotificationJob: Sending {$this->channel} to User #{$this->user->id}");

        // Integration point for WhatsApp API or SMS Gateway
        // Example: Http::post('https://api.whatsapp.com/send', [...]);
        
        // Mocking success
        Log::debug("Message: {$this->message}");
    }
}
