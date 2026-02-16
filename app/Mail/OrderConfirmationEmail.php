<?php

namespace App\Mail;

use App\Domain\Orders\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        private Order $order
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): \Illuminate\Mail\Envelope
    {
        return new \Illuminate\Mail\Envelope(
            to: [$this->order->user->email],
            subject: "Order Confirmation #{$this->order->id} - Pramod Kitchen",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): \Illuminate\Mail\Content
    {
        return new \Illuminate\Mail\Content(
            view: 'emails.order-confirmation',
            with: [
                'order' => $this->order,
                'user' => $this->order->user,
                'items' => $this->order->items,
                'total' => $this->order->total_amount,
                'deliveryAddress' => $this->order->delivery_address,
                'deliveryInstructions' => $this->order->delivery_instructions,
                'orderDate' => $this->order->created_at->format('M d, Y H:i A'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
