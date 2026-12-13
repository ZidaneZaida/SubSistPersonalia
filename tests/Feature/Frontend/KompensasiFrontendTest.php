<?php

namespace Tests\Feature\Frontend;

use App\Support\Role;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint FE-4: lima layar Kompensasi, matriks Pendidikan x Masa Kerja,
 * tunjangan berbasis Tingkatan Jabatan, guard U-25, RB-04, dan penandaan [CONTOH FIKTIF].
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
            [Role::Executive, '/kompensasi/referensi'],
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
     * SCR-KOM-01 menampilkan matriks Pendidikan x Masa Kerja, Tingkatan Jabatan, dan simulator.
     */
    public function test_referensi_displays_education_tenure_matrix_and_position_levels(): void
    {
        $response = $this->getAs(Role::HrStaff, '/kompensasi/referensi');

        $response->assertSee('SMA/SMK', escape: false);
        $response->assertSee('D3', escape: false);
        $response->assertSee('S1', escape: false);
        $response->assertSee('S2', escape: false);
        $response->assertSee('Tingkat 1 — Pelaksana / Staf', escape: false);
        $response->assertSee('Tingkat 4 — Manajer / Kepala Divisi', escape: false);
        $response->assertSee('data-compensation-simulator', escape: false);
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
     * Total gaji pokok dijumlahkan di server dan menampilkan Pendidikan serta Masa Kerja.
     */
    public function test_gaji_pokok_totals_are_summed_and_formatted(): void
    {
        $response = $this->getAs(Role::HrStaff, '/kompensasi/gaji-pokok');

        // 9.000.000 + 9.000.000 + 9.900.000 + 12.600.000 + 18.300.000 + 27.600.000 = 86.400.000
        $response->assertSee('86.400.000', escape: false);
        $response->assertSee('27.600.000', escape: false);
        $response->assertSee('Pendidikan', escape: false);
        $response->assertSee('Lama Masa Kerja', escape: false);
    }

    /**
     * Setiap tabel nominal menandai datanya sebagai contoh fiktif.
     */
    public function test_financial_tables_are_labelled_as_fictitious(): void
    {
        foreach (['/kompensasi/referensi', '/kompensasi/gaji-pokok', '/kompensasi/draf-rekap'] as $path) {
            $this->getAs(Role::HrStaff, $path)->assertSee('[CONTOH FIKTIF]', escape: false);
        }
    }

    /**
     * Tunjangan jabatan dihitung dari Tingkatan Jabatan pada SK Jabatan (Dok. 10).
     */
    public function test_allowance_column_reflects_position_tier_sk_jabatan(): void
    {
        $response = $this->getAs(Role::HrStaff, '/kompensasi/draf-rekap');

        $response->assertSee('Tingkatan Jabatan', escape: false);
        $response->assertSee('1.500.000', escape: false);
        $response->assertSee('1.200.000', escape: false);
        $response->assertSee('3.750.000', escape: false);
        $response->assertSee('7.500.000', escape: false);
        $response->assertSee('13.500.000', escape: false);
        $response->assertSee('115.350.000', escape: false);
    }

    /**
     * Periode wajib berformat YYYY-MM sebelum proses dijalankan.
     */
    public function test_process_requires_valid_period_format(): void
    {
        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->from('/kompensasi/gaji-pokok')
            ->post('/kompensasi/gaji-pokok/proses', ['periode' => '11/2026'])
            ->assertSessionHasErrors(['periode' => 'Periode harus berformat tahun-bulan (YYYY-MM).']);

        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->post('/kompensasi/gaji-pokok/proses', ['periode' => '2026-11'])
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
        $response->assertSee('Rp115.350.000', escape: false);
    }

    /**
     * Simulasi alur ajukan Draf -> Guard U-25 memblokir Penggajian -> ACC Pimpinan membuka distribusi.
     */
    public function test_draft_submission_blocks_distribution_until_executive_approves(): void
    {
        $hrUser = $this->userWithRole(Role::HrStaff);
        $this->actingAs($hrUser)->withSession(['mfa_verified' => true])
            ->post('/kompensasi/draf-rekap/ajukan')
            ->assertRedirect(route('kompensasi.draf-rekap'));

        // Guard U-25: bila status masih draf/menunggu, Penggajian melihat banner blokir
        $this->getAs(Role::PayrollStaff, '/kompensasi/distribusi?status=draf')
            ->assertSee('Akses Ditolak (Guard U-25)', escape: false)
            ->assertDontSee('Unduh &amp; Tandai Diarsipkan (Rangkap 1)', escape: false);

        // Pimpinan dapat mensimulasikan Menunggu ACC lalu mengesahkan kembali
        $execUser = $this->userWithRole(Role::Executive);
        $this->actingAs($execUser)->withSession(['mfa_verified' => true])
            ->post('/kompensasi/acc-rekap/simulasi-draf')
            ->assertRedirect(route('kompensasi.acc-rekap'));

        $this->actingAs($execUser)->withSession(['mfa_verified' => true])
            ->get('/kompensasi/acc-rekap')
            ->assertSee('Sahkan (ACC) Rekap Periode Ini', escape: false);

        $this->actingAs($execUser)->withSession(['mfa_verified' => true])
            ->post('/kompensasi/acc-rekap/sahkan')
            ->assertRedirect(route('kompensasi.acc-rekap'));
    }

    /**
     * Layar distribusi menampilkan dokumen bila rekap sudah Di-ACC.
     */
    public function test_distribution_shows_document_when_recap_approved(): void
    {
        $response = $this->getAs(Role::PayrollStaff, '/kompensasi/distribusi');

        $response->assertDontSee('Akses Ditolak (Guard U-25)', escape: false);
        $response->assertSee('Unduh &amp; Tandai Diarsipkan (Rangkap 1)', escape: false);
        $response->assertSee('Rp115.350.000', escape: false);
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
