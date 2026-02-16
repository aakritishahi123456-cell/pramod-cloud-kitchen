<?php

namespace App\Repositories;

use App\Domain\Orders\Order;
use App\Domain\Orders\OrderItem;
use App\Domain\Cart\Cart;
use App\Domain\Cart\CartItem;
use App\Domain\Riders\RiderProfile;
use App\Domain\Offers\Offer;
use App\Domain\Reviews\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository
{
    /**
     * Find order by ID with relationships
     */
    public function findByIdWithDetails(int $orderId): ?Order
    {
        return Order::with(['items.menuItem', 'statusLogs.actor', 'rider'])
            ->find($orderId);
    }

    /**
     * Get orders for a specific user
     */
    public function findByUser(int $userId): Collection
    {
        return Order::with(['items.menuItem'])
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    /**
     * Create order with items
     */
    public function create(array $orderData, array $items): Order
    {
        $order = Order::create($orderData);
        
        foreach ($items as $itemData) {
            $order->items()->create($itemData);
        }
        
        return $order;
    }

    /**
     * Update order status
     */
    public function updateStatus(int $orderId, string $status): bool
    {
        return Order::where('id', $orderId)->update(['status' => $status]);
    }

    /**
     * Get pending orders for rider assignment
     */
    public function getPendingOrders(): Collection
    {
        return Order::where('status', 'pending')
            ->with(['items.menuItem'])
            ->oldest()
            ->get();
    }
}
