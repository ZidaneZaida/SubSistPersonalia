<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

/**
 * Audit QA lintas sprint (Sprint FE-5): aksesibilitas dasar, keamanan render,
 * dan kepatuhan cakupan terhadap seluruh 25 layar DESIGN.md.
 */
class CrossScreenAuditTest extends TestCase
{
    /**
     * Seluruh rute GET yang dibangun pada FE-0 s.d. FE-5.
     *
     * @return list<string>
     */
    private function screens(): array
    {
        return [
            '/_styleguide',
            '/login',
            '/mfa/challenge',
            '/beranda/hr_staff',
            '/beranda/executive',
            '/beranda/payroll_staff',
            '/beranda/sys_admin',
            '/beranda/employee',
            '/akun/keamanan/hr_staff',
            '/oprec',
            '/oprec/LWK-901/lamar',
            '/onboarding/lowongan/hr_staff',
            '/onboarding/seleksi/hr_staff',
            '/onboarding/laporan-seleksi/executive',
            '/onboarding/sk-penerimaan/hr_staff',
            '/onboarding/verifikasi/hr_staff',
            '/pegawai/buku-induk/hr_staff',
            '/pegawai/9000001/profil/hr_staff',
            '/psdm/pelatihan/hr_staff',
            '/psdm/acc-pelatihan/executive',
            '/psdm/surat-tugas/hr_staff',
            '/psdm/arsip-sertifikat/hr_staff',
            '/kompensasi/referensi/hr_staff',
            '/kompensasi/gaji-pokok/hr_staff',
            '/kompensasi/draf-rekap/hr_staff',
            '/kompensasi/acc-rekap/executive',
            '/kompensasi/distribusi/payroll_staff',
            '/governance/audit-log/sys_admin',
            '/governance/pengguna/sys_admin',
        ];
    }

    /**
     * Setiap layar merespons 200 dan menghasilkan HTML lengkap dengan skip link.
     */
    public function test_every_screen_renders_with_skip_link(): void
    {
        foreach ($this->screens() as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('Lewati ke konten utama', escape: false);
            $response->assertSee('id="main-content"', escape: false);
            $response->assertSee('<html lang="id">', escape: false);
        }
    }

    /**
     * Tidak ada layar yang berakhir pada galat server.
     */
    public function test_no_screen_returns_server_error(): void
    {
        foreach ($this->screens() as $path) {
            $this->assertLessThan(500, $this->get($path)->getStatusCode(), "Layar {$path} gagal dirender.");
        }
    }

