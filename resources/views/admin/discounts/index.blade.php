@extends('admin.layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-semibold text-gray-800">Discount Management</h2>
    <button onclick="openCreateModal()" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i>Add New Discount
    </button>
</div>

<!-- Active Discounts -->
<div class="mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Active Discounts</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($activeDiscounts as $discount)
        <div class="card p-4">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h4 class="font-semibold text-gray-900">{{ $discount->menuItem->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $discount->menuItem->category }}</p>
                </div>
                <div class="text-right">
                    @if($discount->discount_type === 'percentage')
                    <span class="text-2xl font-bold text-orange-600">{{ $discount->discount_value }}%</span>
                    @else
                    <span class="text-2xl font-bold text-orange-600">Rs. {{ $discount->discount_value }}</span>
                    @endif
                </div>
            </div>
            
            <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                <span><i class="fas fa-calendar-alt mr-1"></i>{{ $discount->start_date->format('M d, Y') }}</span>
                <span><i class="fas fa-calendar-check mr-1"></i>{{ $discount->end_date->format('M d, Y') }}</span>
            </div>
            
            <div class="flex space-x-2">
                <button onclick="editDiscount({{ $discount->id }})" 
                        class="flex-1 btn btn-secondary py-1 text-sm">
                    <i class="fas fa-edit mr-1"></i>Edit
                </button>
                <button onclick="toggleDiscount({{ $discount->id }})" 
                        class="flex-1 btn btn-secondary py-1 text-sm">
                    <i class="fas fa-power-off mr-1"></i>{{ $discount->is_active ? 'Disable' : 'Enable' }}
                </button>
                <button onclick="deleteDiscount({{ $discount->id }})" 
                        class="btn btn-danger py-1 text-sm">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Expired Discounts -->
<div class="mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Expired Discounts</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($expiredDiscounts as $discount)
        <div class="card p-4 opacity-75">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h4 class="font-semibold text-gray-900">{{ $discount->menuItem->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $discount->menuItem->category }}</p>
                </div>
                <div class="text-right">
                    @if($discount->discount_type === 'percentage')
                    <span class="text-xl font-bold text-gray-500">{{ $discount->discount_value }}%</span>
                    @else
                    <span class="text-xl font-bold text-gray-500">Rs. {{ $discount->discount_value }}</span>
                    @endif
                </div>
            </div>
            
            <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                <span><i class="fas fa-calendar-alt mr-1"></i>{{ $discount->start_date->format('M d, Y') }}</span>
                <span><i class="fas fa-calendar-times mr-1"></i>Expired: {{ $discount->end_date->format('M d, Y') }}</span>
            </div>
            
            <div class="flex space-x-2">
                <button onclick="duplicateDiscount({{ $discount->id }})" 
                        class="flex-1 btn btn-secondary py-1 text-sm">
                    <i class="fas fa-copy mr-1"></i>Duplicate
                </button>
                <button onclick="deleteDiscount({{ $discount->id }})" 
                        class="btn btn-danger py-1 text-sm">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Create/Edit Discount Modal -->
<div id="discountModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900" id="modalTitle">Add New Discount</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="discountForm">
                    <input type="hidden" id="discountId" name="id">
                    
                    <!-- Menu Item Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Menu Item *</label>
                        <select id="menuItemId" name="menu_item_id" required
                                class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Select Menu Item</option>
                            @foreach($menuItems as $item)
                            <option value="{{ $item->id }}" data-current-discount="{{ $item->currentOffer ? json_encode($item->currentOffer) : 'null' }}">
                                {{ $item->name }} - {{ ucfirst($item->category) }}
                                @if($item->currentOffer)
                                (Has discount: {{ $item->currentOffer->discount_type === 'percentage' ? $item->currentOffer->discount_value . '%' : 'Rs. ' . $item->currentOffer->discount_value }})
                                @endif
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Discount Type and Value -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Discount Type *</label>
                            <select id="discountType" name="discount_type" required
                                    class="w-full px-3 py-2 border rounded-lg">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount (Rs.)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Discount Value *</label>
                            <input type="number" id="discountValue" name="discount_value" 
                                   step="0.01" min="0" required
                                   class="w-full px-3 py-2 border rounded-lg">
                        </div>
                    </div>

                    <!-- Date Range -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Date *</label>
                            <input type="datetime-local" id="startDate" name="start_date" required
                                   class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Date *</label>
                            <input type="datetime-local" id="endDate" name="end_date" required
                                   class="w-full px-3 py-2 border rounded-lg">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" id="isActive" name="is_active" value="1" checked
                                   class="mr-2">
                            <span>Active</span>
                        </label>
                    </div>

                    <!-- Preview -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-medium text-gray-900 mb-2">Preview</h4>
                        <div id="discountPreview" class="text-sm text-gray-600">
                            Select a menu item to see preview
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
                            <i class="fas fa-save mr-2"></i>Save Discount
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
    // Modal functions
    function openCreateModal() {
        document.getElementById('modalTitle').textContent = 'Add New Discount';
        document.getElementById('discountForm').reset();
        document.getElementById('discountId').value = '';
        document.getElementById('discountModal').classList.remove('hidden');
        updatePreview();
    }

    function editDiscount(discountId) {
        fetch(`/admin/discounts/${discountId}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Discount';
                document.getElementById('discountId').value = data.id;
                document.getElementById('menuItemId').value = data.menu_item_id;
                document.getElementById('discountType').value = data.discount_type;
                document.getElementById('discountValue').value = data.discount_value;
                document.getElementById('startDate').value = data.start_date;
                document.getElementById('endDate').value = data.end_date;
                document.getElementById('isActive').checked = data.is_active;
                
                updatePreview();
                document.getElementById('discountModal').classList.remove('hidden');
            })
            .catch(error => {
                showError('Failed to load discount data');
            });
    }

    function closeModal() {
        document.getElementById('discountModal').classList.add('hidden');
    }

    // Preview update
    document.getElementById('menuItemId').addEventListener('change', updatePreview);
    document.getElementById('discountType').addEventListener('change', updatePreview);
    document.getElementById('discountValue').addEventListener('input', updatePreview);

    function updatePreview() {
        const menuItemSelect = document.getElementById('menuItemId');
        const selectedOption = menuItemSelect.options[menuItemSelect.selectedIndex];
        const discountType = document.getElementById('discountType').value;
        const discountValue = document.getElementById('discountValue').value;
        const preview = document.getElementById('discountPreview');

        if (!menuItemSelect.value) {
            preview.textContent = 'Select a menu item to see preview';
            return;
        }

        const itemName = selectedOption.text.split(' - ')[0];
        let previewText = `${itemName}: `;

        if (discountValue) {
            if (discountType === 'percentage') {
                previewText += `${discountValue}% OFF`;
            } else {
                previewText += `Rs. ${discountValue} OFF`;
            }
        } else {
            previewText += 'Enter discount value';
        }

        preview.textContent = previewText;
    }

    // Form submission
    document.getElementById('discountForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const discountId = document.getElementById('discountId').value;
        
        const url = discountId ? `/admin/discounts/${discountId}` : '/admin/discounts';
        const method = discountId ? 'PUT' : 'POST';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(Object.fromEntries(formData))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess(discountId ? 'Discount updated successfully!' : 'Discount created successfully!');
                closeModal();
                location.reload();
            } else {
                showError(data.message || 'Failed to save discount');
            }
        })
        .catch(error => {
            showError('Failed to save discount');
        });
    });

    // Toggle discount status
    function toggleDiscount(discountId) {
        fetch(`/admin/discounts/${discountId}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Discount status updated!');
                location.reload();
            } else {
                showError(data.message || 'Failed to update discount');
            }
        })
        .catch(error => {
            showError('Failed to update discount');
        });
    }

    // Delete discount
    function deleteDiscount(discountId) {
        if (confirm('Are you sure you want to delete this discount?')) {
            fetch(`/admin/discounts/${discountId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Discount deleted successfully!');
                    location.reload();
                } else {
                    showError(data.message || 'Failed to delete discount');
                }
            })
            .catch(error => {
                showError('Failed to delete discount');
            });
        }
    }

    // Duplicate discount
    function duplicateDiscount(discountId) {
        fetch(`/admin/discounts/${discountId}/duplicate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Discount duplicated successfully!');
                location.reload();
            } else {
                showError(data.message || 'Failed to duplicate discount');
            }
        })
        .catch(error => {
            showError('Failed to duplicate discount');
        });
    }

    // Set default dates
    document.addEventListener('DOMContentLoaded', function() {
        const now = new Date();
        const tomorrow = new Date(now.getTime() + 24 * 60 * 60 * 1000);
        const nextWeek = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);
        
        document.getElementById('startDate').value = tomorrow.toISOString().slice(0, 16);
        document.getElementById('endDate').value = nextWeek.toISOString().slice(0, 16);
    });
</script>
@endsection
