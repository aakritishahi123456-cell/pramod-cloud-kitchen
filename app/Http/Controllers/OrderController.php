<?php

namespace App\Http\Controllers;

use App\Domain\Cart\CartService;
use App\Domain\Orders\OrderService;
use App\Http\Requests\PlaceOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private CartService $cartService
    ) {}

    /**
     * Place a new order
     */
    public function store(PlaceOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->placeOrder(
                user: $request->user(),
                address: $request->validated()['address'],
                deliveryInstructions: $request->validated()['delivery_instructions'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'order_id' => $order->id,
                'redirect_url' => route('track.order', ['orderId' => $order->id])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get order details for tracking
     */
    public function show(UpdateOrderStatusRequest $request, int $orderId): View
    {
        $order = $this->orderService->getOrderWithDetails($orderId, $request->user());
        
        return view('orders.track', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(UpdateOrderStatusRequest $request, int $orderId): JsonResponse
    {
        try {
            $order = $this->orderService->getOrderWithDetails($orderId, $request->user());
            
            $this->orderService->updateStatus(
                order: $order,
                status: $request->validated()['status'],
                reason: $request->validated()['reason'] ?? null,
                actorId: $request->user()->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get user's order history
     */
    public function index(): View
    {
        $orders = $this->orderService->getUserOrders(auth()->user());
        
        return view('orders.history', compact('orders'));
    }
}
