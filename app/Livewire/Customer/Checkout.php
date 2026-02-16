<?php

namespace App\Livewire\Customer;

use App\Domain\Orders\OrderService;
use App\Domain\Cart\CartService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Title('Checkout | Pramod Kitchen')]
#[Layout('layouts.app')]
class Checkout extends Component
{
    public $address = '';

    public function mount(CartService $cartService)
    {
        if ($cartService->getCount() === 0) {
            return $this->redirect(route('home'), navigate: true);
        }

        $this->address = auth()->user()->address;
    }

    public function placeOrder(OrderService $orderService)
    {
        $this->validate([
            'address' => 'required|string|min:10',
        ], [
            'address.required' => 'Please tell us exactly where to drop the food.',
            'address.min' => 'Address is too short. Please include landmarks (e.g., Hostel Gate, Room #).'
        ]);

        try {
            $order = $orderService->placeOrder(auth()->user(), $this->address);
            
            session()->flash('success', 'Order placed! Check your progress below.');
            
            return $this->redirect(route('track.order', ['orderId' => $order->id]), navigate: true);

        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function render(CartService $cartService)
    {
        $cart = $cartService->getCart();
        
        return view('livewire.customer.checkout', [
            'items' => $cart->items()->with('menuItem')->get(),
            'subtotal' => $cart->total,
            'delivery_fee' => 30,
            'total' => $cart->total + 30
        ]);
    }
}