<?php

namespace App\Http\Controllers;

use App\Domain\Offers\OfferCalculator;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PricingController extends Controller
{
    public function __construct(
        private OfferCalculator $offerCalculator
    ) {}

    /**
     * Get effective price for a menu item
     */
    public function getEffectivePrice(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'menu_item_id' => 'required|integer|exists:menu_items,id'
        ]);

        $menuItem = MenuItem::with('currentOffer')->findOrFail($validated['menu_item_id']);
        
        $effectivePrice = $this->offerCalculator->calculateEffectivePrice($menuItem);
        $discountAmount = $this->offerCalculator->calculateDiscountAmount($menuItem);
        $hasDiscount = $this->offerCalculator->hasActiveDiscount($menuItem);
        $discountPercentage = $this->offerCalculator->getDiscountPercentage($menuItem);

        return response()->json([
            'base_price' => (float) $menuItem->price,
            'effective_price' => $effectivePrice,
            'discount_amount' => $discountAmount,
            'has_discount' => $hasDiscount,
            'discount_percentage' => $discountPercentage,
            'formatted_base_price' => 'Rs. ' . number_format($menuItem->price),
            'formatted_effective_price' => 'Rs. ' . number_format($effectivePrice),
        ]);
    }

    /**
     * Calculate cart subtotal with offers
     */
    public function calculateCartSubtotal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.menu_item_id' => 'required|integer|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        $cartItems = [];
        foreach ($validated['items'] as $item) {
            $menuItem = MenuItem::with('currentOffer')->findOrFail($item['menu_item_id']);
            $cartItems[] = [
                'menu_item' => $menuItem,
                'quantity' => $item['quantity']
            ];
        }

        $subtotal = $this->offerCalculator->calculateSubtotal($cartItems);

        return response()->json([
            'subtotal' => $subtotal,
            'formatted_subtotal' => 'Rs. ' . number_format($subtotal),
            'item_count' => array_sum(array_column($validated['items'], 'quantity'))
        ]);
    }
}
