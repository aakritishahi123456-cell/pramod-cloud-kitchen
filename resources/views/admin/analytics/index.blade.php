@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Analytics</h2>
    <div class="flex space-x-2">
        <button onclick="exportData('csv')" class="btn btn-secondary">
            Export CSV
        </button>
        <button onclick="exportData('json')" class="btn btn-secondary">
            Export JSON
        </button>
    </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-800">Rs. {{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="text-3xl">💰</div>
        </div>
    </div>

    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Orders</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</p>
            </div>
            <div class="text-3xl">📦</div>
        </div>
    </div>

    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Completed Orders</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalCompleted }}</p>
            </div>
            <div class="text-3xl">✅</div>
        </div>
    </div>

    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Avg Order Value</p>
                <p class="text-2xl font-bold text-gray-800">Rs. {{ number_format($averageOrderValue, 2) }}</p>
            </div>
            <div class="text-3xl">📊</div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Revenue Chart -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Trend</h3>
        <canvas id="revenueChart" width="400" height="200"></canvas>
    </div>

    <!-- Orders Trend -->
    <div class="card p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Orders Trend</h3>
        <canvas id="ordersChart" width="400" height="200"></canvas>
    </div>
</div>

<!-- Top Items -->
<div class="card p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Top Selling Items</h3>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Item Name</th>
                    <th class="text-left py-2">Quantity Sold</th>
                    <th class="text-left py-2">Revenue</th>
                    <th class="text-left py-2">Avg Rating</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topItems as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->name }}</td>
                    <td class="py-2">{{ number_format($item->quantity_sold) }}</td>
                    <td class="py-2">Rs. {{ number_format($item->revenue, 2) }}</td>
                    <td class="py-2">
                        @if($item->average_rating)
                            ⭐ {{ number_format($item->average_rating, 1) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json($revenueData->pluck('date')),
            datasets: [{
                label: 'Revenue',
                data: @json($revenueData->pluck('total_revenue')),
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rs. ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    const ordersChart = new Chart(ordersCtx, {
        type: 'bar',
        data: {
            labels: @json($orderTrends->pluck('date')),
            datasets: [{
                label: 'Completed',
                data: @json($orderTrends->pluck('completed_orders')),
                backgroundColor: '#10b981'
            }, {
                label: 'Cancelled',
                data: @json($orderTrends->pluck('cancelled_orders')),
                backgroundColor: '#ef4444'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    function exportData(format) {
        makeRequest(`/admin/analytics/export?format=${format}`, {
            method: 'GET'
        })
        .then(response => {
            if (format === 'csv') {
                return response.blob();
            }
            return response.json();
        })
        .then(data => {
            if (format === 'csv') {
                const url = window.URL.createObjectURL(data);
                const a = document.createElement('a');
                a.href = url;
                a.download = `analytics_export_${new Date().toISOString().split('T')[0]}.csv`;
                a.click();
            } else {
                const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `analytics_export_${new Date().toISOString().split('T')[0]}.json`;
                a.click();
            }
        })
        .catch(error => {
            showError('Failed to export data');
            console.error(error);
        });
    }
</script>
@endsection
