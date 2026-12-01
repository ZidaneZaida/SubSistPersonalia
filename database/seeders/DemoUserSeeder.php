<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

/**
 * Akun demo untuk pengujian alur autentikasi di lingkungan lokal.
 *
 * Hanya dijalankan bila aplikasi berada pada `local` atau `testing`;
 * kredensial sengaja memakai domain `.test` agar tidak pernah dipakai produksi.
 */
class DemoUserSeeder extends Seeder
{
    /**
     * Sandi bersama seluruh akun demo (dokumentasi README).
     */
    public const PASSWORD = 'Personalia#2026';

    /**
     * Buat satu akun untuk setiap peran RBAC.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $google2fa = new Google2FA;
        $accounts = [
            ['email' => 'hrd@pt-abc.test', 'name' => 'Bagian Personalia (HRD) — Demo', 'role' => Role::HrStaff],
            ['email' => 'pimpinan@pt-abc.test', 'name' => 'Pimpinan / Atasan — Demo', 'role' => Role::Executive],
            ['email' => 'penggajian@pt-abc.test', 'name' => 'Bagian Penggajian — Demo', 'role' => Role::PayrollStaff],
            ['email' => 'admin@pt-abc.test', 'name' => 'Admin Sistem — Demo', 'role' => Role::SysAdmin],
            ['email' => 'pegawai@pt-abc.test', 'name' => 'Raka Pratama — Demo', 'role' => Role::Employee],
            ['email' => 'pelamar@pt-abc.test', 'name' => 'Sari Wulandari — Demo', 'role' => Role::Applicant],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make(self::PASSWORD),
                    'role' => $account['role'],
                    'mfa_secret' => $account['role']->requiresMfa() ? $google2fa->generateSecretKey() : null,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
