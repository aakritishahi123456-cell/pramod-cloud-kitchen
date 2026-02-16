<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AnalyticsService
{
    /**
     * Get a comprehensive snapshot of the platform's performance for the Admin Dashboard.
     * 
     * @return array Structured data for Livewire consumption
     */
    public function getAdminStats(): array
    {
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $yesterday = $now->copy()->subDay()->startOfDay();
        $monthStart = $now->copy()->startOfMonth();
        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonth()->endOfMonth();

        return [
            'revenue' => $this->getRevenueStats($today, $yesterday, $monthStart),
            'orders' => $this->getOrderStats($today, $monthStart),
            'products' => $this->getProductStats(),
            'riders' => $this->getRiderStats(),
            'performance' => $this->getPerformanceMetrics(),
        ];
    }

    protected function getRevenueStats(Carbon $today, Carbon $yesterday, Carbon $monthStart): array
    {
        $revenueToday = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        $revenueYesterday = Order::whereDate('created_at', $yesterday)
            ->where('status', 'completed')
            ->sum('total_amount');

        $revenueMonth = Order::where('created_at', '>=', $monthStart)
            ->where('status', 'completed')
            ->sum('total_amount');

        return [
            'today' => (float) $revenueToday,
            'today_trend' => $this->calculateTrend($revenueToday, $revenueYesterday),
            'this_month' => (float) $revenueMonth,
            'lifetime' => (float) Order::where('status', 'completed')->sum('total_amount'),
        ];
    }

    protected function getOrderStats(Carbon $today, Carbon $monthStart): array
    {
        $statusCounts = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $total = array_sum($statusCounts);
        $completed = $statusCounts['completed'] ?? 0;
        $cancelled = $statusCounts['cancelled'] ?? 0;

        return [
            'today_count' => Order::whereDate('created_at', $today)->count(),
            'month_count' => Order::where('created_at', '>=', $monthStart)->count(),
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
            'cancel_rate' => $total > 0 ? round(($cancelled / $total) * 100, 1) : 0,
            'breakdown' => $statusCounts,
        ];
    }

    protected function getProductStats(): array
    {
        // Top 5 selling items by quantity
        $topByQty = OrderItem::select('menu_item_id', DB::raw('SUM(quantity) as total_qty'))
            ->with('menuItem:id,name,image,price')
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Top 5 revenue generating items
        $topByRevenue = OrderItem::select('menu_item_id', DB::raw('SUM(quantity * price) as total_revenue'))
            ->with('menuItem:id,name,image')
            ->groupBy('menu_item_id')
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        return [
            'top_selling' => $topByQty,
            'top_revenue' => $topByRevenue,
        ];
    }

    protected function getRiderStats(): array
    {
        $riders = User::where('role', 'rider')
            ->withCount(['deliveries' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->get();

        $activeRidersCount = User::where('role', 'rider')
            ->whereHas('riderProfile', fn($q) => $q->where('is_available', true))
            ->count();

        return [
            'active_riders' => $activeRidersCount,
            'total_riders' => $riders->count(),
            'idle_riders' => max(0, $riders->count() - $activeRidersCount),
            'avg_deliveries_per_rider' => round($riders->avg('deliveries_count') ?? 0, 1),
            'top_performers' => $riders->sortByDesc('deliveries_count')->take(5),
        ];
    }

    protected function getPerformanceMetrics(): array
    {
        return [
            'avg_order_value' => round(Order::where('status', 'completed')->avg('total_amount') ?? 0, 2),
            // Average delivery time using MySQL TIMESTAMPDIFF
            'avg_delivery_time_mins' => round(
                Order::where('status', 'completed')
                    ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, updated_at)) as avg_time')
                    ->value('avg_time') ?? 0, 
                0
            ),
        ];
    }

    /**
     * Calculate percentage change between two values.
     */
    private function calculateTrend($current, $previous): float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
