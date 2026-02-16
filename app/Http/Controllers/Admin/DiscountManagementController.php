<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Domain\Offers\Offer;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class DiscountManagementController extends Controller
{
    public function index()
    {
        $activeDiscounts = Offer::with(['menuItem'])
            ->where('is_active', true)
            ->where('end_date', '>=', Carbon::now())
            ->orderBy('created_at', 'desc')
            ->get();

        $expiredDiscounts = Offer::with(['menuItem'])
            ->where(function ($query) {
                $query->where('is_active', false)
                      ->orWhere('end_date', '<', Carbon::now());
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $menuItems = MenuItem::where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('admin.discounts.index', compact('activeDiscounts', 'expiredDiscounts', 'menuItems'));
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'menu_item_id' => 'required|exists:menu_items,id',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if item already has an active discount
            $existingDiscount = Offer::where('menu_item_id', $request->menu_item_id)
                ->where('is_active', true)
                ->where('end_date', '>=', Carbon::now())
                ->first();

            if ($existingDiscount && !$request->discount_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'This menu item already has an active discount'
                ], 422);
            }

            $discount = Offer::create([
                'menu_item_id' => $request->menu_item_id,
                'discount_type' => $request->discount_type,
                'discount_value' => $request->discount_value,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
                'is_active' => $request->boolean('is_active', true),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Discount created successfully',
                'discount' => $discount->load('menuItem')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create discount: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Offer $discount): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'menu_item_id' => 'required|exists:menu_items,id',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if another item has an active discount for the same period
            $conflictingDiscount = Offer::where('menu_item_id', $request->menu_item_id)
                ->where('id', '!=', $discount->id)
                ->where('is_active', true)
                ->where('end_date', '>=', Carbon::parse($request->start_date))
                ->where('start_date', '<=', Carbon::parse($request->end_date))
                ->first();

            if ($conflictingDiscount) {
                return response()->json([
                    'success' => false,
                    'message' => 'This menu item already has an active discount for this period'
                ], 422);
            }

            $discount->update([
                'menu_item_id' => $request->menu_item_id,
                'discount_type' => $request->discount_type,
                'discount_value' => $request->discount_value,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
                'is_active' => $request->boolean('is_active', true),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Discount updated successfully',
                'discount' => $discount->load('menuItem')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update discount: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Offer $discount): JsonResponse
    {
        try {
            $discount->delete();

            return response()->json([
                'success' => true,
                'message' => 'Discount deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete discount: ' . $e->getMessage()
            ], 500);
        }
    }

    public function toggle(Offer $discount): JsonResponse
    {
        try {
            $discount->update([
                'is_active' => !$discount->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Discount status updated successfully',
                'is_active' => $discount->is_active
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update discount status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit(Offer $discount): JsonResponse
    {
        return response()->json([
            'id' => $discount->id,
            'menu_item_id' => $discount->menu_item_id,
            'discount_type' => $discount->discount_type,
            'discount_value' => $discount->discount_value,
            'start_date' => $discount->start_date->format('Y-m-d\TH:i'),
            'end_date' => $discount->end_date->format('Y-m-d\TH:i'),
            'is_active' => $discount->is_active
        ]);
    }

    public function duplicate(Offer $discount): JsonResponse
    {
        try {
            $newDiscount = $discount->replicate();
            $newDiscount->start_date = Carbon::now();
            $newDiscount->end_date = Carbon::now()->addDays(7);
            $newDiscount->is_active = false;
            $newDiscount->save();

            return response()->json([
                'success' => true,
                'message' => 'Discount duplicated successfully',
                'discount' => $newDiscount->load('menuItem')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to duplicate discount: ' . $e->getMessage()
            ], 500);
        }
    }

    public function statistics(): JsonResponse
    {
        $totalDiscounts = Offer::count();
        $activeDiscounts = Offer::where('is_active', true)
            ->where('end_date', '>=', Carbon::now())
            ->count();
        $expiredDiscounts = Offer::where('end_date', '<', Carbon::now())
            ->count();

        $discountsByType = Offer::selectRaw('discount_type, COUNT(*) as count')
            ->groupBy('discount_type')
            ->get();

        $upcomingExpirations = Offer::where('is_active', true)
            ->where('end_date', '>', Carbon::now())
            ->where('end_date', '<=', Carbon::now()->addDays(7))
            ->with('menuItem')
            ->get();

        return response()->json([
            'total_discounts' => $totalDiscounts,
            'active_discounts' => $activeDiscounts,
            'expired_discounts' => $expiredDiscounts,
            'discounts_by_type' => $discountsByType,
            'upcoming_expirations' => $upcomingExpirations
        ]);
    }
}
