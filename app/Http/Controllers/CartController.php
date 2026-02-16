<?php

namespace App\Http\Controllers;

use App\Domain\Cart\CartService;
use App\Domain\Offers\OfferCalculator;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OfferCalculator $offerCalculator
    ) {}

    /**
     * Add item to cart
     */
    public function addItem(AddToCartRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            
            $this->cartService->addItem(
                menuItemId: $validated['menu_item_id'],
                quantity: $validated['quantity']
            );

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart!',
                'cart_count' => $this->cartService->getCount()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Update cart item quantity
     */
    public function updateItem(UpdateCartItemRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            
            $this->cartService->updateQuantity(
                cartItemId: $validated['cart_item_id'],
                quantity: $validated['quantity']
            );

            $cart = $this->cartService->getCart();

            return response()->json([
                'success' => true,
                'cart_total' => $cart->total,
                'cart_count' => $this->cartService->getCount()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get cart summary with server-side calculation
     */
    public function summary(): JsonResponse
    {
        $cart = $this->cartService->getCart();
        
        // Recalculate subtotal server-side to prevent tampering
        $serverSubtotal = 0.0;
        foreach ($cart->items as $item) {
            $serverSubtotal += $item->quantity * $item->price_snapshot;
        }
        
        $deliveryFee = 30;
        $serverTotal = $serverSubtotal + $deliveryFee;
        
        return response()->json([
            'items_count' => $this->cartService->getCount(),
            'subtotal' => $serverSubtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $serverTotal
        ]);
    }

    /**
     * Clear cart
     */
    public function clear(): JsonResponse
    {
        $this->cartService->clear();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared'
        ]);
    }
}
