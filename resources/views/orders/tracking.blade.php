@extends('layouts.enhanced-app')

@section('title', 'Order Tracking - Pramod Kitchen')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Track Your Order</h1>
    <p class="text-gray-600">Follow your food's journey to your doorstep</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Details -->
    <div class="lg:col-span-2">
        <div class="card p-6 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Order #{{ $order->id }}</h2>
                    <p class="text-gray-600">Placed on {{ $order->created_at->format('M d, Y H:i A') }}</p>
                </div>
                <div class="text-right">
                    <span class="eta-badge">
                        <i class="fas fa-clock mr-1"></i>
                        ETA: {{ $eta ?? '30-45 min' }}
                    </span>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Status</h3>
                <div class="timeline">
                    @foreach($timeline as $index => $event)
                    <div class="timeline-item {{ $event['completed'] ? 'completed' : ($event['active'] ? 'active' : '') }}">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $event['title'] }}</h4>
                                <p class="text-sm text-gray-600">{{ $event['description'] }}</p>
                                @if($event['time'])
                                <p class="text-xs text-gray-500 mt-1">{{ $event['time'] }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <i class="{{ $event['icon'] }} text-2xl {{ $event['completed'] ? 'text-green-600' : ($event['active'] ? 'text-blue-600' : 'text-gray-400') }}"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Items -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
                        <img src="{{ $item->menuItem->primaryImage?->image_url ?? asset('images/food-placeholder.jpg') }}" 
                             alt="{{ $item->menuItem->name }}" 
                             class="w-16 h-16 object-cover rounded-lg">
                        
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $item->menuItem->name }}</h4>
                            <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                        </div>
                        
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">Rs. {{ number_format($item->price * $item->quantity, 2) }}</p>
                            <p class="text-sm text-gray-500">Rs. {{ number_format($item->price, 2) }} each</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Delivery Information -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Delivery Information</h3>
            <div class="space-y-3">
                <div class="flex items-start space-x-3">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1"></i>
                    <div>
                        <p class="font-medium text-gray-900">Delivery Address</p>
                        <p class="text-gray-600">{{ $order->delivery_address }}</p>
                    </div>
                </div>
                
                @if($order->delivery_instructions)
                <div class="flex items-start space-x-3">
                    <i class="fas fa-sticky-note text-gray-400 mt-1"></i>
                    <div>
                        <p class="font-medium text-gray-900">Delivery Instructions</p>
                        <p class="text-gray-600">{{ $order->delivery_instructions }}</p>
                    </div>
                </div>
                @endif

                @if($order->rider)
                <div class="flex items-start space-x-3">
                    <i class="fas fa-motorcycle text-gray-400 mt-1"></i>
                    <div>
                        <p class="font-medium text-gray-900">Delivery Rider</p>
                        <p class="text-gray-600">{{ $order->rider->name }}</p>
                        <p class="text-sm text-gray-500">{{ $order->rider->phone }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="lg:col-span-1">
        <div class="card p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
            
            <!-- Price Breakdown -->
            <div class="price-breakdown">
                <div class="price-row">
                    <span>Subtotal</span>
                    <span>Rs. {{ number_format($order->total_amount - 30, 2) }}</span>
                </div>
                <div class="price-row">
                    <span>Delivery Fee</span>
                    <span>Rs. 30.00</span>
                </div>
                <div class="price-row total">
                    <span>Total Paid</span>
                    <span>Rs. {{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-credit-card text-gray-600"></i>
                    <span class="text-sm text-gray-800">
                        Paid via <strong>{{ ucfirst($order->payment_method) }}</strong>
                    </span>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="mt-6">
                <h4 class="font-medium text-gray-900 mb-3">Need Help?</h4>
                <div class="space-y-2">
                    <a href="tel:+9779876543210" class="flex items-center space-x-2 text-gray-600 hover:text-gray-900">
                        <i class="fas fa-phone"></i>
                        <span class="text-sm">+977-9876543210</span>
                    </a>
                    <a href="mailto:support@pramodkitchen.com" class="flex items-center space-x-2 text-gray-600 hover:text-gray-900">
                        <i class="fas fa-envelope"></i>
                        <span class="text-sm">support@pramodkitchen.com</span>
                    </a>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 space-y-3">
                @if($order->status === 'delivered')
                <button onclick="reorderItems()" class="w-full btn-primary py-3">
                    <i class="fas fa-redo mr-2"></i>Reorder Items
                </button>
                @endif
                
                <button onclick="downloadReceipt()" class="w-full btn-secondary py-3">
                    <i class="fas fa-download mr-2"></i>Download Receipt
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Simulated timeline data - in real app, this would come from the backend
    const timelineData = @json($timeline ?? []);

    function reorderItems() {
        // Add all items from this order to cart
        const orderItems = @json($order->items->pluck('menu_item_id'));
        
        orderItems.forEach(itemId => {
            fetch(`/cart/add/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ quantity: 1 })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Items added to cart!');
                }
            });
        });
        
        setTimeout(() => {
            window.location.href = '/cart';
        }, 1000);
    }

    function downloadReceipt() {
        // Generate and download receipt
        const receiptContent = `
            ORDER RECEIPT
            =================
            Order #: {{ $order->id }}
            Date: {{ $order->created_at->format('M d, Y H:i A') }}
            Status: {{ ucfirst($order->status) }}
            
            ITEMS:
            @foreach($order->items as $item)
            {{ $item->menuItem->name }} x{{ $item->quantity }} - Rs.{{ number_format($item->price * $item->quantity, 2) }}
            @endforeach
            
            Subtotal: Rs.{{ number_format($order->total_amount - 30, 2) }}
            Delivery: Rs.30.00
            Total: Rs.{{ number_format($order->total_amount, 2) }}
            
            Thank you for ordering from Pramod Kitchen!
        `;
        
        const blob = new Blob([receiptContent], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `receipt_order_{{ $order->id }}.txt`;
        a.click();
    }
</script>
@endsection
