<?php

namespace App\Policies;

use App\Models\Venue;
use App\Models\User;

class VenuePolicy
{
    /**
     * Determine if user can view venue
     */
    public function view(User $user, Venue $venue): bool
    {
        // Anyone can view active venues
        return $venue->is_active;
    }

    /**
     * Determine if user can create a venue
     */
    public function create(User $user): bool
    {
        // Only owners and admins can create venues
        return $user->isOwner() || $user->isAdmin();
    }

    /**
     * Determine if user can update a venue
     */
    public function update(User $user, Venue $venue): bool
    {
        // Admin can update all, owner can update their own
        return $user->isAdmin() || $venue->isOwnedBy($user);
    }

    /**
     * Determine if user can delete a venue
     */
    public function delete(User $user, Venue $venue): bool
    {
        // Admin can delete all, owner can delete their own
        return $user->isAdmin() || $venue->isOwnedBy($user);
    }

    /**
     * Determine if user can restore a venue
     */
    public function restore(User $user, Venue $venue): bool
    {
        return $user->isAdmin() || $venue->isOwnedBy($user);
    }

    /**
     * Determine if user can permanently delete a venue
     */
    public function forceDelete(User $user, Venue $venue): bool
    {
        return $user->isAdmin();
    }
}
