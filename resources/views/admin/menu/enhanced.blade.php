@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Menu Management</h2>
    <button onclick="openCreateModal()" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i>Add New Item
    </button>
</div>

<!-- Filters and Search -->
<div class="card p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <input type="text" id="searchInput" placeholder="Search items..." 
                   class="w-full px-3 py-2 border rounded-lg">
        </div>
        <div>
            <select id="categoryFilter" class="w-full px-3 py-2 border rounded-lg">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <select id="availabilityFilter" class="w-full px-3 py-2 border rounded-lg">
                <option value="">All Items</option>
                <option value="1">Available</option>
                <option value="0">Unavailable</option>
            </select>
        </div>
        <div>
            <select id="discountFilter" class="w-full px-3 py-2 border rounded-lg">
                <option value="">All Items</option>
                <option value="has_discount">Has Discount</option>
                <option value="no_discount">No Discount</option>
            </select>
        </div>
    </div>
</div>

<!-- Menu Items Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="menuGrid">
    @foreach($menuItems as $item)
    <div class="card overflow-hidden" data-item-id="{{ $item->id }}">
        <!-- Item Images -->
        <div class="relative h-48 bg-gray-100">
            @if($item->images->isNotEmpty())
            <div class="relative h-full">
                <img src="{{ $item->images->first()->image_url }}" 
                     alt="{{ $item->name }}" 
                     class="w-full h-full object-cover">
                
                <!-- Image Navigation -->
                @if($item->images->count() > 1)
                <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex space-x-1">
                    @foreach($item->images as $index => $image)
                    <button onclick="showImage({{ $item->id }}, {{ $index }})" 
                            class="w-2 h-2 bg-white rounded-full {{ $index == 0 ? 'bg-opacity-100' : 'bg-opacity-50' }}"></button>
                    @endforeach
                </div>
                @endif
            </div>
            @else
            <div class="flex items-center justify-center h-full">
                <i class="fas fa-image text-gray-400 text-4xl"></i>
            </div>
            @endif

            <!-- Status Badges -->
            @if(!$item->is_available)
            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs">
                Unavailable
            </div>
            @endif
            
            @if($item->currentOffer)
            <div class="absolute top-2 right-2 bg-orange-500 text-white px-2 py-1 rounded text-xs">
                {{ $item->currentOffer->discount_type === 'percentage' ? $item->currentOffer->discount_value . '%' : 'Rs. ' . $item->currentOffer->discount_value }} OFF
            </div>
            @endif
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

            <p class="text-gray-600 text-sm mb-2 line-clamp-2">{{ $item->short_description }}</p>

            <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                <span>{{ $item->is_veg ? '🥬 Vegetarian' : '🍖 Non-Veg' }}</span>
                <span>{{ ucfirst($item->category) }}</span>
                <span>{{ $item->prep_time ?? 'N/A' }} mins</span>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-2">
                <button onclick="editItem({{ $item->id }})" 
                        class="flex-1 btn btn-secondary py-1 text-sm">
                    <i class="fas fa-edit mr-1"></i>Edit
                </button>
                <button onclick="toggleAvailability({{ $item->id }})" 
                        class="flex-1 btn btn-secondary py-1 text-sm">
                    <i class="fas fa-power-off mr-1"></i>{{ $item->is_available ? 'Disable' : 'Enable' }}
                </button>
                <button onclick="deleteItem({{ $item->id }})" 
                        class="btn btn-danger py-1 text-sm">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Create/Edit Item Modal -->
