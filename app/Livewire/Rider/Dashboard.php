<?php

namespace App\Livewire\Rider;

use App\Models\Order;
use App\Services\OrderStateService;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Dashboard extends Component
{
    use AuthorizesRequests;

    public function mount()
    {
        // Ensure user has rider role (extra safety layer)
        if (!auth()->user()->isRider()) {
            abort(403);
        }
    }

    public function acceptOrder($orderId, OrderStateService $stateService)
    {
        $order = Order::findOrFail($orderId);

        // Policy-driven authorization
        $this->authorize('accept', $order);

        try {
            // Transitions handled by State Machine
            $stateService->transition($order, 'assigned', 'Accepted by Rider ' . auth()->user()->name);
            $stateService->transition($order, 'accepted');

            $order->update(['rider_id' => auth()->id()]);

            session()->flash('success', 'Order accepted! Time to get moving.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        // Only show orders available for acceptance (pending and no rider)
        // Scoping logic remains in the component to minimize data transfer
        $availableOrders = Order::where('status', 'pending')
            ->whereNull('rider_id')
            ->latest()
            ->get();
        
        return view('livewire.rider.dashboard', [
            'orders' => $availableOrders
        ]);
    }
}