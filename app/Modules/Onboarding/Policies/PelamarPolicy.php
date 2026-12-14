<?php

namespace App\Modules\Onboarding\Policies;

use App\Models\User;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use App\Support\Role;

/**
 * Policy otorisasi berkas privat pelamar Onboarding (anti-IDOR NFR-03/NFR-05).
 */
class PelamarPolicy
{
    /**
     * Izinkan unduh berkas privat hanya bagi HRD, Pimpinan, atau akun pemilik lamaran itu sendiri.
     */
    public function viewFiles(User $user, PelamarOnboarding $pelamar): bool
    {
        $role = $user->roleEnum();

        if ($role === Role::HrStaff || $role === Role::Executive) {
            return true;
        }

        return $pelamar->user_id !== null && $pelamar->user_id === $user->id;
    }
}
