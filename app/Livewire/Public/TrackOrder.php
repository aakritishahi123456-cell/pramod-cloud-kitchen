<?php

namespace App\Livewire\Public;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Title('Track Order | Pramod Kitchen')]
#[Layout('layouts.app')]
class TrackOrder extends Component
{
    public $orderId = '';
    public $order = null;
    public $error = null;

    protected $rules = [
        'orderId' => 'required|string|min:4'
    ];

    public function track()
    {
        $this->validate();
        $this->reset(['order', 'error']);

        $searchTerm = strtoupper($this->orderId);

        // Professional fuzzy search for Birendranagar students who might just type the number
        $this->order = Order::query()
            ->where('id', 'like', "%{$searchTerm}%")
            ->with(['statusLogs', 'rider', 'items.menuItem'])
            ->first();

        if (!$this->order) {
            $this->error = 'We couldn\'t find order ' . $searchTerm . '. Please check your receipt.';
        }
    }

    public function render()
    {
        return view('livewire.public.track-order');
    }
}