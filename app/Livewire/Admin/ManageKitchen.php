<?php

namespace App\Livewire\Admin;

use App\Models\Kitchen;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Title('Hub Settings | Pramod Admin')]
#[Layout('layouts.admin')]
class ManageKitchen extends Component
{
    public $kitchen;
    public $name, $address, $status;
    public $showSuccess = false;

    public function mount()
    {
        // For MVP, we assume kitchen ID 1 is the Birendranagar hub
        $this->kitchen = Kitchen::firstOrCreate(['id' => 1], [
            'name' => 'Main Kitchen Birendranagar',
            'address' => 'Near Mid-Western University',
            'status' => 'open'
        ]);

        $this->name = $this->kitchen->name;
        $this->address = $this->kitchen->address;
        $this->status = $this->kitchen->status;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'status' => 'required|in:open,closed',
        ]);

        $this->kitchen->update([
            'name' => $this->name,
            'address' => $this->address,
            'status' => $this->status,
        ]);

        $this->dispatch('notify', message: 'Kitchen settings synced successfully.');
        $this->showSuccess = true;
    }

    public function toggleStatus()
    {
        $this->status = ($this->status === 'open') ? 'closed' : 'open';
        $this->update();
    }

    public function render()
    {
        return view('livewire.admin.manage-kitchen');
    }
}