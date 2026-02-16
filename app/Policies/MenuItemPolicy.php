<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Auth\Access\Response;

class MenuItemPolicy
{
    /**
     * Determine if user can view menu items.
     */
    public function viewAny(User $user): bool
    {
        return true; // Menu is public
    }

    /**
     * Determine if user can view a specific menu item.
     */
    public function view(User $user, MenuItem $menuItem): bool
    {
        return true; // Menu items are public
    }

    /**
     * Determine if user can create menu items.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if user can update a menu item.
     */
    public function update(User $user, MenuItem $menuItem): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if user can delete a menu item.
     */
    public function delete(User $user, MenuItem $menuItem): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if user can manage menu item availability.
     */
    public function toggleAvailability(User $user, MenuItem $menuItem): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can manage the entire menu.
     */
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}