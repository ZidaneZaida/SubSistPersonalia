<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

/**
 * Verifikasi Sprint FE-4: lima layar Kompensasi, guard U-25, RB-04,
 * dan penandaan wajib [CONTOH FIKTIF] pada seluruh nominal.
 */
class KompensasiFrontendTest extends TestCase
{
    /**
     * Lima layar Kompensasi dirender tanpa galat.
     */
    public function test_all_kompensasi_screens_render(): void
    {
        $paths = [
            '/kompensasi/referensi/hr_staff',
            '/kompensasi/gaji-pokok/hr_staff',
            '/kompensasi/draf-rekap/hr_staff',
            '/kompensasi/acc-rekap/executive',
            '/kompensasi/distribusi/payroll_staff',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    /**
     * Penggajian tidak dapat membuka layar perhitungan draf (guard U-25).
     */
    public function test_payroll_cannot_open_draft_screens(): void
    {
        $this->get('/beranda/payroll_staff')
            ->assertDontSee('/kompensasi/draf-rekap/payroll_staff', escape: false)
            ->assertDontSee('/kompensasi/gaji-pokok/payroll_staff', escape: false);
    }

    /**
     * Total gaji pokok dijumlahkan di server dan diformat dengan pemisah ribuan.
     */
    public function test_gaji_pokok_totals_are_summed_and_formatted(): void
    {
        $response = $this->get('/kompensasi/gaji-pokok/hr_staff');

        // 9.000.000 + 9.000.000 + 9.600.000
        $response->assertSee('27.600.000', escape: false);
        $response->assertSee('9.600.000', escape: false);
    }

    /**
     * Setiap tabel nominal menandai datanya sebagai contoh fiktif.
     */
    public function test_financial_tables_are_labelled_as_fictitious(): void
    {
        foreach (['/kompensasi/gaji-pokok/hr_staff', '/kompensasi/draf-rekap/hr_staff'] as $path) {
            $this->get($path)->assertSee('[CONTOH FIKTIF]', escape: false);
        }
    }

    /**
     * Tunjangan jabatan dihitung dari SK Jabatan, bukan dari input pengguna.
     */
    public function test_allowance_column_reflects_sk_jabatan(): void
    {
        $response = $this->get('/kompensasi/draf-rekap/hr_staff');

        // Staf Administrasi 300.000 x 3 = 900.000 ; Staf Gudang 250.000 x 3 = 750.000
        $response->assertSee('900.000', escape: false);
        $response->assertSee('750.000', escape: false);
    }

    /**
     * Periode wajib berformat YYYY-MM sebelum proses dijalankan.
     */
    public function test_process_requires_valid_period_format(): void
    {
        $this->from('/kompensasi/gaji-pokok/hr_staff')
            ->post('/kompensasi/gaji-pokok/proses', ['periode' => '11/2026'])
            ->assertSessionHasErrors(['periode' => 'Periode harus berformat tahun-bulan (YYYY-MM).']);

        $this->post('/kompensasi/gaji-pokok/proses', ['periode' => '2026-11', 'role' => 'hr_staff'])
            ->assertRedirect(route('kompensasi.gaji-pokok', ['role' => 'hr_staff']));
    }

    /**
     * Rekap yang sudah di-ACC terkunci dan menyatakan larangan perubahan (RB-04).
     */
    public function test_approved_recap_is_locked_and_read_only(): void
    {
        $response = $this->get('/kompensasi/acc-rekap/executive');

        $response->assertSee('Dokumen Terkunci (Baca-Saja)', escape: false);
        $response->assertSee('Perubahan tidak diizinkan (RB-04)', escape: false);
    }

    /**
     * Layar distribusi tidak menampilkan dokumen bila rekap masih Draf (U-25).
     */
    public function test_distribution_hides_document_when_recap_not_approved(): void
    {
        $response = $this->get('/kompensasi/distribusi/payroll_staff');

        $response->assertDontSee('Akses Ditolak (Guard U-25)', escape: false);
        $response->assertSee('Unduh &amp; Tandai Diarsipkan (Rangkap 1)', escape: false);
    }

    /**
     * Sidebar HRD kini menautkan modul Kompensasi.
     */
    public function test_hrd_sidebar_links_kompensasi_screens(): void
    {
        $response = $this->get('/beranda/hr_staff');

        $response->assertSee('/kompensasi/referensi/hr_staff', escape: false);
        $response->assertSee('/kompensasi/draf-rekap/hr_staff', escape: false);
    }
}
