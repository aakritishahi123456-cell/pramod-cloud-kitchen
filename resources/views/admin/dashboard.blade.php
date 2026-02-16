@extends('admin.layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Orders Today -->
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Orders Today</p>
                <p class="text-2xl font-bold text-gray-800">{{ $metrics['orders_today'] }}</p>
            </div>
            <div class="text-3xl">📦</div>
        </div>
    </div>

    <!-- Revenue Today -->
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Revenue Today</p>
                <p class="text-2xl font-bold text-gray-800">Rs. {{ number_format($metrics['revenue_today'], 2) }}</p>
            </div>
            <div class="text-3xl">💰</div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Pending Orders</p>
                <p class="text-2xl font-bold text-gray-800">{{ $metrics['pending_orders'] }}</p>
            </div>
            <div class="text-3xl">⏳</div>
        </div>
    </div>

    <!-- Active Riders -->
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Active Riders</p>
                <p class="text-2xl font-bold text-gray-800">{{ $metrics['active_riders'] }}</p>
            </div>
            <div class="text-3xl">🏍️</div>
        </div>
    </div>
</div>

<!-- Last 7 Days Chart -->
<div class="card p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Last 7 Days Overview</h3>
    <canvas id="weeklyChart" width="400" height="100"></canvas>
</div>

<!-- Recent Orders -->
<div class="card p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-red-600 hover:text-red-800 text-sm">
            View All
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Order ID</th>
                    <th class="text-left py-2">Customer</th>
                    <th class="text-left py-2">Amount</th>
                    <th class="text-left py-2">Status</th>
                    <th class="text-left py-2">Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr class="border-b">
                    <td class="py-2">#{{ $order->id }}</td>
                    <td class="py-2">{{ $order->user->name }}</td>
                    <td class="py-2">Rs. {{ number_format($order->total_amount, 2) }}</td>
                    <td class="py-2">
                        <span class="status-badge status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="py-2">{{ $order->created_at->format('H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Weekly Chart
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    const weeklyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($last7Days->pluck('date')),
            datasets: [{
                label: 'Orders',
                data: @json($last7Days->pluck('orders')),
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                tension: 0.1
            }, {
                label: 'Revenue',
                data: @json($last7Days->pluck('revenue')),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                },
            }
        }
    });

    // Auto-refresh metrics every 30 seconds
    setInterval(() => {
        makeRequest('{{ route("admin.metrics") }}')
            .then(response => response.json())
            .then(data => {
                // Update metrics display
                document.querySelector('.grid .card:nth-child(1) .text-2xl').textContent = data.total_orders;
                document.querySelector('.grid .card:nth-child(2) .text-2xl').textContent = 'Rs. ' + data.revenue.toFixed(2);
                document.querySelector('.grid .card:nth-child(3) .text-2xl').textContent = data.pending_orders;
            })
            .catch(error => console.error('Error updating metrics:', error));
    }, 30000);
</script>
@endsection
