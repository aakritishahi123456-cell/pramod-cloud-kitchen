<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use App\Services\OrderStateService;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OrderList extends Component
{
    use AuthorizesRequests;

    public function cancelOrder($orderId, OrderStateService $stateService)
    {
        $order = Order::findOrFail($orderId);

        // Enforce OrderPolicy cancel rules
        $this->authorize('cancel', $order);

        try {
            $stateService->transition($order, 'cancelled', 'Cancelled by customer.');
            session()->flash('success', 'Order cancelled successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Unable to cancel order at this stage.');
        }
    }

    public function render()
    {
        // CRITICAL: Strict ownership scoping. A customer can NEVER see orders they don't own.
        $orders = auth()->user()->orders()
            ->with(['items.menuItem', 'rider'])
            ->latest()
            ->paginate(10);

        return view('livewire.customer.order-list', [
            'orders' => $orders
        ]);
    }
}