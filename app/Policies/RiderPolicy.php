<?php

namespace App\Policies;

use App\Models\User;
use App\Domain\Riders\RiderProfile;
use Illuminate\Auth\Access\Response;

class RiderPolicy
{
    /**
     * Determine if user can view rider profiles.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isRider();
    }

    /**
     * Determine if user can view a specific rider profile.
     */
    public function view(User $user, RiderProfile $profile): bool
    {
        return $user->isAdmin() || $profile->user_id === $user->id;
    }

    /**
     * Determine if user can create rider profiles.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can update a rider's profile/availability.
     */
    public function update(User $user, RiderProfile $profile): bool
    {
        return $user->isAdmin() || ($user->isRider() && $profile->user_id === $user->id);
    }

    /**
     * Determine if user can delete rider profiles.
     */
    public function delete(User $user, RiderProfile $profile): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can view sensitive rider statistics.
     */
    public function viewStats(User $user, User $rider): bool
    {
        return $user->isAdmin() || $user->id === $rider->id;
    }

    /**
     * Determine if user can manage rider availability.
     */
    public function manageAvailability(User $user, RiderProfile $profile): bool
    {
        return $user->isAdmin() || ($user->isRider() && $profile->user_id === $user->id);
    }

    /**
     * Determine if user can view all riders (Admin only).
     */
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}