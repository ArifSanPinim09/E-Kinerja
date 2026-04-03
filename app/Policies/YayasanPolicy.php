<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Yayasan;

class YayasanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Yayasan $yayasan): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Yayasan $yayasan): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Yayasan $yayasan): bool
    {
        // Super admin can delete only if no sekolah associated
        return $user->role === 'super_admin' && !$yayasan->sekolah()->exists();
    }
}
