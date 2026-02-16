@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Menu Management</h2>
    <button onclick="showCreateModal()" class="btn btn-primary">
        + Add Menu Item
    </button>
</div>

<!-- Filters -->
<div class="card p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-4">
        <select name="category" class="px-3 py-2 border rounded-lg">
            <option value="">All Categories</option>
            @foreach($categories as $category)
            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                {{ $category }}
            </option>
            @endforeach
        </select>
        
        <select name="availability" class="px-3 py-2 border rounded-lg">
            <option value="">All Items</option>
            <option value="1" {{ request('availability') == '1' ? 'selected' : '' }}>Available</option>
            <option value="0" {{ request('availability') == '0' ? 'selected' : '' }}>Unavailable</option>
        </select>
        
        <input type="text" name="search" placeholder="Search menu items..." 
               value="{{ request('search') }}" class="px-3 py-2 border rounded-lg flex-1">
        
        <button type="submit" class="btn btn-primary px-4 py-2">
            Search
        </button>
    </form>
</div>

<!-- Menu Items Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($menuItems as $item)
    <div class="card overflow-hidden">
        <div class="relative">
            <img src="{{ $item->primaryImage?->image_url ?? asset('images/placeholder.jpg') }}" 
                 alt="{{ $item->name }}" 
                 class="w-full h-48 object-cover">
            
            <!-- Availability Badge -->
            <div class="absolute top-2 right-2">
                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $item->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                </span>
            </div>
            
            <!-- Offer Badge -->
            @if($item->currentOffer)
            <div class="absolute top-2 left-2">
                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                    {{ $item->currentOffer->discount_type === 'percentage' ? $item->currentOffer->discount_value . '%' : 'Rs. ' . $item->currentOffer->discount_value }} OFF
                </span>
            </div>
            @endif
        </div>
        
        <div class="p-4">
            <div class="flex justify-between items-start mb-2">
                <h3 class="font-semibold text-gray-800">{{ $item->name }}</h3>
                <div class="flex space-x-1">
                    <button onclick="editMenuItem({{ $item->id }})" 
                            class="text-blue-600 hover:text-blue-800">
                        ✏️
                    </button>
                    <button onclick="toggleAvailability({{ $item->id }})" 
                            class="text-{{ $item->is_available ? 'yellow' : 'green' }}-600 hover:text-{{ $item->is_available ? 'yellow' : 'green' }}-800">
                        {{ $item->is_available ? '🔒' : '🔓' }}
                    </button>
                    <button onclick="deleteMenuItem({{ $item->id }})" 
                            class="text-red-600 hover:text-red-800">
                        🗑️
                    </button>
                </div>
            </div>
            
            <p class="text-sm text-gray-600 mb-2">{{ $item->short_description }}</p>
            
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-bold text-red-600">Rs. {{ number_format($item->price, 2) }}</p>
                    @if($item->currentOffer)
                    <p class="text-sm text-gray-500 line-through">Rs. {{ number_format($item->price, 2) }}</p>
                    @endif
                </div>
                <div class="text-xs text-gray-500">
                    <span class="inline-block px-2 py-1 bg-gray-100 rounded">
                        {{ $item->category }}
                    </span>
                </div>
            </div>
            
            <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
                <span>{{ $item->is_veg ? '🥬 Vegetarian' : '🍖 Non-Veg' }}</span>
                <span>🌶️ {{ ucfirst($item->spice_level) }}</span>
                <span>⭐ {{ $item->reviews_count ?? 0 }} reviews</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $menuItems->links() }}
</div>
@endsection

@section('scripts')
<script>
    function showCreateModal() {
        // Implementation for create modal
        alert('Create menu item modal - to be implemented');
    }

    function editMenuItem(itemId) {
        window.location.href = `/admin/menu/${itemId}`;
    }

    function toggleAvailability(itemId) {
        if (confirm('Toggle item availability?')) {
            makeRequest(`/admin/menu/${itemId}/toggle-availability`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess(data.message);
                    location.reload();
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                showError('Failed to toggle availability');
                console.error(error);
            });
        }
    }

    function deleteMenuItem(itemId) {
        if (confirm('Are you sure you want to delete this menu item?')) {
            makeRequest(`/admin/menu/${itemId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Menu item deleted successfully');
                    location.reload();
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                showError('Failed to delete menu item');
                console.error(error);
            });
        }
    }
</script>
@endsection
