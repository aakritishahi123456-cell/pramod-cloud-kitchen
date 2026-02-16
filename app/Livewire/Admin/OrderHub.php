<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Services\OrderStateService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Title('Order Hub | Pramod Admin')]
#[Layout('layouts.admin')]
class OrderHub extends Component
{
    use WithPagination;

    public $filter = 'active'; // active, completed, cancelled, all

    public function transitionOrder($orderId, $newStatus, OrderStateService $stateService)
    {
        $order = Order::findOrFail($orderId);
        
        try {
            $stateService->transition($order, $newStatus, 'Updated via Admin Hub');
            $this->dispatch('notify', message: "Order #{$order->id} moved to {$newStatus}.");
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        $query = Order::with(['user', 'items.menuItem', 'rider'])->latest();

        if ($this->filter === 'active') {
            $query->whereNotIn('status', ['completed', 'cancelled']);
        } elseif ($this->filter === 'completed') {
            $query->where('status', 'completed');
        } elseif ($this->filter === 'cancelled') {
            $query->where('status', 'cancelled');
        }

        return view('livewire.admin.order-hub', [
            'orders' => $query->paginate(15)
        ]);
    }
}