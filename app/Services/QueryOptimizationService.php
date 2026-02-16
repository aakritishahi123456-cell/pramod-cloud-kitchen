<?php

namespace App\Services;

use App\Domain\Orders\Order;
use App\Domain\Cart\Cart;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class QueryOptimizationService
{
    /**
     * Get popular menu items with caching
     */
    public function getPopularMenuItems(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('popular_menu_items', 3600, function () use ($limit) {
            return MenuItem::withCount(['orderItems' => function ($query) {
                    $query->whereHas('order', function ($orderQuery) {
                        $orderQuery->where('status', 'completed');
                    });
                }])
                ->with(['primaryImage', 'currentOffer'])
                ->where('is_available', true)
                ->orderBy('order_items_count', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get order statistics with optimized queries
     */
    public function getOrderStatistics(): array
    {
        return Cache::remember('order_statistics', 300, function () {
            return [
                'total_orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'completed_orders' => Order::where('status', 'completed')->count(),
                'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
                'average_order_value' => Order::where('status', 'completed')->avg('total_amount'),
            ];
        });
    }

    /**
     * Get customer order history with pagination
     */
    public function getCustomerOrderHistory(User $user, int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Order::with(['items.menuItem', 'statusLogs.actor'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Search menu items with optimized indexing
     */
    public function searchMenuItems(string $search, string $category = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = MenuItem::with(['primaryImage', 'currentOffer'])
            ->where('is_available', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('short_description', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Get rider performance metrics
     */
    public function getRiderPerformance(User $rider): array
    {
        return Cache::remember("rider_performance_{$rider->id}", 600, function () use ($rider) {
            $orders = Order::where('rider_id', $rider->id)
                ->with(['items'])
                ->get();

            return [
                'total_deliveries' => $orders->where('status', 'completed')->count(),
                'average_delivery_time' => $this->calculateAverageDeliveryTime($orders),
                'total_earnings' => $orders->where('status', 'completed')->sum('total_amount') * 0.1, // 10% commission
                'rating' => $rider->riderProfile->rating ?? 0,
            ];
        });
    }

    /**
     * Calculate average delivery time
     */
    private function calculateAverageDeliveryTime($orders): float
    {
        $completedOrders = $orders->where('status', 'completed');
        
        if ($completedOrders->isEmpty()) {
            return 0;
        }

        $totalTime = $completedOrders->sum(function ($order) {
            $statusLogs = $order->statusLogs;
            $acceptedTime = $statusLogs->where('new_status', 'accepted')->first()?->created_at;
            $completedTime = $statusLogs->where('new_status', 'completed')->first()?->created_at;
            
            if ($acceptedTime && $completedTime) {
                return $acceptedTime->diffInMinutes($completedTime);
            }
            
            return 0;
        });

        return $totalTime / $completedOrders->count();
    }

    /**
     * Get real-time cart count for user
     */
    public function getCartItemCount(User $user = null): int
    {
        if (!$user) {
            return 0;
        }

        return Cache::remember("cart_count_{$user->id}", 60, function () use ($user) {
            $cart = Cart::where('user_id', $user->id)->first();
            return $cart ? $cart->items()->sum('quantity') : 0;
        });
    }

    /**
     * Clear query cache for specific user
     */
    public function clearUserCache(User $user): void
    {
        Cache::forget("cart_count_{$user->id}");
        Cache::forget("rider_performance_{$user->id}");
    }
}
