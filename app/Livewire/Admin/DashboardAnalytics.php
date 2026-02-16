<?php

namespace App\Livewire\Admin;

use App\Services\AnalyticsService;
use Livewire\Component;

class DashboardAnalytics extends Component
{
    /**
     * Provide metrics to the template.
     */
    public function render(AnalyticsService $analytics)
    {
        return view('livewire.admin.dashboard-analytics', [
            'stats' => $analytics->getAdminStats(),
        ]);
    }
}
