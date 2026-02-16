
<?php

namespace App\Domain\Cart;

use App\Domain\Cart\Cart;
use App\Domain\Cart\CartItem;
use App\Domain\Offers\OfferCalculator;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function __construct(
        private OfferCalculator $offerCalculator
    ) {}
    /**
     * Retrieve the active cart for the current user or session.
     */
    public function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::with(['items.menuItem'])
                ->firstOrCreate(['user_id' => Auth::id()]);
        }

        return Cart::with(['items.menuItem'])
            ->firstOrCreate(['session_id' => Session::getId()]);
    }

    /**
     * Add a dish to the cart.
     */
    public function addItem(int $menuItemId, int $quantity = 1): void
    {
        $menuItem = MenuItem::with('currentOffer')->findOrFail($menuItemId);

        if (!$menuItem->is_available) {
            throw new \Exception("The dish '{$menuItem->name}' is currently unavailable.");
        }

        $cart = $this->getCart();
        
        // snapshot the current effective price (including active offers)
        $snapshotPrice = $this->offerCalculator->calculateEffectivePrice($menuItem);

        DB::transaction(function () use ($cart, $menuItem, $quantity, $snapshotPrice) {
            $item = $cart->items()->where('menu_item_id', $menuItem->id)->first();

            if ($item) {
                // If price has changed (offer expired or started), we update to the new snapshot
                $item->update([
                    'quantity' => $item->quantity + $quantity,
                    'price_snapshot' => $snapshotPrice
                ]);
            } else {
                $cart->items()->create([
                    'menu_item_id' => $menuItem->id,
                    'quantity' => $quantity,
                    'price_snapshot' => $snapshotPrice,
                ]);
            }
        });
    }

    /**
     * Set a specific quantity for a cart item.
     */
    public function updateQuantity(int $cartItemId, int $quantity): void
    {
        $cart = $this->getCart();
        $item = $cart->items()->where('id', $cartItemId)->firstOrFail();

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }
    }

    /**
     * Merge items from a guest session cart into an authenticated user's cart.
     */
    public function mergeGuestCart(string $oldSessionId, int $userId): void
    {
        DB::transaction(function () use ($oldSessionId, $userId) {
            $guestCart = Cart::with('items')->where('session_id', $oldSessionId)->first();
            if (!$guestCart) return;

            $userCart = Cart::firstOrCreate(['user_id' => $userId]);

            foreach ($guestCart->items as $guestItem) {
                $existingItem = $userCart->items()
                    ->where('menu_item_id', $guestItem->menu_item_id)
                    ->first();

                if ($existingItem) {
                    // Update to the latest snapshot when merging
                    $existingItem->update([
                        'quantity' => $existingItem->quantity + $guestItem->quantity,
                        'price_snapshot' => $guestItem->price_snapshot
                    ]);
                    $guestItem->delete();
                } else {
                    $guestItem->update(['cart_id' => $userCart->id]);
                }
            }

            $guestCart->delete();
        });
    }

    /**
     * Clear all items from the current cart.
     */
    public function clear(): void
    {
        $this->getCart()->items()->delete();
    }

    /**
     * Get item count for badge.
     */
    public function getCount(): int
    {
        return $this->getCart()->items()->sum('quantity');
    }
}
