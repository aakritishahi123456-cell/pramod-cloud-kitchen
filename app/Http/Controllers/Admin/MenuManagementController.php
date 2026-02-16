<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Domain\Cart\CartItem;
use App\Domain\Offers\Offer;
use App\Domain\Orders\OrderItem;
use App\Models\MenuItem;
use App\Models\MenuItemImage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class MenuManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::with(['images', 'currentOffer'])
            ->withCount(['reviews', 'orderItems'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('availability')) {
            $query->where('is_available', $request->availability);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        $menuItems = $query->paginate(12);
        $categories = MenuItem::distinct()->pluck('category');

        return view('admin.menu.enhanced', compact('menuItems', 'categories'));
    }

    public function show(MenuItem $menuItem)
    {
        $menuItem->load(['images', 'currentOffer', 'reviews' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return response()->json($menuItem);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'short_description' => 'required|string|max:500',
            'full_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'prep_time' => 'nullable|integer|min:1',
            'spice_level' => 'nullable|in:mild,medium,hot,extra_hot',
            'is_veg' => 'boolean',
            'is_gluten_free' => 'boolean',
            'is_dairy_free' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:10240',
            'has_discount' => 'boolean',
            'discount_type' => 'required_if:has_discount,1|in:percentage,fixed',
            'discount_value' => 'required_if:has_discount,1|numeric|min:0',
            'discount_start' => 'required_if:has_discount,1|date',
            'discount_end' => 'required_if:has_discount,1|date|after_or_equal:discount_start'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create menu item
            $menuItem = MenuItem::create([
                'name' => $request->name,
                'category' => $request->category,
                'short_description' => $request->short_description,
                'full_description' => $request->full_description,
                'price' => $request->price,
                'prep_time' => $request->prep_time,
                'spice_level' => $request->spice_level ?? 'medium',
                'is_veg' => $request->boolean('is_veg', false),
                'is_gluten_free' => $request->boolean('is_gluten_free', false),
                'is_dairy_free' => $request->boolean('is_dairy_free', false),
                'is_available' => $request->boolean('is_available', true),
                'is_featured' => $request->boolean('is_featured', false),
            ]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('menu-items', 'public');
                    $imageUrl = Storage::url($path);
                    
                    MenuItemImage::create([
                        'menu_item_id' => $menuItem->id,
                        'image_url' => $imageUrl,
                        'is_primary' => $index === 0, // First image is primary
                    ]);
                }
            }

            // Create discount if provided
            if ($request->boolean('has_discount')) {
                Offer::create([
                    'menu_item_id' => $menuItem->id,
                    'discount_type' => $request->discount_type,
                    'discount_value' => $request->discount_value,
                    'start_date' => Carbon::parse($request->discount_start),
                    'end_date' => Carbon::parse($request->discount_end),
                    'is_active' => true,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Menu item created successfully',
                'item' => $menuItem->load(['images', 'currentOffer'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create menu item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, MenuItem $menuItem): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'short_description' => 'required|string|max:500',
            'full_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'prep_time' => 'nullable|integer|min:1',
            'spice_level' => 'nullable|in:mild,medium,hot,extra_hot',
            'is_veg' => 'boolean',
            'is_gluten_free' => 'boolean',
            'is_dairy_free' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:10240',
            'has_discount' => 'boolean',
            'discount_type' => 'required_if:has_discount,1|in:percentage,fixed',
            'discount_value' => 'required_if:has_discount,1|numeric|min:0',
            'discount_start' => 'required_if:has_discount,1|date',
            'discount_end' => 'required_if:has_discount,1|date|after_or_equal:discount_start',
            'deleted_images.*' => 'integer|exists:menu_item_images,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Update menu item
            $menuItem->update([
                'name' => $request->name,
                'category' => $request->category,
                'short_description' => $request->short_description,
                'full_description' => $request->full_description,
                'price' => $request->price,
                'prep_time' => $request->prep_time,
                'spice_level' => $request->spice_level ?? 'medium',
                'is_veg' => $request->boolean('is_veg', false),
                'is_gluten_free' => $request->boolean('is_gluten_free', false),
                'is_dairy_free' => $request->boolean('is_dairy_free', false),
                'is_available' => $request->boolean('is_available', true),
                'is_featured' => $request->boolean('is_featured', false),
            ]);

            // Handle deleted images
            if ($request->has('deleted_images')) {
                $deletedImages = MenuItemImage::whereIn('id', $request->deleted_images)->get();
                foreach ($deletedImages as $image) {
                    // Delete file from storage
                    $filePath = str_replace('/storage/', '', $image->image_url);
                    Storage::disk('public')->delete($filePath);
                    $image->delete();
                }
            }

            // Handle new image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('menu-items', 'public');
                    $imageUrl = Storage::url($path);
                    
                    MenuItemImage::create([
                        'menu_item_id' => $menuItem->id,
                        'image_url' => $imageUrl,
                        'is_primary' => $menuItem->images()->count() === 0 && $index === 0,
                    ]);
                }
            }

            // Handle discount
            if ($request->boolean('has_discount')) {
                // Update existing discount or create new one
                $discount = $menuItem->currentOffer ?? new Offer();
                $discount->menu_item_id = $menuItem->id;
                $discount->discount_type = $request->discount_type;
                $discount->discount_value = $request->discount_value;
                $discount->start_date = Carbon::parse($request->discount_start);
                $discount->end_date = Carbon::parse($request->discount_end);
                $discount->is_active = true;
                $discount->save();
            } else {
                // Remove existing discount
                if ($menuItem->currentOffer) {
                    $menuItem->currentOffer->delete();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Menu item updated successfully',
                'item' => $menuItem->load(['images', 'currentOffer'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update menu item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(MenuItem $menuItem): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Delete images from storage
            foreach ($menuItem->images as $image) {
                $filePath = str_replace('/storage/', '', $image->image_url);
                Storage::disk('public')->delete($filePath);
            }

            // Delete related records
            $menuItem->images()->delete();
            $menuItem->offers()->delete();
            $menuItem->reviews()->delete();
            
            // Check if item has orders
            $hasOrders = OrderItem::where('menu_item_id', $menuItem->id)->exists();
            if ($hasOrders) {
                // Soft delete if item has orders
                $menuItem->delete();
            } else {
                // Hard delete if no orders
                $menuItem->forceDelete();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Menu item deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete menu item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function toggleAvailability(MenuItem $menuItem): JsonResponse
    {
        $menuItem->update([
            'is_available' => !$menuItem->is_available
        ]);

        return response()->json([
            'success' => true,
            'message' => "Item availability updated to " . ($menuItem->is_available ? 'available' : 'unavailable'),
            'is_available' => $menuItem->is_available
        ]);
    }

    public function uploadImage(Request $request, MenuItem $menuItem): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
            'is_primary' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $image = $request->file('image');
            $path = $image->store('menu-items', 'public');
            $imageUrl = Storage::url($path);

            // If this is primary, unset other primary images
            if ($request->boolean('is_primary', false)) {
                $menuItem->images()->update(['is_primary' => false]);
            }

            $menuItemImage = MenuItemImage::create([
                'menu_item_id' => $menuItem->id,
                'image_url' => $imageUrl,
                'is_primary' => $request->boolean('is_primary', false) || $menuItem->images()->count() === 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'image' => $menuItemImage
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteImage(MenuItem $menuItem, MenuItemImage $image): JsonResponse
    {
        try {
            // Delete file from storage
            $filePath = str_replace('/storage/', '', $image->image_url);
            Storage::disk('public')->delete($filePath);

            // Delete image record
            $image->delete();

            // If this was primary, set another image as primary
            if ($image->is_primary && $menuItem->images()->count() > 0) {
                $menuItem->images()->first()->update(['is_primary' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function categories(): JsonResponse
    {
        $categories = MenuItem::distinct()
            ->orderBy('category')
            ->pluck('category');

        return response()->json([
            'categories' => $categories
        ]);
    }

    public function edit(MenuItem $menuItem): JsonResponse
    {
        $menuItem->load(['images', 'currentOffer']);
        
        return response()->json([
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'category' => $menuItem->category,
            'short_description' => $menuItem->short_description,
            'full_description' => $menuItem->full_description,
            'price' => $menuItem->price,
            'prep_time' => $menuItem->prep_time,
            'spice_level' => $menuItem->spice_level,
            'is_veg' => $menuItem->is_veg,
            'is_gluten_free' => $menuItem->is_gluten_free,
            'is_dairy_free' => $menuItem->is_dairy_free,
            'is_available' => $menuItem->is_available,
            'is_featured' => $menuItem->is_featured,
            'images' => $menuItem->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'url' => $image->image_url,
                    'is_primary' => $image->is_primary
                ];
            }),
            'currentOffer' => $menuItem->currentOffer ? [
                'discount_type' => $menuItem->currentOffer->discount_type,
                'discount_value' => $menuItem->currentOffer->discount_value,
                'start_date' => $menuItem->currentOffer->start_date->format('Y-m-d\TH:i'),
                'end_date' => $menuItem->currentOffer->end_date->format('Y-m-d\TH:i')
            ] : null
        ]);
    }
}
