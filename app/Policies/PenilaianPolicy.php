<?php

namespace App\Policies;

use App\Models\Penilaian;
use App\Models\User;

class PenilaianPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view penilaian (with appropriate scoping)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Penilaian $penilaian): bool
    {
        // Super admin and admin sekolah can view all penilaian in their scope
        if (in_array($user->role, ['super_admin', 'admin_sekolah'])) {
            return $user->role === 'super_admin' || $user->sekolah_id === $penilaian->guru->sekolah_id;
        }

        // Atasan can view penilaian in their sekolah
        if ($user->role === 'atasan') {
            return $user->sekolah_id === $penilaian->guru->sekolah_id;
        }

        // Guru can view their own penilaian or penilaian they created
        if ($user->role === 'guru') {
            return $penilaian->guru_id === $user->id || $penilaian->penilai_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Atasan and Guru can create penilaian
        return in_array($user->role, ['atasan', 'guru']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Penilaian $penilaian): bool
    {
        // Cannot update if already submitted
        if ($penilaian->status !== 'draft') {
            return false;
        }

        // Only the penilai can update their own penilaian
        return $penilaian->penilai_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Penilaian $penilaian): bool
    {
        // Only draft penilaian can be deleted
        if ($penilaian->status !== 'draft') {
            return false;
        }

        // Admin sekolah can delete draft penilaian in their sekolah
        if ($user->role === 'admin_sekolah') {
            return $user->sekolah_id === $penilaian->guru->sekolah_id;
        }

        // Penilai can delete their own draft penilaian
        return $penilaian->penilai_id === $user->id;
    }

    /**
     * Determine whether the user can submit the penilaian.
     */
    public function submit(User $user, Penilaian $penilaian): bool
    {
        // Only draft penilaian can be submitted
        if ($penilaian->status !== 'draft') {
            return false;
        }

        // Only the penilai can submit their own penilaian
        return $penilaian->penilai_id === $user->id;
    }
}
