<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Orders\Order;
use App\Domain\Orders\OrderService;
use App\Domain\Orders\OrderStateService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class OrderManagementController extends Controller
{
    /**
     * Display the order management page.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items.menuItem', 'rider']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by phone or order ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('phone', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show order details.
     */
    public function show(Order $order): View
    {
        $order->load(['items.menuItem', 'statusLogs.actor', 'user', 'rider']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Assign rider to order.
     */
    public function assignRider(Request $request, Order $order): JsonResponse
    {
        $request->validate([
            'rider_id' => 'required|exists:users,id',
        ]);

        try {
            $rider = User::findOrFail($request->rider_id);
            
            if (!$rider->isRider()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected user is not a rider.'
                ], 422);
            }

            // Update order status and assign rider
            app(OrderStateService::class)->transition(
                $order,
                'assigned',
                "Rider {$rider->name} assigned manually by admin",
                auth()->id()
            );

            $order->update(['rider_id' => $rider->id]);

            Log::info('Order assigned to rider', [
                'order_id' => $order->id,
                'rider_id' => $rider->id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rider assigned successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to assign rider', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to assign rider.'
            ], 500);
        }
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,assigned,accepted,delivering,completed,cancelled',
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            app(OrderStateService::class)->transition(
                $order,
                $request->status,
                $request->reason,
                auth()->id()
            );

            Log::info('Order status updated', [
                'order_id' => $order->id,
                'old_status' => $order->getOriginal('status'),
                'new_status' => $request->status,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update order status', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status.'
            ], 500);
        }
    }

    /**
     * Resend notification for order.
     */
    public function resendNotification(Order $order): JsonResponse
    {
        try {
            // Trigger the OrderPlaced event again to resend notifications
            event(new \App\Events\OrderPlaced($order, [
                'customer_name' => $order->user->name,
                'customer_email' => $order->user->email,
                'customer_phone' => $order->user->phone,
                'resend' => true,
            ]));

            Log::info('Order notification resent', [
                'order_id' => $order->id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification resent successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to resend notification', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to resend notification.'
            ], 500);
        }
    }

    /**
     * Get order statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'preparing_orders' => Order::where('status', 'preparing')->count(),
            'assigned_orders' => Order::where('status', 'assigned')->count(),
            'accepted_orders' => Order::where('status', 'accepted')->count(),
            'delivering_orders' => Order::where('status', 'delivering')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'average_order_value' => Order::where('status', 'completed')->avg('total_amount'),
        ];

        return response()->json($stats);
    }
}
