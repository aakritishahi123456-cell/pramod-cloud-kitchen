
<?php

namespace App\Livewire\Admin;

use App\Models\Offer;
use App\Models\MenuItem;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Title('Manage Offers | Pramod Kitchen')]
#[Layout('layouts.admin')]
class OfferManager extends Component
{
    use WithPagination;

    public $isFormOpen = false;
    public $editingId = null;

    public $menu_item_id, $discount_type = 'percent', $discount_value, $start_date, $end_date, $is_active = true;

    protected $rules = [
        'menu_item_id' => 'required|exists:menu_items,id',
        'discount_type' => 'required|in:percent,fixed',
        'discount_value' => 'required|numeric|min:0',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'is_active' => 'boolean',
    ];

    public function openCreate()
    {
        $this->reset(['editingId', 'menu_item_id', 'discount_type', 'discount_value', 'start_date', 'end_date', 'is_active']);
        $this->start_date = now()->format('Y-m-d\TH:i');
        $this->end_date = now()->addDay()->format('Y-m-d\TH:i');
        $this->isFormOpen = true;
    }

    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        $this->editingId = $id;
        $this->menu_item_id = $offer->menu_item_id;
        $this->discount_type = $offer->discount_type;
        $this->discount_value = $offer->discount_value;
        $this->start_date = $offer->start_date->format('Y-m-d\TH:i');
        $this->end_date = $offer->end_date->format('Y-m-d\TH:i');
        $this->is_active = $offer->is_active;
        $this->isFormOpen = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'menu_item_id' => $this->menu_item_id,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            Offer::findOrFail($this->editingId)->update($data);
            $msg = 'Offer updated.';
        } else {
            Offer::create($data);
            $msg = 'Offer created.';
        }

        session()->flash('success', $msg);
        $this->isFormOpen = false;
    }

    public function delete($id)
    {
        Offer::findOrFail($id)->delete();
        session()->flash('success', 'Offer removed.');
    }

    public function render()
    {
        return view('livewire.admin.offer-manager', [
            'offers' => Offer::with('menuItem')->latest()->paginate(10),
            'menuItems' => MenuItem::where('is_available', true)->get()
        ]);
    }
}
