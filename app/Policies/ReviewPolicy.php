<?php

namespace App\Policies;

use App\Domain\Reviews\Review;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    /**
     * Determine if user can view reviews.
     */
    public function viewAny(User $user): bool
    {
        return true; // Reviews are public
    }

    /**
     * Determine if user can view a specific review.
     */
    public function view(User $user, Review $review): bool
    {
        return true; // Reviews are public
    }

    /**
     * Determine if user can create reviews.
     */
    public function create(User $user): bool
    {
        // Only customers can create reviews
        return $user->isCustomer();
    }

    /**
     * Determine if user can update a review.
     */
    public function update(User $user, Review $review): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Only the review author can update their own review
        return $review->user_id === $user->id;
    }

    /**
     * Determine if user can delete a review.
     */
    public function delete(User $user, Review $review): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Only the review author can delete their own review
        return $review->user_id === $user->id;
    }

    /**
     * Determine if user can manage all reviews (Admin only).
     */
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
