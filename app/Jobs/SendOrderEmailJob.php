<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderEmailJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private $order,
        private int $tries = 3,
        private int $backoff = [10, 30, 60] // seconds
    ) {}

    /**
     * Execute the job.
     */
    public function handle(Mailer $mailer): void
    {
        try {
            $email = new OrderConfirmationEmail($this->order);
            
            Mail::to($this->order->user->email)
                ->cc(['admin@pramodkitchen.com', 'orders@pramodkitchen.com'])
                ->send($email);

            Log::info('Order confirmation email sent successfully', [
                'order_id' => $this->order->id,
                'user_id' => $this->order->user_id,
                'email' => $this->order->user->email
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e; // Re-throw to trigger failed job mechanism
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Order email job failed permanently', [
            'order_id' => $this->order->id,
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Send notification to admin about email failure
        $this->notifyAdminAboutFailure($exception);
    }

    /**
     * Calculate the number of seconds to wait before retrying.
     */
    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(5);
    }

    /**
     * Notify admin about email failure
     */
    private function notifyAdminAboutFailure(\Throwable $exception): void
    {
        try {
            Mail::raw(
                "Order email failed for Order #{$this->order->id}\n\nError: {$exception->getMessage()}",
                function ($message) {
                    $message->to('admin@pramodkitchen.com')
                           ->subject('Order Email System Failure');
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to notify admin about email failure', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
