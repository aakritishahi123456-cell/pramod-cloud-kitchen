@extends('layouts.enhanced-app')

@section('title', 'Shopping Cart - Pramod Kitchen')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
    <p class="text-gray-600">Review your order and proceed to checkout</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Cart Items -->
    <div class="lg:col-span-2">
        @if($cartItems->isNotEmpty())
        <div class="space-y-4">
            @foreach($cartItems as $item)
            <div class="card p-4">
                <div class="flex items-center space-x-4">
                    <!-- Item Image -->
                    <img src="{{ $item->menuItem->primaryImage?->image_url ?? asset('images/food-placeholder.jpg') }}" 
                         alt="{{ $item->menuItem->name }}" 
                         class="w-20 h-20 object-cover rounded-lg">

                    <!-- Item Details -->
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $item->menuItem->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $item->menuItem->short_description }}</p>
                        <div class="flex items-center space-x-2 mt-2">
                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">
                                {{ ucfirst($item->menuItem->category) }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $item->menuItem->is_veg ? '🥬 Vegetarian' : '🍖 Non-Veg' }}
                            </span>
                        </div>
                    </div>

                    <!-- Quantity and Price -->
                    <div class="text-right">
                        <div class="flex items-center space-x-2 mb-2">
                            <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" 
                                    class="btn-secondary px-3 py-1 rounded-lg"
                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="font-semibold px-3">{{ $item->quantity }}</span>
                            <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" 
                                    class="btn-secondary px-3 py-1 rounded-lg">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <p class="font-bold text-gray-900">Rs. {{ number_format($item->price_snapshot * $item->quantity, 2) }}</p>
                        <p class="text-sm text-gray-500">Rs. {{ number_format($item->price_snapshot, 2) }} each</p>
                    </div>

                    <!-- Remove Button -->
                    <button onclick="removeFromCart({{ $item->id }})" 
                            class="text-red-500 hover:text-red-700 p-2">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Your cart is empty</h3>
            <p class="text-gray-500 mb-6">Add some delicious items to get started!</p>
            <a href="{{ route('menu') }}" class="btn-primary px-6 py-3">
                Browse Menu
            </a>
        </div>
        @endif
    </div>

    <!-- Order Summary -->
    <div class="lg:col-span-1">
        @if($cartItems->isNotEmpty())
        <div class="card p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
            
            <!-- Price Breakdown -->
            <div class="price-breakdown">
                <div class="price-row">
                    <span>Subtotal</span>
                    <span>Rs. {{ number_format($subtotal, 2) }}</span>
                </div>
                
                @if($discount > 0)
                <div class="price-row text-green-600">
                    <span>Discount</span>
                    <span>-Rs. {{ number_format($discount, 2) }}</span>
                </div>
                @endif
                
                <div class="price-row">
                    <span>Delivery Fee</span>
                    <span>Rs. {{ number_format($deliveryFee, 2) }}</span>
                </div>
                
                <div class="price-row total">
                    <span>Total</span>
                    <span>Rs. {{ number_format($total, 2) }}</span>
                </div>
            </div>

            <!-- Delivery ETA -->
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-clock text-blue-600"></i>
                    <span class="text-sm text-blue-800">
                        Estimated delivery: <strong>{{ $eta ?? '30-45 minutes' }}</strong>
                    </span>
                </div>
            </div>

            <!-- Checkout Button -->
            <button onclick="proceedToCheckout()" class="w-full btn-primary py-3 mt-6">
                Proceed to Checkout
            </button>

            <!-- Continue Shopping -->
            <a href="{{ route('menu') }}" class="block text-center text-gray-600 hover:text-gray-800 mt-4">
                Continue Shopping
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateQuantity(itemId, newQuantity) {
        if (newQuantity < 1) return;

        fetch(`/cart/update/${itemId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: newQuantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload(); // Reload to update prices
            } else {
                showError(data.message || 'Failed to update quantity');
            }
        })
        .catch(error => {
            showError('Failed to update quantity');
        });
    }

    function removeFromCart(itemId) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            fetch(`/cart/remove/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload to update cart
                } else {
                    showError(data.message || 'Failed to remove item');
                }
            })
            .catch(error => {
                showError('Failed to remove item');
            });
        }
    }

    function proceedToCheckout() {
        window.location.href = '{{ route("checkout") }}';
    }
</script>
@endsection
