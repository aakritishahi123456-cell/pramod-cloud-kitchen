<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Orders\Order;
use App\Domain\Orders\OrderService;
use App\Domain\Riders\RiderProfile;
use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        // Get today's metrics
        $today = Carbon::today();
        
        $metrics = [
            'orders_today' => Order::whereDate('created_at', $today)->count(),
            'revenue_today' => Order::whereDate('created_at', $today)
                ->where('status', 'completed')
                ->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'active_riders' => RiderProfile::where('is_available', true)->count(),
        ];

        // Get last 7 days data for chart
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'date' => $date->format('M d'),
                'orders' => Order::whereDate('created_at', $date)->count(),
                'revenue' => Order::whereDate('created_at', $date)
                    ->where('status', 'completed')
                    ->sum('total_amount'),
            ];
        })->reverse();

        // Get recent orders
        $recentOrders = Order::with(['user', 'items.menuItem'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('metrics', 'last7Days', 'recentOrders'));
    }

    /**
     * Get dashboard metrics via AJAX
     */
    public function metrics(Request $request): JsonResponse
    {
        $period = $request->get('period', 'today'); // today, week, month
        
        $query = Order::query();
        
        switch ($period) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
        }

        $metrics = [
            'total_orders' => $query->count(),
            'completed_orders' => $query->where('status', 'completed')->count(),
            'revenue' => $query->where('status', 'completed')->sum('total_amount'),
            'average_order_value' => $query->where('status', 'completed')->avg('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        return response()->json($metrics);
    }

    /**
     * Get real-time dashboard data
     */
    public function realTime(): JsonResponse
    {
        $metrics = [
            'active_orders' => Order::whereIn('status', ['pending', 'preparing', 'assigned', 'accepted', 'delivering'])->count(),
            'online_riders' => RiderProfile::where('is_available', true)->count(),
            'recent_activity' => $this->getRecentActivity(),
        ];

        return response()->json($metrics);
    }

    /**
     * Get recent activity for dashboard
     */
    private function getRecentActivity(): array
    {
        return Order::with(['user'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($order) {
                return [
                    'type' => 'order',
                    'message' => "Order #{$order->id} placed by {$order->user->name}",
                    'time' => $order->created_at->diffForHumans(),
                    'status' => $order->status,
                ];
            })->toArray();
    }
}
