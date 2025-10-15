<?php

namespace App\Policies;

use App\Models\Coworkings\Coworking;
use App\Models\User;

class CoworkingPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Coworking $coworking): bool
    {
        $partner_id = $coworking->partner_id;
        return $user->hasRoleForPartner('admin', $partner_id) || $user->hasRoleForCoworking('admin', $coworking->id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Coworking $coworking): bool
    {
        $partner_id = $coworking->partner_id;
        return $user->hasRoleForPartner('admin', $partner_id) || $user->hasRoleForCoworking('admin', $coworking->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Coworking $coworking): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Coworking $coworking): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Coworking $coworking): bool
    {
        return $user->hasRole('admin');
    }
}
