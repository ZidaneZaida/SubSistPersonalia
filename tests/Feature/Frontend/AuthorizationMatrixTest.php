<?php

namespace Tests\Feature\Frontend;

use App\Models\User;
use App\Support\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Matriks otorisasi lintas peran: membuktikan guard ditegakkan di server,
 * bukan hanya dengan menyembunyikan menu pada sidebar (DESIGN.md Bagian 2.2).
 */
class AuthorizationMatrixTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kombinasi peran yang harus ditolak (403) pada layar tertentu.
     *
     * @return array<string, array{0: Role, 1: string}>
     */
    public static function forbiddenPairs(): array
    {
        return [
            'Penggajian membuka Draf Rekap (U-25)' => [Role::PayrollStaff, '/kompensasi/draf-rekap'],
            'Penggajian membuka Proses Gaji Pokok' => [Role::PayrollStaff, '/kompensasi/gaji-pokok'],
            'HRD membuka ACC Rekap (hak Pimpinan)' => [Role::HrStaff, '/kompensasi/acc-rekap'],
            'Pegawai membuka Buku Induk' => [Role::Employee, '/pegawai/buku-induk'],
            'Pegawai membuka Manajemen Akun' => [Role::Employee, '/governance/pengguna'],
            'HRD membuka Manajemen Akun (hak Admin)' => [Role::HrStaff, '/governance/pengguna'],
            'Pimpinan membuka Kelola Lowongan' => [Role::Executive, '/onboarding/lowongan'],
            'Admin Sistem membuka Buku Induk' => [Role::SysAdmin, '/pegawai/buku-induk'],
            'Pimpinan membuka Proses Gaji Pokok' => [Role::Executive, '/kompensasi/gaji-pokok'],
        ];
    }

    /**
     * Setiap kombinasi peran ↔ layar terlarang menghasilkan 403.
     */
    #[DataProvider('forbiddenPairs')]
    public function test_forbidden_role_screen_pair_returns_403(Role $role, string $path): void
    {
        $user = User::factory()->role($role)->create();

        $this->actingAs($user)
            ->withSession(['mfa_verified' => true])
            ->get($path)
            ->assertForbidden();
    }

    /**
     * Peran yang berhak tetap dapat membuka layarnya.
     */
    public function test_allowed_roles_reach_their_screens(): void
    {
        $cases = [
            [Role::HrStaff, '/kompensasi/draf-rekap'],
            [Role::HrStaff, '/onboarding/lowongan'],
            [Role::Executive, '/kompensasi/acc-rekap'],
            [Role::Executive, '/pegawai/buku-induk'],
            [Role::PayrollStaff, '/kompensasi/distribusi'],
            [Role::SysAdmin, '/governance/pengguna'],
            [Role::SysAdmin, '/governance/audit-log'],
        ];

        foreach ($cases as [$role, $path]) {
            $user = User::factory()->role($role)->create();

            $this->actingAs($user)
                ->withSession(['mfa_verified' => true])
                ->get($path)
                ->assertOk();
        }
    }

    /**
     * Sidebar tidak pernah memuat layar di luar kewenangan peran tersebut.
     */
    public function test_sidebar_never_links_forbidden_screens(): void
    {
        $user = User::factory()->role(Role::PayrollStaff)->create();

        $response = $this->actingAs($user)
            ->withSession(['mfa_verified' => true])
            ->get('/beranda');

        $response->assertDontSee('/kompensasi/draf-rekap', escape: false);
        $response->assertDontSee('/kompensasi/gaji-pokok', escape: false);
        $response->assertSee('/kompensasi/distribusi', escape: false);
    }
}
