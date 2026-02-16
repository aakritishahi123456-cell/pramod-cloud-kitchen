<?php

namespace App\Livewire;

use App\Domain\Cart\CartService;
use Livewire\Component;
use Livewire\Attributes\On;

class CartPanel extends Component
{
    /**
     * Global event listener to refresh the panel.
     */
    #[On('cart-updated')]
    public function refresh() {}

    public function increment($itemId)
    {
        try {
            $cart = app(CartService::class)->getCart();
            $item = $cart->items()->find($itemId);
            
            if ($item) {
                app(CartService::class)->updateQuantity($itemId, $item->quantity + 1);
                $this->dispatch('cart-count-updated');
                $this->dispatch('notify', message: 'Item updated!');
            }
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function decrement($itemId)
    {
        try {
            $cart = app(CartService::class)->getCart();
            $item = $cart->items()->find($itemId);

            if ($item) {
                app(CartService::class)->updateQuantity($itemId, $item->quantity - 1);
                $this->dispatch('cart-count-updated');
                $this->dispatch('notify', message: 'Item updated!');
            }
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function removeItem($itemId)
    {
        try {
            app(CartService::class)->updateQuantity($itemId, 0);
            $this->dispatch('cart-count-updated');
            $this->dispatch('notify', message: 'Item removed from cart!');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        $cart = app(CartService::class)->getCart();
        
        return view('livewire.cart-panel', [
            'items' => $cart->items()->with('menuItem')->get(),
            'total' => $cart->total
        ]);
    }
}