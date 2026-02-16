<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Riders\RiderProfile;
use App\Domain\Orders\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RiderManagementController extends Controller
{
    /**
     * Display the rider management page.
     */
    public function index(Request $request): View
    {
        $query = RiderProfile::with(['user', 'user.riderProfile', 'user.orders'])
            ->withCount(['orders' => function ($query) {
                $query->where('status', 'completed');
            }]);

        // Filter by availability
        if ($request->filled('availability')) {
            $query->where('is_available', $request->boolean('availability'));
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $riders = $query->latest()->paginate(15);

        return view('admin.riders.index', compact('riders'));
    }

    /**
     * Show rider details.
     */
    public function show(RiderProfile $riderProfile): View
    {
        $riderProfile->load(['user', 'user.orders' => function ($query) {
            $query->latest()->take(10);
        }]);
        
        // Calculate performance metrics
        $metrics = $this->calculateRiderMetrics($riderProfile->user);
        
        return view('admin.riders.show', compact('riderProfile', 'metrics'));
    }

    /**
     * Toggle rider availability.
     */
    public function toggleAvailability(RiderProfile $riderProfile): JsonResponse
    {
        $riderProfile->update([
            'is_available' => !$riderProfile->is_available
        ]);

        return response()->json([
            'success' => true,
            'message' => "Rider availability updated to " . ($riderProfile->is_available ? 'available' : 'unavailable'),
            'is_available' => $riderProfile->is_available
        ]);
    }

    /**
     * Update rider profile.
     */
    public function update(Request $request, RiderProfile $riderProfile): JsonResponse
    {
        $validated = $request->validate([
            'bike_number' => 'required|string|max:20',
            'is_available' => 'boolean',
            'current_lat' => 'nullable|numeric|between:-90,90',
            'current_lng' => 'nullable|numeric|between:-180,180',
        ]);

        $riderProfile->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Rider profile updated successfully.',
            'rider_profile' => $riderProfile->load('user')
        ]);
    }

    /**
     * Get rider performance metrics.
     */
    public function performance(RiderProfile $riderProfile): JsonResponse
    {
        $metrics = $this->calculateRiderMetrics($riderProfile->user);
        
        return response()->json($metrics);
    }

    /**
     * Calculate rider performance metrics.
     */
    private function calculateRiderMetrics(User $rider): array
    {
        $orders = Order::where('rider_id', $rider->id)
            ->with(['items'])
            ->get();

        $completedOrders = $orders->where('status', 'completed');
        $totalDeliveries = $completedOrders->count();
        $totalEarnings = $completedOrders->sum('total_amount') * 0.1; // 10% commission
        
        // Calculate average delivery time
        $deliveryTimes = [];
        foreach ($completedOrders as $order) {
            $statusLogs = $order->statusLogs;
            $acceptedTime = $statusLogs->where('new_status', 'accepted')->first()?->created_at;
            $completedTime = $statusLogs->where('new_status', 'completed')->first()?->created_at;
            
            if ($acceptedTime && $completedTime) {
                $deliveryTimes[] = $acceptedTime->diffInMinutes($completedTime);
            }
        }
        
        $averageDeliveryTime = count($deliveryTimes) > 0 
            ? array_sum($deliveryTimes) / count($deliveryTimes) 
            : 0;

        return [
            'total_deliveries' => $totalDeliveries,
            'total_earnings' => $totalEarnings,
            'average_delivery_time' => round($averageDeliveryTime, 2),
            'rating' => $rider->riderProfile->rating ?? 0,
            'completion_rate' => $orders->count() > 0 
                ? ($totalDeliveries / $orders->count()) * 100 
                : 0,
        ];
    }

    /**
     * Get delivery history for rider.
     */
    public function deliveryHistory(RiderProfile $riderProfile): View
    {
        $orders = Order::where('rider_id', $riderProfile->user_id)
            ->with(['items.menuItem', 'statusLogs.actor'])
            ->latest()
            ->paginate(20);

        return view('admin.riders.delivery-history', compact('riderProfile', 'orders'));
    }

    /**
     * Get all riders statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_riders' => RiderProfile::count(),
            'active_riders' => RiderProfile::where('is_available', true)->count(),
            'inactive_riders' => RiderProfile::where('is_available', false)->count(),
            'average_rating' => RiderProfile::avg('rating'),
            'total_deliveries' => Order::where('status', 'completed')->count(),
            'average_delivery_time' => $this->calculateAverageDeliveryTime(),
        ];

        return response()->json($stats);
    }

    /**
     * Calculate average delivery time across all riders.
     */
    private function calculateAverageDeliveryTime(): float
    {
        $deliveryTimes = DB::select('
            SELECT AVG(TIMESTAMPDIFF(MINUTE, 
                (SELECT created_at FROM order_status_logs 
                 WHERE order_id = o.id AND new_status = "completed"),
                (SELECT created_at FROM order_status_logs 
                 WHERE order_id = o.id AND new_status = "accepted")
            )) as avg_delivery_time
            FROM orders o
            WHERE o.status = "completed"
            AND EXISTS (
                SELECT 1 FROM order_status_logs osl 
                WHERE osl.order_id = o.id AND osl.new_status = "completed"
            )
            AND EXISTS (
                SELECT 1 FROM order_status_logs osl 
                WHERE osl.order_id = o.id AND osl.new_status = "accepted"
            )
        ')[0];

        return $deliveryTimes->avg_delivery_time ?? 0;
    }
}
