<?php

namespace App\Repositories;

use App\Domain\Cart\Cart;
use App\Domain\Cart\CartItem;
use Illuminate\Database\Eloquent\Collection;

class CartRepository
{
    /**
     * Find cart by user ID
     */
    public function findByUser(int $userId): ?Cart
    {
        return Cart::with(['items.menuItem'])->where('user_id', $userId)->first();
    }

    /**
     * Find cart by session ID
     */
    public function findBySession(string $sessionId): ?Cart
    {
        return Cart::with(['items.menuItem'])->where('session_id', $sessionId)->first();
    }

    /**
     * Create or find cart for user
     */
    public function firstOrCreateForUser(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    /**
     * Create or find cart for session
     */
    public function firstOrCreateForSession(string $sessionId): Cart
    {
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    /**
     * Get cart items
     */
    public function getCartItems(int $cartId): Collection
    {
        return CartItem::with('menuItem')
            ->where('cart_id', $cartId)
            ->get();
    }

    /**
     * Update cart item quantity
     */
    public function updateItemQuantity(int $cartItemId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return CartItem::where('id', $cartItemId)->delete();
        }

        return CartItem::where('id', $cartItemId)
            ->update(['quantity' => $quantity]);
    }

    /**
     * Clear cart items
     */
    public function clearCart(int $cartId): int
    {
        return CartItem::where('cart_id', $cartId)->delete();
    }

    /**
     * Delete cart
     */
    public function deleteCart(int $cartId): bool
    {
        return Cart::where('id', $cartId)->delete();
    }
}
