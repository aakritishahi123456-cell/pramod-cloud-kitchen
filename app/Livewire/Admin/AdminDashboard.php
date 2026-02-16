<?php

namespace App\Livewire\Admin;

use App\Services\AnalyticsService;
use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

#[Title('Admin Dashboard | Pramod Kitchen')]
#[Layout('layouts.admin')]
class AdminDashboard extends Component
{
    use AuthorizesRequests;

    public function mount()
    {
        $this->authorize('manage', Order::class);
    }

    public function render(AnalyticsService $analytics)
    {
        return view('livewire.admin.admin-dashboard', [
            'stats' => $analytics->getAdminStats(),
        ]);
    }
}