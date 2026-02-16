<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrderStatusTimeline extends Component
{
    public $orderId;

    public function render()
    {
        $order = Order::with(['statusLogs', 'rider'])->find($this->orderId);
        
        if (!$order) return '<div></div>';

        // Map status to steps
        $steps = [
            ['status' => 'pending', 'label' => 'Order Received', 'icon' => 'received'],
            ['status' => 'preparing', 'label' => 'Preparation', 'icon' => 'prep'],
            ['status' => 'assigned', 'label' => 'Rider Assigned', 'icon' => 'rider'],
            ['status' => 'delivering', 'label' => 'Delivering', 'icon' => 'delivery'],
            ['status' => 'completed', 'label' => 'Completed', 'icon' => 'done'],
        ];

        // Status hierarchy to determine "completed" steps
        $statusRank = [
            'pending' => 1,
            'preparing' => 2,
            'assigned' => 3,
            'accepted' => 3, // Grouped with assigned for UI
            'delivering' => 4,
            'completed' => 5,
            'cancelled' => 0
        ];

        $currentRank = $statusRank[$order->status] ?? 1;

        return view('livewire.order-status-timeline', [
            'order' => $order,
            'steps' => $steps,
            'currentRank' => $currentRank
        ]);
    }
}