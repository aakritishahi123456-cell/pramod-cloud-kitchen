@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Order #{{ $order->id }}</h2>
    <a href="{{ route('admin.orders.index') }}" class="text-red-600 hover:text-red-800">
        ← Back to Orders
    </a>
</div>

<!-- Order Details -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Order Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Customer Info -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Name</p>
                    <p class="font-medium">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Phone</p>
                    <p class="font-medium">{{ $order->user->phone }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-medium">{{ $order->user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Order Time</p>
                    <p class="font-medium">{{ $order->created_at->format('M d, Y H:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $item->menuItem->primaryImage?->image_url ?? asset('images/placeholder.jpg') }}" 
                             alt="{{ $item->menuItem->name }}" 
                             class="w-12 h-12 object-cover rounded">
                        <div>
                            <p class="font-medium">{{ $item->menuItem->name }}</p>
                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-medium">Rs. {{ number_format($item->price, 2) }}</p>
                        <p class="text-sm text-gray-600">Total: Rs. {{ number_format($item->price * $item->quantity, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-4 pt-4 border-t">
                <div class="flex justify-between items-center">
                    <p class="text-lg font-semibold">Total Amount</p>
                    <p class="text-xl font-bold text-red-600">Rs. {{ number_format($order->total_amount, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Delivery Information -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Information</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Delivery Address</p>
                    <p class="font-medium">{{ $order->delivery_address }}</p>
                </div>
                @if($order->delivery_instructions)
                <div>
                    <p class="text-sm text-gray-600">Delivery Instructions</p>
                    <p class="font-medium">{{ $order->delivery_instructions }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Status Management -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Management</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600">Current Status</p>
                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                
                <button onclick="updateOrderStatus({{ $order->id }})" 
                        class="btn btn-primary w-full">
                    Update Status
                </button>
                
                <button onclick="resendNotification({{ $order->id }})" 
                        class="btn btn-secondary w-full">
                    Resend Notification
                </button>
            </div>
        </div>

        <!-- Rider Assignment -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Rider Assignment</h3>
            @if($order->rider)
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Assigned Rider</p>
                        <p class="font-medium">{{ $order->rider->name }}</p>
                        <p class="text-sm text-gray-600">{{ $order->rider->phone }}</p>
                    </div>
                </div>
            @else
                <button onclick="assignRider({{ $order->id }})" 
                        class="btn btn-primary w-full">
                    Assign Rider
                </button>
            @endif
        </div>

        <!-- Status History -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status History</h3>
            <div class="space-y-3">
                @foreach($order->statusLogs as $log)
                <div class="border-l-2 border-gray-300 pl-3">
                    <p class="text-sm font-medium">{{ ucfirst($log->new_status) }}</p>
                    <p class="text-xs text-gray-600">{{ $log->created_at->format('M d, H:i') }}</p>
                    @if($log->reason)
                    <p class="text-xs text-gray-500">{{ $log->reason }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateOrderStatus(orderId) {
        const status = prompt('Enter new status (pending, preparing, assigned, accepted, delivering, completed, cancelled):');
        if (status) {
            const reason = prompt('Enter reason (optional):');
            makeRequest(`/admin/orders/${orderId}/status`, {
                method: 'POST',
                body: JSON.stringify({ status: status, reason: reason || 'Updated by admin' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Order status updated successfully');
                    location.reload();
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                showError('Failed to update order status');
                console.error(error);
            });
        }
    }

    function resendNotification(orderId) {
        if (confirm('Resend notifications for this order?')) {
            makeRequest(`/admin/orders/${orderId}/resend-notification`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Notification resent successfully');
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                showError('Failed to resend notification');
                console.error(error);
            });
        }
    }

    function assignRider(orderId) {
        const riderId = prompt('Enter rider ID:');
        if (riderId) {
            makeRequest(`/admin/orders/${orderId}/assign-rider`, {
                method: 'POST',
                body: JSON.stringify({ rider_id: riderId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Rider assigned successfully');
                    location.reload();
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                showError('Failed to assign rider');
                console.error(error);
            });
        }
    }
</script>
@endsection
