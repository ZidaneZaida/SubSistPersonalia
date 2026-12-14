<?php

namespace App\Modules\PegawaiPsdm\Policies;

use App\Models\User;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Support\Role;

/**
 * Policy otorisasi akses dan mutasi Buku Induk Pegawai (anti-IDOR NFR-03).
 */
class EmployeePolicy
{
    /**
     * HRD & Pimpinan dapat membaca profil semua pegawai; Pegawai hanya boleh membuka profil NIP miliknya sendiri.
     */
    public function view(User $user, BukuIndukPegawai $pegawai): bool
    {
        $role = $user->roleEnum();

        if ($role === Role::HrStaff || $role === Role::Executive) {
            return true;
        }

        return $role === Role::Employee
            && $user->nip !== null
            && $user->nip === $pegawai->nip;
    }

    /**
     * Hanya HRD yang berhak mencatat mutasi divisi, jabatan, golongan, atau status pegawai.
     */
    public function update(User $user, BukuIndukPegawai $pegawai): bool
    {
        return $user->roleEnum() === Role::HrStaff;
    }
}
