@extends('layouts.enhanced-app')

@section('title', 'Menu - Pramod Kitchen')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Our Menu</h1>
    <p class="text-gray-600">Delicious food made with fresh ingredients, delivered to your doorstep</p>
</div>

<!-- Category Navigation -->
<div class="mb-8">
    <div class="flex flex-wrap gap-3 mb-6" id="categoryFilters">
        <button class="category-pill active" data-category="all">
            <i class="fas fa-utensils mr-2"></i>All Items
        </button>
        @foreach($categories as $category)
        <button class="category-pill" data-category="{{ $category }}">
            {{ ucfirst($category) }}
        </button>
        @endforeach
    </div>
</div>

<!-- Menu Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="menuGrid">
    @foreach($menuItems as $item)
    <div class="menu-item card overflow-hidden" data-category="{{ $item->category }}" data-popularity="{{ $item->order_count ?? 0 }}">
        <!-- Badges -->
        @if($item->currentOffer)
        <span class="badge-offer">
            {{ $item->currentOffer->discount_type === 'percentage' ? $item->currentOffer->discount_value . '%' : 'Rs. ' . $item->currentOffer->discount_value }} OFF
        </span>
        @endif
        
        @if(($item->order_count ?? 0) > 10)
        <span class="badge-popular">
            <i class="fas fa-fire mr-1"></i>Popular
        </span>
        @endif

        <!-- Food Image -->
        <div class="relative overflow-hidden">
            <img src="{{ $item->primaryImage?->image_url ?? asset('images/food-placeholder.jpg') }}" 
                 alt="{{ $item->name }}" 
                 class="food-image w-full">
            
            <!-- Availability Status -->
            @if(!$item->is_available)
            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                <span class="text-white font-semibold">Currently Unavailable</span>
            </div>
            @endif
        </div>

        <!-- Item Details -->
        <div class="p-4">
            <div class="flex justify-between items-start mb-2">
                <h3 class="font-semibold text-gray-900 text-lg">{{ $item->name }}</h3>
                <div class="text-right">
                    @if($item->currentOffer)
                    <p class="text-sm text-gray-500 line-through">Rs. {{ number_format($item->price, 2) }}</p>
                    <p class="font-bold text-red-600">Rs. {{ number_format($item->effective_price, 2) }}</p>
                    @else
                    <p class="font-bold text-gray-900">Rs. {{ number_format($item->price, 2) }}</p>
                    @endif
                </div>
            </div>

            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $item->short_description }}</p>

            <!-- Rating and Category -->
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-2">
                    <div class="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= ($item->average_rating ?? 0) ? '' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-600">({{ $item->reviews_count ?? 0 }})</span>
                </div>
                <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">
                    {{ ucfirst($item->category) }}
                </span>
            </div>

            <!-- Dietary Info -->
            <div class="flex items-center space-x-3 text-xs text-gray-500 mb-3">
                <span>{{ $item->is_veg ? '🥬 Vegetarian' : '🍖 Non-Veg' }}</span>
                <span>🌶️ {{ ucfirst($item->spice_level) }}</span>
                @if($item->prep_time)
                <span>⏱️ {{ $item->prep_time }} mins</span>
                @endif
            </div>

            <!-- Add to Cart Button -->
            <button onclick="addToCart({{ $item->id }})" 
                    class="w-full btn-primary py-2 flex items-center justify-center space-x-2 {{ !$item->is_available ? 'opacity-50 cursor-not-allowed' : '' }}"
                    {{ !$item->is_available ? 'disabled' : '' }}>
                <i class="fas fa-plus"></i>
                <span>Add to Cart</span>
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Empty State -->
@if($menuItems->isEmpty())
<div class="text-center py-12">
    <i class="fas fa-utensils text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-600 mb-2">No menu items available</h3>
    <p class="text-gray-500">Check back later for delicious options!</p>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Category filtering
    const categoryButtons = document.querySelectorAll('.category-pill');
    const menuItems = document.querySelectorAll('.menu-item');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active state
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const selectedCategory = this.dataset.category;
            
            // Filter items
            menuItems.forEach(item => {
                if (selectedCategory === 'all' || item.dataset.category === selectedCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Add to cart functionality
    function addToCart(itemId) {
        const button = event.target.closest('button');
        if (button.disabled) return;

        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Adding...';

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
                showSuccess('Item added to cart!');
                updateCartCount(data.cart_count);
                
                // Reset button
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-plus mr-2"></i>Add to Cart';
            } else {
                showError(data.message || 'Failed to add item to cart');
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-plus mr-2"></i>Add to Cart';
            }
        })
        .catch(error => {
            showError('Failed to add item to cart');
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-plus mr-2"></i>Add to Cart';
        });
    }

    // Initialize cart count from session
    document.addEventListener('DOMContentLoaded', function() {
        const cartCount = {{ session('cart_count', 0) }};
        updateCartCount(cartCount);
    });
</script>
@endsection
