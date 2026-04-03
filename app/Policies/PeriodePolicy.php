<?php

namespace App\Policies;

use App\Models\PeriodePenilaian;
use App\Models\User;

class PeriodePolicy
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
    public function view(User $user, PeriodePenilaian $periode): bool
    {
        // Super admin can view all
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin sekolah can view periode from their sekolah
        if ($user->role === 'admin_sekolah') {
            return $user->sekolah_id === $periode->sekolah_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin_sekolah';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PeriodePenilaian $periode): bool
    {
        return $user->role === 'admin_sekolah' && $user->sekolah_id === $periode->sekolah_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PeriodePenilaian $periode): bool
    {
        // Admin sekolah can delete periode from their sekolah if no penilaian data exists
        if ($user->role !== 'admin_sekolah' || $user->sekolah_id !== $periode->sekolah_id) {
            return false;
        }

        return !$periode->penilaian()->exists();
    }

    /**
     * Determine whether the user can activate the periode.
     */
    public function activate(User $user, PeriodePenilaian $periode): bool
    {
        return $user->role === 'admin_sekolah' && $user->sekolah_id === $periode->sekolah_id;
    }
}
