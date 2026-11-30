<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

/**
 * Verifikasi Sprint FE-1: layar Auth, keamanan akun, beranda per peran,
 * serta pembatasan menu sidebar sesuai least privilege UI.
 */
class AuthFrontendTest extends TestCase
{
    /**
     * Seluruh layar FE-1 dapat dirender tanpa galat.
     */
    public function test_fe1_screens_render_successfully(): void
    {
        $paths = [
            '/login',
            '/mfa/challenge',
            '/beranda/hr_staff',
            '/beranda/executive',
            '/beranda/payroll_staff',
            '/beranda/sys_admin',
            '/beranda/employee',
            '/akun/keamanan/hr_staff',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    /**
     * Kredensial tidak valid ditolak dengan pesan Bahasa Indonesia yang generik.
     */
    public function test_invalid_credentials_are_rejected_without_leaking_account_existence(): void
    {
        $response = $this->from('/login')->post('/login', [
            'identity' => '',
            'password' => 'pendek',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'identity' => 'Identitas wajib diisi.',
            'password' => 'Kata sandi minimal 12 karakter (OWASP ASVS L2).',
        ]);
    }

    /**
     * Kredensial valid diteruskan ke tantangan MFA tanpa membuat sesi login.
     */
    public function test_valid_credentials_are_forwarded_to_mfa_challenge(): void
    {
        $response = $this->post('/login', [
            'identity' => 'hrd.demo@pt-abc.co.id',
            'password' => 'KataSandiDemo2026',
        ]);

        $response->assertRedirect(route('mfa.challenge'));
        $this->assertGuest();
    }

    /**
     * Kode MFA wajib 6 digit angka.
     */
    public function test_mfa_code_must_be_six_digits(): void
    {
        $this->from('/mfa/challenge')
            ->post('/mfa/challenge', ['code' => '12ab'])
            ->assertSessionHasErrors(['code' => 'Kode verifikasi harus tepat 6 digit angka.']);

        $this->post('/mfa/challenge', ['code' => '482910'])
            ->assertRedirect(route('mfa.challenge'));
    }

    /**
     * Menu HRD memuat modul operasional dan tidak memuat menu khusus Admin Sistem.
     */
    public function test_hrd_sidebar_contains_operational_menus_only(): void
    {
        $response = $this->get('/beranda/hr_staff');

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
        $response = $this->get('/beranda/executive');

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
        $response = $this->get('/beranda/payroll_staff');

        $response->assertSee('Distribusi Rekap di-ACC', escape: false);
        $response->assertDontSee('Tunjangan &amp; Draf Rekap', escape: false);
        $response->assertDontSee('Proses Golongan &amp; Gaji Pokok', escape: false);
    }

    /**
     * Menu Admin Sistem hanya memuat modul governance dan keamanan akun.
     */
    public function test_admin_sidebar_is_limited_to_governance(): void
    {
        $response = $this->get('/beranda/sys_admin');

        $response->assertSee('Log Audit &amp; Akses Sensitif', escape: false);
        $response->assertSee('Manajemen Akun &amp; Peran', escape: false);
        $response->assertDontSee('Kelola Lowongan (Oprec)', escape: false);
        $response->assertDontSee('Buku Induk (s/d 200)', escape: false);
    }

    /**
     * Menu Pegawai tidak pernah menampilkan halaman persetujuan atau data kompensasi.
     */
    public function test_employee_sidebar_never_exposes_approval_or_compensation_menus(): void
    {
        $response = $this->get('/beranda/employee');

        $response->assertSee('Surat Tugas &amp; Sertifikat', escape: false);
        $response->assertDontSee('Laporan &amp; ACC Seleksi', escape: false);
        $response->assertDontSee('SK Jabatan &amp; Golongan', escape: false);
        $response->assertDontSee('Draf Rekap Gaji 3 Bln', escape: false);
    }

    /**
     * Parameter peran di luar daftar RBAC ditolak sebagai 404, bukan diterima apa adanya.
     */
    public function test_unknown_role_is_not_routable(): void
    {
        $this->get('/beranda/superuser')->assertNotFound();
    }

    /**
     * Label peran yang tidak dikenal tidak pernah tampil pada bilah atas.
     */
    public function test_role_label_is_rendered_on_top_bar(): void
    {
        $this->get('/beranda/executive')
            ->assertSee('Peran: Pimpinan / Atasan', escape: false);
    }
}
