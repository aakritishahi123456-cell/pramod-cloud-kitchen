<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Reviews\Review;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ReviewManagementController extends Controller
{
    /**
     * Display the reviews management page.
     */
    public function index(Request $request): View
    {
        $query = Review::with(['user', 'menuItem', 'menuItem.images'])
            ->latest();

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Filter by status (approved/pending)
        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->whereNotNull('approved_at');
            } elseif ($request->status === 'pending') {
                $query->whereNull('approved_at');
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('menuItem', function ($itemQuery) use ($search) {
                    $itemQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('comment', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show review details.
     */
    public function show(Review $review): View
    {
        $review->load(['user', 'menuItem', 'menuItem.images']);
        
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Approve review.
     */
    public function approve(Review $review): JsonResponse
    {
        $review->update([
            'approved_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review approved successfully.'
        ]);
    }

    /**
     * Delete review.
     */
    public function destroy(Review $review): JsonResponse
    {
        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully.'
        ]);
    }

    /**
     * Get review statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_reviews' => Review::count(),
            'pending_reviews' => Review::whereNull('approved_at')->count(),
            'approved_reviews' => Review::whereNotNull('approved_at')->count(),
            'average_rating' => Review::avg('rating'),
            'rating_distribution' => [
                '5_star' => Review::where('rating', 5)->count(),
                '4_star' => Review::where('rating', 4)->count(),
                '3_star' => Review::where('rating', 3)->count(),
                '2_star' => Review::where('rating', 2)->count(),
                '1_star' => Review::where('rating', 1)->count(),
            ],
            'recent_reviews' => Review::with(['user', 'menuItem'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Bulk approve reviews.
     */
    public function bulkApprove(Request $request): JsonResponse
    {
        $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:reviews,id',
        ]);

        $updated = Review::whereIn('id', $request->review_ids)
            ->whereNull('approved_at')
            ->update(['approved_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => "Approved {$updated} reviews successfully.",
            'approved_count' => $updated
        ]);
    }

    /**
     * Bulk delete reviews.
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:reviews,id',
        ]);

        $deleted = Review::whereIn('id', $request->review_ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "Deleted {$deleted} reviews successfully.",
            'deleted_count' => $deleted
        ]);
    }
}
