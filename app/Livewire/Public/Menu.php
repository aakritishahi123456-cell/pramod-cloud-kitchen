<?php

namespace App\Livewire\Public;

use App\Models\MenuItem;
use App\Domain\Cart\CartService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Auth;

class Menu extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    #[Url(history: true)]
    public $activeCategory = 'All';

    public $selectedItemId = null;

    public function selectItem($id)
    {
        $this->selectedItemId = $id;
    }

    public function closeDetail()
    {
        $this->selectedItemId = null;
    }

    public function addToCart($itemId, CartService $cartService)
    {
        if (Auth::guest()) {
            session()->put('intended_cart_item', ['id' => $itemId, 'qty' => 1]);
            return $this->redirect(route('login'), navigate: true);
        }

        try {
            $cartService->addItem($itemId);
            $this->dispatch('cart-updated');
            $this->dispatch('notify', message: "Added to basket!");
        } catch (\Exception $e) {
            $this->dispatch('notify', message: $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        $query = MenuItem::query()
            ->with(['primaryImage', 'currentOffer'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_available', true);

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->activeCategory !== 'All') {
            $query->where('category', $this->activeCategory);
        }

        $groupedItems = $query->latest()->get()->groupBy('category');

        $selectedItem = $this->selectedItemId 
            ? MenuItem::with(['images', 'currentOffer', 'reviews.user'])->find($this->selectedItemId) 
            : null;

        return view('livewire.public.menu', [
            'groupedItems' => $groupedItems,
            'categories' => MenuItem::where('is_available', true)->distinct()->pluck('category')->prepend('All'),
            'selectedItem' => $selectedItem
        ])->layout('layouts.app');
    }
}