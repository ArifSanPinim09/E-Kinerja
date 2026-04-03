<?php

namespace App\Policies;

use App\Models\Kpi;
use App\Models\User;

class KpiPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Super admin and admin sekolah can view KPI
        return in_array($user->role, ['super_admin', 'admin_sekolah']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Kpi $kpi): bool
    {
        // Super admin can view all
        if ($user->role === 'super_admin') {
            return true;
        }

        // Admin sekolah can view KPI from their sekolah
        if ($user->role === 'admin_sekolah') {
            return $user->sekolah_id === $kpi->sekolah_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admin sekolah can create KPI
        return $user->role === 'admin_sekolah';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Kpi $kpi): bool
    {
        // Only admin sekolah can update KPI from their sekolah
        return $user->role === 'admin_sekolah' && $user->sekolah_id === $kpi->sekolah_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Kpi $kpi): bool
    {
        // Admin sekolah can delete KPI from their sekolah if not used in active periode
        if ($user->role !== 'admin_sekolah' || $user->sekolah_id !== $kpi->sekolah_id) {
            return false;
        }

        // Check if KPI is used in any detail_penilaian
        return !$kpi->detailPenilaian()->exists();
    }
}
