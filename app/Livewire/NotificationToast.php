<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class NotificationToast extends Component
{
    public $message;
    public $type = 'success'; // success, error, info
    public $show = false;

    #[On('notify')]
    public function notify($message, $type = 'success')
    {
        $this->message = $message;
        $this->type = $type;
        $this->show = true;

        // Auto-hide handled by Alpine.js in the view
    }

    public function mount()
    {
        // Check for session flash messages on initial load
        if (session()->has('success')) {
            $this->notify(session('success'), 'success');
        }
        if (session()->has('error')) {
            $this->notify(session('error'), 'error');
        }
        if (session()->has('message')) {
            $this->notify(session('message'), 'info');
        }
    }

    public function render()
    {
        return view('livewire.notification-toast');
    }
}
