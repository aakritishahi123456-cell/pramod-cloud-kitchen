<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class BecomeRider extends Component
{
    public $name, $phone, $bike_number, $area;
    public $submitted = false;

    protected $rules = [
        'name' => 'required|string|min:3',
        'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
        'bike_number' => 'required|string',
        'area' => 'required|string',
    ];

    public function submit()
    {
        $this->validate();
        
        // In a real app, this creates a record in a 'rider_applications' table
        // For now, we simulate success
        
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.public.become-rider');
    }
}