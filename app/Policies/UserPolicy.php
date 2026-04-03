<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_sekolah']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Super admin can view all
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin sekolah can view users in their sekolah
        if ($user->role === 'admin_sekolah') {
            return $user->sekolah_id === $model->sekolah_id;
        }

        // Users can view their own profile
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin_sekolah']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Super admin can update all
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin sekolah can update users in their sekolah (except super_admin and admin_sekolah)
        if ($user->role === 'admin_sekolah') {
            return $user->sekolah_id === $model->sekolah_id
                && !in_array($model->role, ['super_admin', 'admin_sekolah']);
        }

        // Users can update their own profile
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Cannot delete self
        if ($user->id === $model->id) {
            return false;
        }

        // Super admin can delete users without penilaian data
        if ($user->role === 'super_admin') {
            return !$model->penilaianAsGuru()->exists() && !$model->penilaianAsPenilai()->exists();
        }

        // Admin sekolah can delete users in their sekolah without penilaian data
        if ($user->role === 'admin_sekolah') {
            return $user->sekolah_id === $model->sekolah_id
                && !in_array($model->role, ['super_admin', 'admin_sekolah'])
                && !$model->penilaianAsGuru()->exists()
                && !$model->penilaianAsPenilai()->exists();
        }

        return false;
    }
}
