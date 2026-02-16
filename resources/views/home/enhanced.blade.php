@extends('layouts.enhanced-app')

@section('title', 'Home - Pramod Kitchen')

@section('content')
<!-- Hero Section -->
<div class="mb-12">
    <div class="card p-8 md:p-12 text-center bg-gradient-to-r from-green-50 to-blue-50">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            Delicious Food, <span class="text-green-600">Fast Delivery</span>
        </h1>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Craving something tasty? We've got you covered with fresh, delicious meals delivered right to your doorstep in Birendranagar.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('menu') }}" class="btn-primary px-8 py-4 text-lg">
                <i class="fas fa-utensils mr-2"></i>Order Now
            </a>
            <a href="#" class="btn-secondary px-8 py-4 text-lg">
                <i class="fas fa-phone mr-2"></i>Call Us
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="mb-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-6 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-clock text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">30-Min Delivery</h3>
            <p class="text-gray-600">Fast delivery to your location within 30 minutes</p>
        </div>
        
        <div class="card p-6 text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-leaf text-blue-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Fresh Ingredients</h3>
            <p class="text-gray-600">Only the freshest, locally sourced ingredients</p>
        </div>
        
        <div class="card p-6 text-center">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-star text-purple-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Best Quality</h3>
            <p class="text-gray-600">Hygienic preparation and quality packaging</p>
        </div>
    </div>
</div>

<!-- Popular Items Section -->
<div class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Popular Items</h2>
        <a href="{{ route('menu') }}" class="text-green-600 hover:text-green-700 font-medium">
            View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($popularItems ?? [] as $item)
        <div class="card overflow-hidden">
            <!-- Popular Badge -->
            <span class="badge-popular">
                <i class="fas fa-fire mr-1"></i>Popular
            </span>

            <!-- Food Image -->
            <div class="relative overflow-hidden">
                <img src="{{ $item->primaryImage?->image_url ?? asset('images/food-placeholder.jpg') }}" 
                     alt="{{ $item->name }}" 
                     class="food-image w-full">
            </div>

            <!-- Item Details -->
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-semibold text-gray-900">{{ $item->name }}</h3>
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

                <!-- Rating -->
                <div class="flex items-center space-x-2 mb-3">
                    <div class="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= ($item->average_rating ?? 0) ? '' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-600">({{ $item->reviews_count ?? 0 }})</span>
                </div>

                <!-- Add to Cart Button -->
                <button onclick="addToCart({{ $item->id }})" 
                        class="w-full btn-primary py-2 flex items-center justify-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Add to Cart</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Categories Section -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Category</h2>
    
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach($categories ?? [] as $category)
        <a href="{{ route('menu', ['category' => $category]) }}" 
           class="card p-4 text-center hover:shadow-lg transition-shadow">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas {{ $categoryIcons[$category] ?? 'fa-utensils' }} text-green-600"></i>
            </div>
            <p class="font-medium text-gray-900">{{ ucfirst($category) }}</p>
        </a>
        @endforeach
    </div>
</div>

<!-- Testimonials Section -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">What Our Customers Say</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-6">
            <div class="flex items-center mb-4">
                <div class="star-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">"Amazing food and super fast delivery! The momos are the best I've had in Birendranagar."</p>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gray-300 rounded-full mr-3"></div>
                <div>
                    <p class="font-medium text-gray-900">Ramesh Sharma</p>
                    <p class="text-sm text-gray-600">Student</p>
                </div>
            </div>
        </div>
        
        <div class="card p-6">
            <div class="flex items-center mb-4">
                <div class="star-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">"Great quality food at student-friendly prices. The delivery is always on time!"</p>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gray-300 rounded-full mr-3"></div>
                <div>
                    <p class="font-medium text-gray-900">Sita Thapa</p>
                    <p class="text-sm text-gray-600">Student</p>
                </div>
            </div>
        </div>
        
        <div class="card p-6">
            <div class="flex items-center mb-4">
                <div class="star-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <p class="text-gray-600 mb-4">"My go-to food delivery app! Always fresh, always delicious. Highly recommend!"</p>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gray-300 rounded-full mr-3"></div>
                <div>
                    <p class="font-medium text-gray-900">Amit Gurung</p>
                    <p class="text-sm text-gray-600">Student</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Category icons mapping
    const categoryIcons = {
        'momo': 'fa-drumstick-bite',
        'chowmein': 'fa-bowl-food',
        'beverages': 'fa-mug-hot',
        'snacks': 'fa-cookie',
        'rice': 'fa-bowl-rice',
        'curry': 'fa-pepper-hot'
    };

    function addToCart(itemId) {
        const button = event.target.closest('button');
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
