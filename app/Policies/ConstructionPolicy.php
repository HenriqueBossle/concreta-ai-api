<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Construction;
use App\Models\User;

class ConstructionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::OPERATOR], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Construction $construction): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::OPERATOR], true);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::OPERATOR], true);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Construction $construction): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::OPERATOR], true);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Construction $construction): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    /**
     * Determine whether the user can restore the model.
     */
    /*public function restore(User $user, Construction $construction): bool
    {
        return false;
    }*/

    /**
     * Determine whether the user can permanently delete the model.
     */
    /*public function forceDelete(User $user, Construction $construction): bool
    {
        return false;
    }*/
}
