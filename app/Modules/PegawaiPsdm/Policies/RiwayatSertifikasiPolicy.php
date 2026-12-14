<?php

namespace App\Modules\PegawaiPsdm\Policies;

use App\Models\User;
use App\Modules\PegawaiPsdm\Models\RiwayatSertifikasi;
use App\Support\Role;

/**
 * Policy otorisasi Surat Tugas dan berkas sertifikat privat (anti-IDOR NFR-03/NFR-05).
 */
class RiwayatSertifikasiPolicy
{
    /**
     * Izinkan lihat/unduh Surat Tugas & berkas sertifikat hanya bagi HRD, Pimpinan, atau pegawai pemilik NIP.
     */
    public function view(User $user, RiwayatSertifikasi $riwayat): bool
    {
        $role = $user->roleEnum();

        if ($role === Role::HrStaff || $role === Role::Executive) {
            return true;
        }

        return $role === Role::Employee
            && $user->nip !== null
            && $user->nip === $riwayat->nip;
    }

    /**
     * Izinkan unggah sertifikat hanya oleh HRD atau pegawai pemilik Surat Tugas terkait.
     */
    public function uploadCertificate(User $user, RiwayatSertifikasi $riwayat): bool
    {
        $role = $user->roleEnum();

        if ($role === Role::HrStaff) {
            return true;
        }

        return $role === Role::Employee
            && $user->nip !== null
            && $user->nip === $riwayat->nip;
    }
}
