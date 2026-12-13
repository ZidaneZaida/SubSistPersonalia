<?php

namespace Tests\Feature\Frontend;

use App\Support\Role;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint FE-1: layar Auth, beranda per peran, dan pembatasan menu
 * sidebar sesuai least privilege UI. Peran dibaca dari sesi, bukan URL.
 */
class AuthFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Layar Auth dan beranda dapat dirender untuk peran yang berhak.
     */
    public function test_auth_and_home_screens_render(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/')->assertOk();

        foreach ([Role::HrStaff, Role::Executive, Role::PayrollStaff, Role::SysAdmin, Role::Employee] as $role) {
            $this->getAs($role, '/beranda')->assertOk();
            $this->getAs($role, '/akun/keamanan')->assertOk();
        }
    }

    /**
     * Label peran pada bilah atas mengikuti peran pengguna yang masuk.
     */
    public function test_role_label_is_rendered_on_top_bar(): void
    {
        $this->getAs(Role::Executive, '/beranda')
            ->assertSee('Pimpinan / Atasan', escape: false);
    }

    /**
     * Menu HRD memuat modul operasional dan tidak memuat menu khusus Admin.
     */
    public function test_hrd_sidebar_contains_operational_menus_only(): void
    {
        $response = $this->getAs(Role::HrStaff, '/beranda');

        $response->assertSee('Kelola Lowongan (Oprec)', escape: false);
        $response->assertSee('Buku Induk (s/d 200)', escape: false);
        $response->assertSee('Distribusi Rekap di-ACC', escape: false);
        $response->assertDontSee('Manajemen Akun &amp; Peran', escape: false);
    }

    /**
     * Menu Pimpinan hanya berisi beranda, modul persetujuan, dan keamanan akun.
     */
    public function test_executive_sidebar_is_restricted_to_approval_scope(): void
    {
        $response = $this->getAs(Role::Executive, '/beranda');

        $response->assertSee('Laporan &amp; ACC Seleksi', escape: false);
        $response->assertSee('Usulan &amp; ACC Pelatihan', escape: false);
        $response->assertSee('Keamanan Akun &amp; MFA', escape: false);
        $response->assertDontSee('Kelola Lowongan (Oprec)', escape: false);
        $response->assertDontSee('Proses Golongan &amp; Gaji Pokok', escape: false);
    }

    /**
     * Menu Penggajian tidak memuat proses perhitungan golongan (guard U-25).
     */
    public function test_payroll_sidebar_excludes_draft_generation_screens(): void
    {
        $response = $this->getAs(Role::PayrollStaff, '/beranda');

        $response->assertSee('Distribusi Rekap di-ACC', escape: false);
        $response->assertDontSee('Tunjangan &amp; Draf Rekap', escape: false);
        $response->assertDontSee('Proses Golongan &amp; Gaji Pokok', escape: false);
    }

    /**
     * Menu Admin Sistem hanya memuat modul governance dan keamanan akun.
     */
    public function test_admin_sidebar_is_limited_to_governance(): void
    {
        $response = $this->getAs(Role::SysAdmin, '/beranda');

        $response->assertSee('Log Audit &amp; Akses Sensitif', escape: false);
        $response->assertSee('Manajemen Akun &amp; Peran', escape: false);
        $response->assertDontSee('Kelola Lowongan (Oprec)', escape: false);
        $response->assertDontSee('Buku Induk (s/d 200)', escape: false);
    }

    /**
     * Calon Pegawai melihat beranda khusus pelamar tanpa tabel gaji pokok HRD.
     */
    public function test_applicant_home_shows_applicant_status_without_salary_table(): void
    {
        $response = $this->getAs(Role::Applicant, '/beranda');

        $response->assertOk();
        $response->assertSee('Status Lamaran &amp; Berkas Saya', escape: false);
        $response->assertDontSee('Gaji Pokok 3 Bln', escape: false);
    }
}
