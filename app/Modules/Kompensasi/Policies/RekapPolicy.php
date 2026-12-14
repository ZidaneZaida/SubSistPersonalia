<?php

namespace App\Modules\Kompensasi\Policies;

use App\Models\User;
use App\Modules\Kompensasi\Models\RekapGaji;
use App\Support\Role;

/**
 * Policy otorisasi Guard U-25 pada unduhan & distribusi Rekap Gaji resmi.
 */
class RekapPolicy
{
    /**
     * Izinkan unduh PDF/CSV atau tandai serah hanya untuk rekap berstatus `ACC` oleh HRD, Penggajian, atau Pimpinan.
     */
    public function downloadApproved(User $user, RekapGaji $rekap): bool
    {
        if (! $rekap->isApproved()) {
            return false;
        }

        return in_array($user->roleEnum(), [
            Role::HrStaff,
            Role::PayrollStaff,
            Role::Executive,
        ], true);
    }
}
