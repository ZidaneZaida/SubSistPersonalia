<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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

        $accounts = [
            ['email' => 'hrd@pt-abc.test', 'name' => 'Bagian Personalia (HRD) — Demo', 'role' => Role::HrStaff, 'nip' => null],
            ['email' => 'pimpinan@pt-abc.test', 'name' => 'Pimpinan — Demo', 'role' => Role::Executive, 'nip' => null],
            ['email' => 'penggajian@pt-abc.test', 'name' => 'Bagian Penggajian — Demo', 'role' => Role::PayrollStaff, 'nip' => null],
            ['email' => 'admin@pt-abc.test', 'name' => 'Admin Sistem — Demo', 'role' => Role::SysAdmin, 'nip' => null],
            ['email' => 'pegawai@pt-abc.test', 'name' => 'Raka Pratama — Demo', 'role' => Role::Employee, 'nip' => '2026001'],
            ['email' => 'pelamar@pt-abc.test', 'name' => 'Sari Wulandari — Demo', 'role' => Role::Applicant, 'nip' => null],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'nip' => $account['nip'],
                    'password' => Hash::make(self::PASSWORD),
                    'role' => $account['role'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
