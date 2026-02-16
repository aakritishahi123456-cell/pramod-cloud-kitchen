<?php

namespace App\Domain\Orders;

use App\Domain\Orders\Order;
use App\Domain\Orders\OrderItem;
use App\Domain\Orders\OrderStatusLog;
use App\Events\OrderPlaced;
use App\Domain\Cart\CartService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrderService
{
    public function __construct(
        protected CartService $cartService
    ) {}

    /**
     * Place a new order with transaction safety and event dispatching.
     */
    public function placeOrder(User $user, string $address, ?string $deliveryInstructions = null): Order
    {
        $cart = $this->cartService->getCart();
        
        // Eager load menu items to prevent N+1 queries
        $cartItems = $cart->items()->with('menuItem')->get();

        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Your basket is empty.']);
        }

        // Validate items are still available
        foreach ($cartItems as $cartItem) {
            if (!$cartItem->menuItem->is_available) {
                throw ValidationException::withMessages([
                    'menu' => "Sorry, {$cartItem->menuItem->name} is no longer available."
                ]);
            }
        }

        return DB::transaction(function () use ($user, $cartItems, $address, $deliveryInstructions) {
            $subtotal = $cartItems->sum(fn($i) => $i->quantity * $i->price_snapshot);
            $deliveryFee = 30; // Hyperlocal standard fee
            $total = $subtotal + $deliveryFee;

            // 1. Create Order record (Status defaults to 'pending' via DB)
            $order = Order::create([
                'user_id' => $user->id,
                'kitchen_id' => $cartItems->first()->menuItem->kitchen_id,
                'total_amount' => $total,
                'delivery_address' => $address,
                'delivery_instructions' => $deliveryInstructions,
                'status' => 'pending',
                'payment_method' => 'cod',
            ]);

            // 2. Create Order Items using snapshots to match user schema 'price'
            foreach ($cartItems as $item) {
                $order->items()->create([
                    'menu_item_id' => $item->menu_item_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price_snapshot, // Maps price_snapshot to 'price' column
                ]);
            }

            // 3. Clear the user's cart
            $this->cartService->clear();

            // 4. Trigger the lifecycle event after successful commit
            // Listeners will handle notifications (Email/WhatsApp) and Rider Assignment
            event(new OrderPlaced($order, [
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
            ]));

            Log::info("OrderPlaced: ID #{$order->id} for User #{$user->id}");

            return $order;
        });
    }

    /**
     * Get order with full details for tracking
     */
    public function getOrderWithDetails(int $orderId, User $user): Order
    {
        $order = Order::with(['items.menuItem', 'statusLogs.actor', 'rider'])
            ->where('id', $orderId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return $order;
    }

    /**
     * Get user's order history
     */
    public function getUserOrders(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return Order::with(['items.menuItem', 'statusLogs.actor', 'rider'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }

    /**
     * Update order status with validation
     */
    public function updateStatus(Order $order, string $status, ?string $reason = null, ?int $actorId = null): Order
    {
        return app(OrderStateService::class)->transition($order, $status, $reason, $actorId);
    }

    /**
     * Calculate order total with delivery fee
     */
    public function calculateOrderTotal(Order $order): float
    {
        $subtotal = $order->items->sum(fn($item) => $item->quantity * $item->price);
        $deliveryFee = 30; // Standard delivery fee
        
        return $subtotal + $deliveryFee;
    }
}