<div id="itemModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900" id="modalTitle">Add New Item</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="itemForm" enctype="multipart/form-data">
                    <input type="hidden" id="itemId" name="id">
                    
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Item Name *</label>
                            <input type="text" id="itemName" name="name" required
                                   class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select id="itemCategory" name="category" required
                                    class="w-full px-3 py-2 border rounded-lg">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Descriptions -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Short Description *</label>
                        <textarea id="shortDescription" name="short_description" rows="2" required
                                  class="w-full px-3 py-2 border rounded-lg"
                                  placeholder="Brief description for menu display"></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Description</label>
                        <textarea id="fullDescription" name="full_description" rows="4"
                                  class="w-full px-3 py-2 border rounded-lg"
                                  placeholder="Detailed description for item page"></textarea>
                    </div>

                    <!-- Pricing and Options -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price (Rs.) *</label>
                            <input type="number" id="price" name="price" step="0.01" required
                                   class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prep Time (minutes)</label>
                            <input type="number" id="prepTime" name="prep_time"
                                   class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Spice Level</label>
                            <select id="spiceLevel" name="spice_level"
                                    class="w-full px-3 py-2 border rounded-lg">
                                <option value="mild">Mild</option>
                                <option value="medium">Medium</option>
                                <option value="hot">Hot</option>
                                <option value="extra_hot">Extra Hot</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dietary Options -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Dietary Type</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" id="isVeg" name="is_veg" value="1"
                                           class="mr-2">
                                    <span>Vegetarian</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" id="isGlutenFree" name="is_gluten_free" value="1"
                                           class="mr-2">
                                    <span>Gluten Free</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" id="isDairyFree" name="is_dairy_free" value="1"
                                           class="mr-2">
                                    <span>Dairy Free</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Availability</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" id="isAvailable" name="is_available" value="1" checked
                                           class="mr-2">
                                    <span>Available for Order</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" id="isFeatured" name="is_featured" value="1"
                                           class="mr-2">
                                    <span>Featured Item</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Images</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                            <input type="file" id="imageUpload" name="images[]" multiple accept="image/*"
                                   class="hidden">
                            <label for="imageUpload" class="cursor-pointer">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-600">Click to upload images or drag and drop</p>
                                <p class="text-sm text-gray-500">PNG, JPG, GIF up to 10MB each</p>
                            </label>
                        </div>
                        <div id="imagePreview" class="grid grid-cols-4 gap-4 mt-4"></div>
                    </div>

                    <!-- Discount Section -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-lg font-medium text-gray-900">Discount Settings</h4>
                            <label class="flex items-center">
                                <input type="checkbox" id="hasDiscount" name="has_discount" value="1"
                                       class="mr-2">
                                <span>Add Discount</span>
                            </label>
                        </div>
                        
                        <div id="discountFields" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Discount Type</label>
                                    <select id="discountType" name="discount_type"
                                            class="w-full px-3 py-2 border rounded-lg">
                                        <option value="percentage">Percentage (%)</option>
                                        <option value="fixed">Fixed Amount (Rs.)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Discount Value</label>
                                    <input type="number" id="discountValue" name="discount_value" step="0.01"
                                           class="w-full px-3 py-2 border rounded-lg">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                    <input type="datetime-local" id="discountStart" name="discount_start"
                                           class="w-full px-3 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                    <input type="datetime-local" id="discountEnd" name="discount_end"
                                           class="w-full px-3 py-2 border rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeModal()" 
                                class="btn btn-secondary px-6 py-2">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="btn btn-primary px-6 py-2">
                            <i class="fas fa-save mr-2"></i>Save Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentImages = [];
    let deletedImages = [];

    // Modal functions
    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Add New Item';
        document.getElementById('itemForm').reset();
        document.getElementById('itemId').value = '';
        document.getElementById('imagePreview').innerHTML = '';
        currentImages = [];
        deletedImages = [];
        document.getElementById('itemModal').classList.remove('hidden');
    }

    function editItem(itemId) {
        fetch(`/admin/menu/${itemId}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Item';
                document.getElementById('itemId').value = data.id;
                document.getElementById('itemName').value = data.name;
                document.getElementById('itemCategory').value = data.category;
                document.getElementById('shortDescription').value = data.short_description;
                document.getElementById('fullDescription').value = data.full_description || '';
                document.getElementById('price').value = data.price;
                document.getElementById('prepTime').value = data.prep_time || '';
                document.getElementById('spiceLevel').value = data.spice_level || 'medium';
                document.getElementById('isVeg').checked = data.is_veg;
                document.getElementById('isGlutenFree').checked = data.is_gluten_free || false;
                document.getElementById('isDairyFree').checked = data.is_dairy_free || false;
                document.getElementById('isAvailable').checked = data.is_available;
                document.getElementById('isFeatured').checked = data.is_featured || false;
                
                // Load existing images
                currentImages = data.images || [];
                displayImages();
                
                // Load discount if exists
                if (data.currentOffer) {
                    document.getElementById('hasDiscount').checked = true;
                    document.getElementById('discountType').value = data.currentOffer.discount_type;
                    document.getElementById('discountValue').value = data.currentOffer.discount_value;
                    document.getElementById('discountStart').value = data.currentOffer.start_date;
                    document.getElementById('discountEnd').value = data.currentOffer.end_date;
                    document.getElementById('discountFields').classList.remove('hidden');
                }
                
                document.getElementById('itemModal').classList.remove('hidden');
            })
            .catch(error => {
                showError('Failed to load item data');
            });
    }

    function closeModal() {
        document.getElementById('itemModal').classList.add('hidden');
    }

    // Image handling
    document.getElementById('imageUpload').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentImages.push({
                        file: file,
                        url: e.target.result,
                        isNew: true
                    });
                    displayImages();
                };
                reader.readAsDataURL(file);
            }
        });
    });

    function displayImages() {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        currentImages.forEach((image, index) => {
            const div = document.createElement('div');
            div.className = 'relative group';
            div.innerHTML = `
                <img src="${image.url}" alt="Preview" class="w-full h-24 object-cover rounded">
                <button type="button" onclick="removeImage(${index})" 
                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <i class="fas fa-times text-xs"></i>
                </button>
                ${image.is_primary ? '<div class="absolute bottom-1 left-1 bg-green-500 text-white text-xs px-2 py-1 rounded">Primary</div>' : ''}
            `;
            preview.appendChild(div);
        });
    }

    function removeImage(index) {
        const image = currentImages[index];
        if (!image.isNew) {
            deletedImages.push(image.id);
        }
        currentImages.splice(index, 1);
        displayImages();
    }

    // Discount toggle
    document.getElementById('hasDiscount').addEventListener('change', function() {
        const fields = document.getElementById('discountFields');
        if (this.checked) {
            fields.classList.remove('hidden');
        } else {
            fields.classList.add('hidden');
        }
    });

    // Form submission
    document.getElementById('itemForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData();
        const itemId = document.getElementById('itemId').value;
        
        // Add form fields
        const formElements = this.elements;
        for (let element of formElements) {
            if (element.name && element.type !== 'file') {
                formData.append(element.name, element.value);
            }
        }
        
        // Add new images
        currentImages.forEach(image => {
            if (image.isNew && image.file) {
                formData.append('images[]', image.file);
            }
        });
        
        // Add deleted images
        deletedImages.forEach(imageId => {
            formData.append('deleted_images[]', imageId);
        });
        
        const url = itemId ? `/admin/menu/${itemId}` : '/admin/menu';
        const method = itemId ? 'PUT' : 'POST';
        
        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(itemId ? 'Item updated successfully!' : 'Item created successfully!');
                closeModal();
                location.reload();
            } else {
                showError(data.message || 'Failed to save item');
            }
        })
        .catch(error => {
            showError('Failed to save item');
        });
    });

    // Toggle availability
    function toggleAvailability(itemId) {
        fetch(`/admin/menu/${itemId}/toggle-availability`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Item availability updated!');
                location.reload();
            } else {
                showError(data.message || 'Failed to update availability');
            }
        })
        .catch(error => {
            showError('Failed to update availability');
        });
    }

    // Delete item
    function deleteItem(itemId) {
        if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
            fetch(`/admin/menu/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Item deleted successfully!');
                    location.reload();
                } else {
                    showError(data.message || 'Failed to delete item');
                }
            })
            .catch(error => {
                showError('Failed to delete item');
            });
        }
    }

    // Search and filter
    document.getElementById('searchInput').addEventListener('input', filterItems);
    document.getElementById('categoryFilter').addEventListener('change', filterItems);
    document.getElementById('availabilityFilter').addEventListener('change', filterItems);
    document.getElementById('discountFilter').addEventListener('change', filterItems);

    function filterItems() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        const availability = document.getElementById('availabilityFilter').value;
        const discount = document.getElementById('discountFilter').value;
        
        const items = document.querySelectorAll('#menuGrid > div');
        
        items.forEach(item => {
            const name = item.querySelector('h3').textContent.toLowerCase();
            const itemCategory = item.dataset.category;
            const isAvailable = !item.querySelector('.bg-red-500');
            const hasDiscount = item.querySelector('.bg-orange-500');
            
            let show = true;
            
            if (search && !name.includes(search)) show = false;
            if (category && itemCategory !== category) show = false;
            if (availability && (availability === '1' && !isAvailable || availability === '0' && isAvailable)) show = false;
            if (discount && (discount === 'has_discount' && !hasDiscount || discount === 'no_discount' && hasDiscount)) show = false;
            
            item.style.display = show ? 'block' : 'none';
        });
    }
</script>
@endsection
