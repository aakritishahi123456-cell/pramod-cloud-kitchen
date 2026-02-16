@extends('layouts.enhanced-app')

@section('title', 'Checkout - Pramod Kitchen')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
    <p class="text-gray-600">Complete your order details</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Checkout Form -->
    <div class="lg:col-span-2">
        <form wire:submit="placeOrder" class="space-y-6">
            <!-- Delivery Address -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Delivery Address</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Address</label>
                        <textarea wire:model="address" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                  rows="3" 
                                  placeholder="Enter your complete delivery address"
                                  required></textarea>
                        @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Instructions (Optional)</label>
                        <textarea wire:model="deliveryInstructions" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                  rows="2" 
                                  placeholder="Any special instructions for delivery?"></textarea>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" 
                               wire:model="phone" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                               placeholder="+977-XXXXXXXXXX"
                               required>
                        @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" 
                               wire:model="email" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                               placeholder="your@email.com"
                               required>
                        @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Method</h3>
                
                <div class="space-y-3">
                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" wire:model="paymentMethod" value="cod" class="mr-3" required>
                        <div class="flex-1">
                            <div class="flex items-center">
                                <i class="fas fa-money-bill-wave text-green-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-900">Cash on Delivery</p>
                                    <p class="text-sm text-gray-600">Pay when your order arrives</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" wire:model="paymentMethod" value="khalti" class="mr-3">
                        <div class="flex-1">
                            <div class="flex items-center">
                                <i class="fas fa-mobile-alt text-blue-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-900">Khalti</p>
                                    <p class="text-sm text-gray-600">Pay with Khalti digital wallet</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" wire:model="paymentMethod" value="esewa" class="mr-3">
                        <div class="flex-1">
                            <div class="flex items-center">
                                <i class="fas fa-qrcode text-purple-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-900">eSewa</p>
                                    <p class="text-sm text-gray-600">Pay with eSewa</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>

                @error('paymentMethod')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Place Order Button -->
            <button type="submit" 
                    class="w-full btn-primary py-4 text-lg font-semibold"
                    :disabled="isProcessing">
                <span wire:loading wire:target="placeOrder">
                    <i class="fas fa-spinner fa-spin mr-2"></i>Processing Order...
                </span>
                <span wire:loading.remove wire:target="placeOrder">
                    <i class="fas fa-check-circle mr-2"></i>Place Order
                </span>
            </button>
        </form>
    </div>

    <!-- Order Summary -->
    <div class="lg:col-span-1">
        <div class="card p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>
            
            <!-- Cart Items -->
            <div class="space-y-3 mb-4">
                @foreach($cartItems as $item)
                <div class="flex items-center space-x-3">
                    <img src="{{ $item->menuItem->primaryImage?->image_url ?? asset('images/food-placeholder.jpg') }}" 
                         alt="{{ $item->menuItem->name }}" 
                         class="w-12 h-12 object-cover rounded">
                    
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 text-sm">{{ $item->menuItem->name }}</p>
                        <p class="text-xs text-gray-600">Qty: {{ $item->quantity }}</p>
                    </div>
                    
                    <div class="text-right">
                        <p class="font-semibold text-gray-900">Rs. {{ number_format($item->price_snapshot * $item->quantity, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>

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

            <!-- Security Badge -->
            <div class="mt-4 text-center">
                <div class="flex items-center justify-center space-x-2 text-sm text-gray-600">
                    <i class="fas fa-shield-alt text-green-600"></i>
                    <span>Secure Checkout</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
