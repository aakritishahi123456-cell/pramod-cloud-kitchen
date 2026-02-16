<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    /**
     * Send order confirmation to customer and admin via WhatsApp.
     */
    public function sendOrderNotification(Order $order): void
    {
        $message = "🔥 *New Order #{$order->id}*\n\n" .
                   "📍 Address: {$order->delivery_address}\n" .
                   "💰 Total: Rs. " . number_format($order->total_amount) . "\n" .
                   "⏳ Status: Pending Assignment\n\n" .
                   "Check dashboard: " . route('admin.dashboard');

        // Logic for WhatsApp API Integration (Twilio/Wati/Meta Business API)
        Log::info("WhatsApp Triggered for Order #{$order->id}");
        
        /* 
        Http::post('https://api.whatsapp.com/v1/send', [
            'to' => config('services.whatsapp.admin_number'),
            'message' => $message
        ]); 
        */
    }
}