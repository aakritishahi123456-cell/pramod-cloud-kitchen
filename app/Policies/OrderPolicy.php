<?php

namespace App\Policies;

use App\Domain\Orders\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine if the user can view the list of orders.
     */
    public function viewAny(User $user): bool
    {
        return true; // Component-level scoping handles the actual records shown
    }

    /**
     * Determine if the user can view a specific order.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isRider()) {
            // Rider can view if it's assigned to them OR it's a pending order in their zone
            return $order->rider_id === $user->id || ($order->status === 'pending' && is_null($order->rider_id));
        }

        // Customers can only view their own orders
        return $order->user_id === $user->id;
    }

    /**
     * Determine if a rider can accept a specific pending order.
     */
    public function accept(User $user, Order $order): bool
    {
        return $user->isRider() 
            && $order->status === 'pending' 
            && is_null($order->rider_id);
    }

    /**
     * Determine if the user can update the status of an order.
     */
    public function updateStatus(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Riders can only update orders assigned to them that aren't finished
        return $user->isRider() 
            && $order->rider_id === $user->id 
            && !in_array($order->status, ['completed', 'cancelled']);
    }

    /**
     * Determine if a customer can cancel their own order.
     */
    public function cancel(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Customers can only cancel if it's theirs and still in 'pending' (not yet prep'd or assigned)
        return $user->isCustomer() 
            && $order->user_id === $user->id 
            && $order->status === 'pending';
    }

    /**
     * Determine if the user can manage the entire kitchen (Admin only).
     */
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}