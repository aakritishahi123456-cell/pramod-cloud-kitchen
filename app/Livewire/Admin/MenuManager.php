<?php

namespace App\Livewire\Admin;

use App\Models\MenuItem;
use App\Models\MenuItemImage;
use App\Jobs\ProcessMenuImage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Storage;

#[Title('Menu Inventory | Admin')]
#[Layout('layouts.admin')]
class MenuManager extends Component
{
    use WithFileUploads, WithPagination;

    #[Url(history: true)]
    public $search = '';
    
    #[Url(history: true)]
    public $activeCategory = 'All';

    public $isFormOpen = false;
    public $editingId = null;
    
    // Core Data
    public $name, $short_description, $full_description, $ingredients, $allergens;
    public $price, $category = 'Main Course', $is_available = true, $is_veg = false, $spice_level = 'mild';
    
    // Images
    public $new_images = []; 
    public $existing_images = [];

    // Bulk actions
    public $selectedItems = [];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:100',
            'short_description' => 'required|string|max:120',
            'full_description' => 'required|string',
            'ingredients' => 'nullable|string',
            'allergens' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'spice_level' => 'required|in:mild,medium,hot',
            'is_veg' => 'boolean',
            'is_available' => 'boolean',
            'new_images' => 'array|max:5',
            'new_images.*' => 'image|max:2048|mimes:jpg,jpeg,png,webp',
        ];
    }

    public function updatedSearch() { $this->resetPage(); }

    public function edit($id)
    {
        $item = MenuItem::with('images')->findOrFail($id);
        $this->editingId = $id;
        $this->name = $item->name;
        $this->short_description = $item->short_description;
        $this->full_description = $item->full_description;
        $this->ingredients = $item->ingredients;
        $this->allergens = $item->allergens;
        $this->price = $item->price;
        $this->category = $item->category;
        $this->spice_level = $item->spice_level;
        $this->is_veg = $item->is_veg;
        $this->is_available = $item->is_available;
        $this->existing_images = $item->images;
        
        $this->isFormOpen = true;
    }

    /**
     * Bulk Actions
     */
    public function bulkDelete()
    {
        if (empty($this->selectedItems)) return;
        
        MenuItem::whereIn('id', $this->selectedItems)->delete();
        $this->dispatch('notify', message: count($this->selectedItems) . ' items deleted.');
        $this->selectedItems = [];
    }

    public function bulkToggleAvailability(bool $status)
    {
        if (empty($this->selectedItems)) return;
        
        MenuItem::whereIn('id', $this->selectedItems)->update(['is_available' => $status]);
        $this->dispatch('notify', message: count($this->selectedItems) . ' items updated.');
        $this->selectedItems = [];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'short_description' => $this->short_description,
            'full_description' => $this->full_description,
            'ingredients' => $this->ingredients,
            'allergens' => $this->allergens,
            'price' => $this->price,
            'category' => $this->category,
            'spice_level' => $this->spice_level,
            'is_veg' => $this->is_veg,
            'is_available' => $this->is_available,
        ];

        if ($this->editingId) {
            $item = MenuItem::findOrFail($this->editingId);
            $item->update($data);
            $message = 'Dish updated.';
        } else {
            $data['kitchen_id'] = 1; 
            $item = MenuItem::create($data);
            $message = 'Dish published.';
        }

        if (!empty($this->new_images)) {
            foreach ($this->new_images as $image) {
                $imgRecord = $item->images()->create([
                    'image_path' => 'pending',
                    'is_primary' => $item->images()->count() === 0,
                    'sort_order' => $item->images()->max('sort_order') + 1 ?? 0
                ]);
                $tempPath = $image->store('temp-uploads', 'local');
                ProcessMenuImage::dispatch($imgRecord, $tempPath);
            }
        }

        $this->dispatch('notify', message: $message);
        $this->closeForm();
    }

    public function openCreate()
    {
        $this->reset(['name', 'short_description', 'full_description', 'ingredients', 'allergens', 'price', 'category', 'is_veg', 'spice_level', 'is_available', 'new_images', 'editingId', 'existing_images']);
        $this->category = 'Main Course';
        $this->is_available = true;
        $this->spice_level = 'mild';
        $this->isFormOpen = true;
    }

    public function closeForm() { $this->isFormOpen = false; }

    public function render()
    {
        $query = MenuItem::query()
            ->select('id', 'name', 'short_description', 'price', 'category', 'is_veg', 'spice_level', 'is_available')
            ->with(['primaryImage']);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->activeCategory !== 'All') {
            $query->where('category', $this->activeCategory);
        }

        return view('livewire.admin.menu-manager', [
            'items' => $query->latest()->paginate(12),
            'categories' => MenuItem::distinct()->pluck('category')->prepend('All')
        ]);
    }
}