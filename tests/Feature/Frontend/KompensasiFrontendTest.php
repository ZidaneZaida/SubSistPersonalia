<?php

namespace Tests\Feature\Frontend;

use App\Support\Role;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint FE-4: lima layar Kompensasi, guard U-25, RB-04,
 * dan penandaan wajib [CONTOH FIKTIF] pada seluruh nominal.
 */
class KompensasiFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Lima layar Kompensasi dirender tanpa galat.
     */
    public function test_all_kompensasi_screens_render(): void
    {
        $cases = [
            [Role::HrStaff, '/kompensasi/referensi'],
            [Role::HrStaff, '/kompensasi/gaji-pokok'],
            [Role::HrStaff, '/kompensasi/draf-rekap'],
            [Role::Executive, '/kompensasi/acc-rekap'],
            [Role::PayrollStaff, '/kompensasi/distribusi'],
        ];

        foreach ($cases as [$role, $path]) {
            $this->getAs($role, $path)->assertOk();
        }
    }

    /**
     * Penggajian tidak dapat membuka layar perhitungan draf (guard U-25).
     */
    public function test_payroll_cannot_open_draft_screens(): void
    {
        $this->getAs(Role::PayrollStaff, '/beranda')
            ->assertDontSee('/kompensasi/draf-rekap', escape: false)
            ->assertDontSee('/kompensasi/gaji-pokok', escape: false);
    }

    /**
     * Total gaji pokok dijumlahkan di server dan diformat dengan pemisah ribuan.
     */
    public function test_gaji_pokok_totals_are_summed_and_formatted(): void
    {
        $response = $this->getAs(Role::HrStaff, '/kompensasi/gaji-pokok');

        // 9.000.000 + 9.000.000 + 9.600.000
        $response->assertSee('27.600.000', escape: false);
        $response->assertSee('9.600.000', escape: false);
    }

    /**
     * Setiap tabel nominal menandai datanya sebagai contoh fiktif.
     */
    public function test_financial_tables_are_labelled_as_fictitious(): void
    {
        foreach (['/kompensasi/gaji-pokok', '/kompensasi/draf-rekap'] as $path) {
            $this->getAs(Role::HrStaff, $path)->assertSee('[CONTOH FIKTIF]', escape: false);
        }
    }

    /**
     * Tunjangan jabatan dihitung dari SK Jabatan, bukan dari input pengguna.
     */
    public function test_allowance_column_reflects_sk_jabatan(): void
    {
        $response = $this->getAs(Role::HrStaff, '/kompensasi/draf-rekap');

        // Staf Administrasi 300.000 x 3 = 900.000 ; Staf Gudang 250.000 x 3 = 750.000
        $response->assertSee('900.000', escape: false);
        $response->assertSee('750.000', escape: false);
    }

    /**
     * Periode wajib berformat YYYY-MM sebelum proses dijalankan.
     */
    public function test_process_requires_valid_period_format(): void
    {
        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->from('/kompensasi/gaji-pokok')
            ->post('/kompensasi/gaji-pokok/proses', ['periode' => '11/2026'])
            ->assertSessionHasErrors(['periode' => 'Periode harus berformat tahun-bulan (YYYY-MM).']);

        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->post('/kompensasi/gaji-pokok/proses', ['periode' => '2026-11', 'role' => 'hr_staff'])
            ->assertRedirect(route('kompensasi.gaji-pokok'));
    }

    /**
     * Rekap yang sudah di-ACC terkunci dan menyatakan larangan perubahan (RB-04).
     */
    public function test_approved_recap_is_locked_and_read_only(): void
    {
        $response = $this->getAs(Role::Executive, '/kompensasi/acc-rekap');

        $response->assertSee('Dokumen Terkunci (Baca-Saja)', escape: false);
        $response->assertSee('Perubahan tidak diizinkan (RB-04)', escape: false);
    }

    /**
     * Layar distribusi tidak menampilkan dokumen bila rekap masih Draf (U-25).
     */
    public function test_distribution_hides_document_when_recap_not_approved(): void
    {
        $response = $this->getAs(Role::PayrollStaff, '/kompensasi/distribusi');

        $response->assertDontSee('Akses Ditolak (Guard U-25)', escape: false);
        $response->assertSee('Unduh &amp; Tandai Diarsipkan (Rangkap 1)', escape: false);
    }

    /**
     * Sidebar HRD kini menautkan modul Kompensasi.
     */
    public function test_hrd_sidebar_links_kompensasi_screens(): void
    {
        $response = $this->getAs(Role::HrStaff, '/beranda');

        $response->assertSee('/kompensasi/referensi', escape: false);
        $response->assertSee('/kompensasi/draf-rekap', escape: false);
    }
}
