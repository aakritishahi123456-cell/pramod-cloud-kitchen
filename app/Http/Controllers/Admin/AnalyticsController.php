<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard.
     */
    public function index(): \Illuminate\View\View
    {
        // Get revenue data for the last 30 days
        $revenueData = DB::table('daily_analytics')
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'asc')
            ->get();

        // Get top selling items
        $topItems = DB::table('menu_item_analytics')
            ->join('menu_items', 'menu_items.id', '=', 'menu_item_analytics.menu_item_id')
            ->select('menu_items.name', 'menu_item_analytics.quantity_sold', 'menu_item_analytics.revenue')
            ->orderBy('menu_item_analytics.quantity_sold', 'desc')
            ->limit(10)
            ->get();

        // Get order trends
        $orderTrends = DB::table('daily_analytics')
            ->select('date', 'total_orders', 'completed_orders', 'cancelled_orders')
            ->where('date', '>=', Carbon::now()->subDays(30))
            ->orderBy('date', 'asc')
            ->get();

        // Calculate totals
        $totalRevenue = $revenueData->sum('total_revenue');
        $totalOrders = $revenueData->sum('total_orders');
        $totalCompleted = $revenueData->sum('completed_orders');
        $totalCancelled = $revenueData->sum('cancelled_orders');
        $averageOrderValue = $revenueData->avg('average_order_value');

        return view('admin.analytics.index', compact(
            'revenueData', 'topItems', 'orderTrends',
            'totalRevenue', 'totalOrders', 'totalCompleted', 'totalCancelled', 'averageOrderValue'
        ));
    }

    /**
     * Get revenue data for charts.
     */
    public function revenue(Request $request): JsonResponse
    {
        $period = $request->get('period', '30'); // 30, 60, 90 days
        
        $query = DB::table('daily_analytics')
            ->select('date', 'total_revenue', 'total_orders', 'completed_orders', 'new_customers')
            ->where('date', '>=', Carbon::now()->subDays($period))
            ->orderBy('date', 'asc');

        $data = $query->get();

        return response()->json([
            'revenue_chart' => $data->map(function ($item) {
                return [
                    'date' => $item->date,
                    'revenue' => (float) $item->total_revenue,
                    'orders' => $item->total_orders,
                ];
            }),
            'orders_trend' => $data->map(function ($item) {
                return [
                    'date' => $item->date,
                    'completed' => $item->completed_orders,
                    'cancelled' => $item->cancelled_orders,
                ];
            }),
            'new_customers' => $data->sum('new_customers'),
        ]);
    }

    /**
     * Get top menu items.
     */
    public function topItems(Request $request): JsonResponse
    {
        $period = $request->get('period', '30'); // 30, 60, 90 days
        
        $query = DB::table('menu_item_analytics')
            ->join('menu_items', 'menu_items.id', '=', 'menu_item_analytics.menu_item_id')
            ->select('menu_items.name', 'menu_item_analytics.quantity_sold', 'menu_item_analytics.revenue', 'menu_item_analytics.average_rating')
            ->selectRaw('SUM(menu_item_analytics.quantity_sold) as total_sold, SUM(menu_item_analytics.revenue) as total_revenue, AVG(menu_item_analytics.average_rating) as avg_rating')
            ->whereBetween('menu_item_analytics.date', [Carbon::now()->subDays($period), Carbon::now()])
            ->groupBy('menu_item_analytics.menu_item_id', 'menu_items.name')
            ->orderBy('total_sold', 'desc')
            ->limit(10);

        $data = $query->get();

        return response()->json([
            'items' => $data->map(function ($item) {
                return [
                    'name' => $item->name,
                    'total_sold' => (int) $item->total_sold,
                    'revenue' => (float) $item->total_revenue,
                    'average_rating' => (float) $item->avg_rating,
                ];
            }),
        ]);
    }

    /**
     * Export analytics data.
     */
    public function export(Request $request): JsonResponse
    {
        $format = $request->get('format', 'csv'); // csv, json
        
        $data = DB::table('daily_analytics')
            ->select('date', 'total_orders', 'completed_orders', 'total_revenue', 'new_customers')
            ->whereBetween('date', [Carbon::now()->subDays(30), Carbon::now()])
            ->orderBy('date', 'asc')
            ->get();

        return response()->json($data);
    }

    /**
     * Get customer analytics.
     */
    public function customers(Request $request): JsonResponse
    {
        $period = $request->get('period', '30');
        
        $data = DB::table('daily_analytics')
            ->select('date', 'new_customers')
            ->whereBetween('date', Carbon::now()->subDays($period), Carbon::now())
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
            'customers_chart' => $data->map(function ($item) {
                return [
                    'date' => $item->date,
                    'new_customers' => $item->new_customers,
                ];
            }),
        ]);
    }
}
