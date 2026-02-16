<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyAdminJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private string $type,
        private array $data = [],
        private int $tries = 3,
        private int $backoff = [10, 30, 60] // seconds
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            match ($this->type) {
                'new_order' => $this->notifyNewOrder(),
                'low_stock' => $this->notifyLowStock(),
                'system_error' => $this->notifySystemError(),
                default => Log::warning('Unknown admin notification type', ['type' => $this->type]),
            };

            Log::info('Admin notification sent successfully', [
                'type' => $this->type,
                'data' => $this->data
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification', [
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
        Log::error('Admin notification job failed permanently', [
            'type' => $this->type,
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Send fallback email notification
        $this->sendFallbackEmail($exception);
    }

    /**
     * Notify admin about new order
     */
    private function notifyNewOrder(): void
    {
        $orderId = $this->data['order_id'] ?? '';
        $customerName = $this->data['customer_name'] ?? 'Unknown';
        $customerEmail = $this->data['customer_email'] ?? 'unknown@example.com';
        $total = $this->data['total_amount'] ?? 0;
        $deliveryAddress = $this->data['delivery_address'] ?? 'Not provided';

        $emailContent = "🆕 *NEW ORDER ALERT*\n\n"
            . "Order #{$orderId}\n"
            . "Customer: {$customerName} ({$customerEmail})\n"
            . "Total: Rs. {$total}\n"
            . "Delivery: {$deliveryAddress}\n\n"
            . "Order Items:\n";

        foreach ($this->data['order_items'] ?? [] as $item) {
            $emailContent .= "- {$item['name']} x {$item['quantity']} (Rs. {$item['price']})\n";
        }

        Mail::raw($emailContent, function ($message) {
            $message->to('admin@pramodkitchen.com')
                   ->subject("🆕 New Order #{$orderId} - {$customerName}");
        });
    }

    /**
     * Notify admin about low stock
     */
    private function notifyLowStock(): void
    {
        $itemName = $this->data['item_name'] ?? 'Unknown Item';
        $currentStock = $this->data['current_stock'] ?? 0;
        $threshold = $this->data['threshold'] ?? 5;

        Mail::raw(
            "⚠️ *LOW STOCK ALERT*\n\n"
            . "Item: {$itemName}\n"
            . "Current Stock: {$currentStock}\n"
            . "Threshold: {$threshold}\n\n"
            . "Please restock this item soon.",
            function ($message) {
                $message->to('admin@pramodkitchen.com')
                       ->subject("⚠️ Low Stock: {$itemName}");
            }
        );
    }

    /**
     * Notify admin about system error
     */
    private function notifySystemError(): void
    {
        $error = $this->data['error'] ?? 'Unknown error';
        $context = $this->data['context'] ?? [];

        Mail::raw(
            "🚨 *SYSTEM ERROR*\n\n"
            . "Error: {$error}\n"
            . "Context: " . json_encode($context, JSON_PRETTY_PRINT) . "\n\n"
            . "Please investigate this issue immediately.",
            function ($message) {
                $message->to('admin@pramodkitchen.com')
                       ->subject("🚨 System Error Alert");
            }
        );
    }

    /**
     * Send fallback email on job failure
     */
    private function sendFallbackEmail(\Throwable $exception): void
    {
        try {
            Mail::raw(
                "❌ *JOB FAILURE ALERT*\n\n"
                . "Job Type: {$this->type}\n"
                . "Error: {$exception->getMessage()}\n"
                . "Attempts: {$this->attempts()}\n\n"
                . "Please check the queue system immediately.",
                function ($message) {
                    $message->to('admin@pramodkitchen.com')
                           ->subject("❌ Job Failure: {$this->type}");
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to send fallback email for admin notification', [
                'type' => $this->type,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Calculate the number of seconds to wait before retrying.
     */
    public function retryUntil(): \DateTime
    {
        return now()->addMinutes(5);
    }
}
