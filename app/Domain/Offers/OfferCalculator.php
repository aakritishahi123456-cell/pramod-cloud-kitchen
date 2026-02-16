<?php

namespace App\Domain\Offers;

use App\Models\MenuItem;

class OfferCalculator
{
    /**
     * Calculate the effective price for a menu item after applying active offers.
     */
    public function calculateEffectivePrice(MenuItem $menuItem): float
    {
        $basePrice = (float) $menuItem->price;
        
        if (!$menuItem->is_available) {
            return $basePrice;
        }

        $currentOffer = $menuItem->currentOffer;
        
        if (!$currentOffer || !$currentOffer->is_active) {
            return $basePrice;
        }

        return $currentOffer->getDiscountedPrice($basePrice);
    }

    /**
     * Calculate the total discount amount for a menu item.
     */
    public function calculateDiscountAmount(MenuItem $menuItem): float
    {
        $basePrice = (float) $menuItem->price;
        $effectivePrice = $this->calculateEffectivePrice($menuItem);
        
        return max(0, $basePrice - $effectivePrice);
    }

    /**
     * Check if a menu item has any active discount.
     */
    public function hasActiveDiscount(MenuItem $menuItem): bool
    {
        return $this->calculateDiscountAmount($menuItem) > 0;
    }

    /**
     * Get the discount percentage for display purposes.
     */
    public function getDiscountPercentage(MenuItem $menuItem): ?float
    {
        $currentOffer = $menuItem->currentOffer;
        
        if (!$currentOffer || !$currentOffer->is_active || $currentOffer->discount_type !== 'percent') {
            return null;
        }

        return (float) $currentOffer->discount_value;
    }

    /**
     * Calculate subtotal for multiple cart items with offers applied.
     */
    public function calculateSubtotal(array $cartItems): float
    {
        $subtotal = 0.0;
        
        foreach ($cartItems as $item) {
            $menuItem = $item['menu_item'];
            $quantity = $item['quantity'];
            $effectivePrice = $this->calculateEffectivePrice($menuItem);
            $subtotal += $effectivePrice * $quantity;
        }
        
        return $subtotal;
    }
}
