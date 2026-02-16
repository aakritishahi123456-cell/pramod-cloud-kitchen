@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Order Management</h2>
</div>

<!-- Filters -->
<div class="card p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="status" class="px-3 py-2 border rounded-lg">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>Preparing</option>
            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
            <option value="delivering" {{ request('status') == 'delivering' ? 'selected' : '' }}>Delivering</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        
        <input type="text" name="search" placeholder="Search by Order ID or Phone" 
               value="{{ request('search') }}" class="px-3 py-2 border rounded-lg flex-1">
        
        <button type="submit" class="btn btn-primary px-4 py-2">
            Search
        </button>
    </form>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rider</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($orders as $order)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-red-600 hover:text-red-800">
                            #{{ $order->id }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $order->user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $order->user->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rs. {{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $order->rider ? $order->rider->name : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $order->created_at->format('M d, H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex space-x-2">
                            <button onclick="showOrderDetails({{ $order->id }})" 
                                    class="text-blue-600 hover:text-blue-800 text-sm">
                                View
                            </button>
                            <button onclick="updateOrderStatus({{ $order->id }})" 
                                    class="text-green-600 hover:text-green-800 text-sm">
                                Status
                            </button>
                            <button onclick="resendNotification({{ $order->id }})" 
                                    class="text-purple-600 hover:text-purple-800 text-sm">
                                Notify
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t">
        {{ $orders->links() }}
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showOrderDetails(orderId) {
        window.location.href = `/admin/orders/${orderId}`;
    }

    function updateOrderStatus(orderId) {
        const status = prompt('Enter new status (pending, preparing, assigned, accepted, delivering, completed, cancelled):');
        if (status) {
            makeRequest(`/admin/orders/${orderId}/status`, {
                method: 'POST',
                body: JSON.stringify({ status: status, reason: 'Updated by admin' })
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
</script>
@endsection
