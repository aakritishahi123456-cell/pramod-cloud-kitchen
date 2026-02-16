<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendWhatsAppNotificationJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private User $user,
        private string $type,
        private array $data = [],
        private int $tries = 3,
        private int $backoff = [15, 30, 60] // seconds
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $message = $this->buildMessage();
            $phoneNumber = $this->formatPhoneNumber($this->user->phone);

            $response = Http::timeout(30)->post(config('services.whatsapp.endpoint'), [
                'phone' => $phoneNumber,
                'message' => $message,
                'type' => $this->type,
            ]);

            if (!$response->successful()) {
                throw new \Exception('WhatsApp API request failed: ' . $response->body());
            }

            Log::info('WhatsApp notification sent successfully', [
                'user_id' => $this->user->id,
                'phone' => $phoneNumber,
                'type' => $this->type
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification', [
                'user_id' => $this->user->id,
                'phone' => $this->user->phone,
                'type' => $this->type,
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
        Log::error('WhatsApp notification job failed permanently', [
            'user_id' => $this->user->id,
            'type' => $this->type,
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }

    /**
     * Build the WhatsApp message based on type
     */
    private function buildMessage(): string
    {
        return match ($this->type) {
            'order_placed' => $this->buildOrderPlacedMessage(),
            'order_delivered' => $this->buildOrderDeliveredMessage(),
            'order_cancelled' => $this->buildOrderCancelledMessage(),
            default => 'Pramod Kitchen Notification',
        };
    }

    /**
     * Build order placed message
     */
    private function buildOrderPlacedMessage(): string
    {
        $orderId = $this->data['order_id'] ?? '';
        $total = $this->data['total_amount'] ?? 0;
        $customerName = $this->data['customer_name'] ?? 'Valued Customer';

        return "🍔 *Order Confirmed!*\n\n"
            . "Dear {$customerName},\n\n"
            . "Your order #{$orderId} has been received!\n\n"
            . "💰 Total: Rs. {$total}\n"
            . "📱 We'll notify you when your order is ready for delivery.\n\n"
            . "Thank you for choosing Pramod Kitchen! 🙏";
    }

    /**
     * Build order delivered message
     */
    private function buildOrderDeliveredMessage(): string
    {
        return "🎉 *Order Delivered!*\n\n"
            . "Your order has been successfully delivered.\n\n"
            . "Enjoy your meal! 🍽\n\n"
            . "Rate your experience: [Review Link]";
    }

    /**
     * Build order cancelled message
     */
    private function buildOrderCancelledMessage(): string
    {
        return "❌ *Order Cancelled*\n\n"
            . "Your order has been cancelled.\n\n"
            . "If you didn't request this cancellation, please contact us immediately.\n\n"
            . "📞 Customer Support: +977-XXXX-XXXX";
    }

    /**
     * Format phone number for WhatsApp API
     */
    private function formatPhoneNumber(?string $phone): string
    {
        if (!$phone) {
            throw new \Exception('Phone number is required for WhatsApp notifications');
        }

        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Ensure it starts with country code for Nepal
        if (!str_starts_with($phone, '977')) {
            $phone = '977' . $phone;
        }

        return $phone;
    }

    /**
     * Calculate the number of seconds to wait before retrying.
     */
    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(10);
    }
}
