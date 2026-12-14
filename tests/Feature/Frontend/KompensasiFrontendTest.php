<?php

namespace Tests\Feature\Frontend;

use App\Modules\Kompensasi\Models\RekapGaji;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Kompensasi\Services\PayrollCalculationService;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Support\Role;
use Database\Seeders\SkalaGolonganSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi E2E Modul Kompensasi / Penggajian 1 Bulan:
 * referensi Golongan/SK Jabatan, kenaikan golongan +1 tingkat per 1 tahun masa kerja lintas grup,
 * gaji pokok penuh (tanpa prorata/UMK/rasio 75%), Guard U-25, ACC Pimpinan terkunci,
 * unduh PDF/CSV, view `v_master_pegawai_integrasi`, serta 0 teks lama.
 */
class KompensasiFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Siapkan referensi Divisi, 16 Skala Golongan, SK Jabatan, & 2 pegawai aktif.
     */
    private function seedCompensationFixtures(): void
    {
        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-01'],
            ['nama_divisi' => 'Sumber Daya Manusia & Umum', 'kepala_divisi' => 'Raka Pratama'],
        );

        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-02'],
            ['nama_divisi' => 'Keuangan & Akuntansi', 'kepala_divisi' => 'Hendra Wijaya'],
        );

        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-03'],
            ['nama_divisi' => 'Operasional & Produksi', 'kepala_divisi' => 'Budi Santoso'],
        );

        $this->seed(SkalaGolonganSeeder::class);

        BukuIndukPegawai::query()->updateOrCreate(
            ['nip' => '2026001'],
            [
                'kode_golongan' => '3A',
                'id_jabatan' => 'JAB-01',
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Raka Pratama',
                'pendidikan' => 'S1',
                'tgl_masuk_kerja' => '2026-01-10',
                'status_pegawai' => 'Aktif',
            ],
        );

        BukuIndukPegawai::query()->updateOrCreate(
            ['nip' => '2026002'],
            [
                'kode_golongan' => '1A',
                'id_jabatan' => null,
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Dina Lestari',
                'pendidikan' => 'SMA/SMK',
                'tgl_masuk_kerja' => '2026-06-01',
                'status_pegawai' => 'Aktif',
            ],
        );
    }

    /**
     * Seluruh 5 layar Kompensasi dirender bersih tanpa istilah lama (3 bulan / Rangkap / Modul 1..4 / UMK / 75%).
     */
    public function test_all_five_kompensasi_screens_render_without_legacy_terms(): void
    {
        $this->seedCompensationFixtures();

        $cases = [
            [Role::HrStaff, '/kompensasi/referensi'],
            [Role::Executive, '/kompensasi/referensi'],
            [Role::HrStaff, '/kompensasi/gaji-pokok'],
            [Role::HrStaff, '/kompensasi/draf-rekap'],
            [Role::Executive, '/kompensasi/acc-rekap'],
            [Role::PayrollStaff, '/kompensasi/distribusi'],
        ];

        foreach ($cases as [$role, $path]) {
            $response = $this->getAs($role, $path);
            $response->assertOk();
            $content = (string) $response->getContent();

            $this->assertStringNotContainsString('3 bulan', $content);
            $this->assertStringNotContainsString('3 Bulan', $content);
            $this->assertStringNotContainsString('3 Bln', $content);
            $this->assertStringNotContainsString('Rangkap 1', $content);
            $this->assertStringNotContainsString('Rangkap 2', $content);
            $this->assertStringNotContainsString('1/2 Rangkap', $content);
            $this->assertStringNotContainsString('200 pegawai', $content);
            $this->assertStringNotContainsString('Modul 1:', $content);
            $this->assertStringNotContainsString('Modul 3:', $content);
            $this->assertStringNotContainsString('75%', $content);
            $this->assertStringNotContainsString('UMK', $content);
        }
    }

    /**
     * HRD dapat mengelola referensi Skala Golongan & SK Jabatan dengan jejak audit;
     * Bagian Penggajian dan Admin Sistem ditolak (403).
     */
    public function test_hr_can_manage_compensation_references_and_others_are_forbidden(): void
    {
        $this->seedCompensationFixtures();
        $hr = $this->userWithRole(Role::HrStaff);
        $payroll = $this->userWithRole(Role::PayrollStaff);
        $admin = $this->userWithRole(Role::SysAdmin);

        $this->actingAs($hr)
            ->post('/kompensasi/referensi/golongan', [
                'kode_golongan' => '1A',
                'pendidikan_acuan' => 'SMA/SMK',
                'gaji_pokok_golongan' => 3050000,
            ])
            ->assertRedirect(route('kompensasi.referensi'));

        $this->assertDatabaseHas('skala_golongan', ['kode_golongan' => '1A', 'gaji_pokok_golongan' => 3050000]);
        $this->assertDatabaseHas('audit_perubahan', ['tabel_terdampak' => 'skala_golongan', 'id_baris' => '1A', 'aksi' => 'REF_GOLONGAN']);

        $this->actingAs($payroll)
            ->post('/kompensasi/referensi/golongan', ['kode_golongan' => '1A'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/kompensasi/referensi')
            ->assertForbidden();
    }

    /**
     * Pendidikan menentukan golongan awal dan tiap 1 tahun masa kerja naik 1 tingkat lintas grup hingga 4D,
     * tanpa prorata dan tanpa blokir rasio tunjangan.
     */
    public function test_grade_advances_one_tier_per_year_across_education_groups_without_prorata_or_ratio_block(): void
    {
        $this->seedCompensationFixtures();

        $cases = [
            ['nip' => '2026101', 'pendidikan' => 'SMA/SMK', 'tgl_masuk' => '2026-12-16', 'jabatan' => null, 'expected_gol' => '1A', 'expected_gp' => 3000000.0],
            ['nip' => '2026102', 'pendidikan' => 'SMA', 'tgl_masuk' => '2025-12-01', 'jabatan' => null, 'expected_gol' => '1B', 'expected_gp' => 3200000.0],
            ['nip' => '2026103', 'pendidikan' => 'SMK', 'tgl_masuk' => '2022-12-01', 'jabatan' => null, 'expected_gol' => '2A', 'expected_gp' => 3800000.0],
            ['nip' => '2026104', 'pendidikan' => 'D3', 'tgl_masuk' => '2024-12-01', 'jabatan' => null, 'expected_gol' => '2C', 'expected_gp' => 4300000.0],
            ['nip' => '2026105', 'pendidikan' => 'S1', 'tgl_masuk' => '2023-12-01', 'jabatan' => null, 'expected_gol' => '3D', 'expected_gp' => 5800000.0],
            ['nip' => '2026106', 'pendidikan' => 'S1', 'tgl_masuk' => '2022-12-01', 'jabatan' => 'JAB-04', 'expected_gol' => '4A', 'expected_gp' => 6200000.0],
            ['nip' => '2026107', 'pendidikan' => 'S2', 'tgl_masuk' => '2016-01-01', 'jabatan' => null, 'expected_gol' => '4D', 'expected_gp' => 7500000.0],
        ];

        // Perbesar tunjangan JAB-04 melebihi gaji pokok untuk memastikan tidak ada cek rasio 75%
        SkJabatan::query()->where('id_jabatan', 'JAB-04')->update([
            'nominal_tunjangan_jabatan' => 8000000,
        ]);

        foreach ($cases as $item) {
            BukuIndukPegawai::query()->updateOrCreate(
                ['nip' => $item['nip']],
                [
                    'kode_golongan' => '1A',
                    'id_jabatan' => $item['jabatan'],
                    'id_divisi' => 'DIV-01',
                    'nama_pegawai' => 'Uji '.$item['nip'],
                    'pendidikan' => $item['pendidikan'],
                    'tgl_masuk_kerja' => $item['tgl_masuk'],
                    'status_pegawai' => 'Aktif',
                ],
            );
        }

        $service = new PayrollCalculationService;
        $rekap = $service->generateMonthlyRecap('2026-12');

        foreach ($cases as $item) {
            $row = DB::table('detail_rekap_gaji')
                ->where('id_rekap', $rekap->id_rekap)
                ->where('nip', $item['nip'])
                ->first();

            $this->assertNotNull($row);
            $this->assertSame($item['expected_gol'], $row->kode_golongan, "Golongan {$item['nip']} tidak sesuai.");
            $this->assertEquals($item['expected_gp'], (float) $row->gaji_pokok, "Gaji pokok {$item['nip']} tidak sesuai.");
        }

        $hr = $this->userWithRole(Role::HrStaff);
        $this->actingAs($hr)
            ->post("/kompensasi/draf-rekap/{$rekap->id_rekap}/ajukan")
            ->assertRedirect(route('kompensasi.draf-rekap', ['periode' => '2026-12']));

        $this->assertSame('Diajukan', $rekap->fresh()->status_acc_rekap);
    }

    /**
     * Siklus penuh Event 3 Kompensasi (1 Bulan):
     * Proses kalkulasi 1 bulan -> Unduh PDF Dok. 11 -> Ajukan -> Guard U-25 sebelum ACC ->
     * Tolak Pimpinan -> Ajukan ulang -> ACC & Kunci -> Unduh PDF A4 & CSV -> Tandai Diserahkan -> Cek View Integrasi.
     */
    public function test_full_event3_monthly_payroll_lifecycle_and_guard_u25(): void
    {
        $this->seedCompensationFixtures();

        $hr = $this->userWithRole(Role::HrStaff);
        $exec = $this->userWithRole(Role::Executive);
        $payroll = $this->userWithRole(Role::PayrollStaff);

        // 1. HRD memproses gaji 1 bulan (periode 2026-12)
        $this->actingAs($hr)
            ->post('/kompensasi/gaji-pokok/proses', [
                'periode' => '2026-12',
            ])
            ->assertRedirect(route('kompensasi.gaji-pokok', ['periode' => '2026-12']));

        $rekap = RekapGaji::query()->where('periode', '2026-12')->firstOrFail();
        $this->assertSame('Draf', $rekap->status_acc_rekap);

        // Unduh PDF Dok. 11 (Data Golongan & Gaji Pokok 1 Bulan) + blokir Penggajian
        $gajiPokokPdf = $this->actingAs($hr)->get('/kompensasi/gaji-pokok/pdf?periode=2026-12');
        $gajiPokokPdf->assertOk();
        $gajiPokokPdf->assertHeader('content-type', 'application/pdf');
        $this->actingAs($payroll)->get('/kompensasi/gaji-pokok/pdf?periode=2026-12')->assertForbidden();

        // 2026001: S1 0 tahun -> 3A (4.850.000) + JAB-01 (750.000) = 5.600.000
        $this->assertDatabaseHas('detail_rekap_gaji', [
            'id_rekap' => $rekap->id_rekap,
            'nip' => '2026001',
            'kode_golongan' => '3A',
            'gaji_pokok' => 4850000,
            'tunjangan_jabatan' => 750000,
            'total_gaji_dan_tunjangan' => 5600000,
        ]);

        // 2026002: SMA/SMK 0 tahun -> 1A (3.000.000), non-struktural -> tunjangan = 0
        $this->assertDatabaseHas('detail_rekap_gaji', [
            'id_rekap' => $rekap->id_rekap,
            'nip' => '2026002',
            'kode_golongan' => '1A',
            'tunjangan_jabatan' => 0,
            'total_gaji_dan_tunjangan' => 3000000,
        ]);

        // 2. HRD mengajukan Draf ke Pimpinan
        $this->actingAs($hr)
            ->post("/kompensasi/draf-rekap/{$rekap->id_rekap}/ajukan")
            ->assertRedirect(route('kompensasi.draf-rekap', ['periode' => '2026-12']));

        $this->assertSame('Diajukan', $rekap->fresh()->status_acc_rekap);

        // Sebelum ACC Pimpinan, Dok. 12 menampilkan placeholder menunggu ACC & terkunci Penggajian
        $this->actingAs($hr)->get('/kompensasi/draf-rekap?periode=2026-12')
            ->assertOk()
            ->assertSee('DISUSUN SECARA ELEKTRONIK', escape: false)
            ->assertSee('Menunggu ACC Pimpinan', escape: false)
            ->assertSee('Terkunci — Menunggu ACC Pimpinan', escape: false)
            ->assertDontSee('DI-ACC SECARA ELEKTRONIK', escape: false);

        $this->actingAs($exec)->get('/kompensasi/acc-rekap')
            ->assertOk()
            ->assertSee('Menunggu ACC Pimpinan', escape: false)
            ->assertSee('Terkunci — Menunggu ACC Pimpinan', escape: false);

        // Guard U-25: Bagian Penggajian ditolak (403) mengunduh rekap sebelum Di-ACC
        $this->actingAs($payroll)
            ->get("/kompensasi/distribusi/{$rekap->id_rekap}/pdf")
            ->assertForbidden();
        $this->actingAs($payroll)
            ->get("/kompensasi/distribusi/{$rekap->id_rekap}/csv")
            ->assertForbidden();

        // 3. Pimpinan menolak -> Revisi, lalu HRD ajukan ulang, lalu Pimpinan sahkan (ACC)
        $this->actingAs($exec)
            ->post("/kompensasi/acc-rekap/{$rekap->id_rekap}/tolak", [
                'catatan_acc' => 'Periksa ulang pegawai divisi SDM.',
            ])
            ->assertRedirect(route('kompensasi.acc-rekap'));
        $this->assertSame('Revisi', $rekap->fresh()->status_acc_rekap);

        $this->actingAs($hr)
            ->post("/kompensasi/draf-rekap/{$rekap->id_rekap}/ajukan")
            ->assertRedirect(route('kompensasi.draf-rekap', ['periode' => '2026-12']));

        $this->actingAs($exec)
            ->post("/kompensasi/acc-rekap/{$rekap->id_rekap}/sahkan")
            ->assertRedirect(route('kompensasi.acc-rekap'));
        $this->assertSame('ACC', $rekap->fresh()->status_acc_rekap);

        // HRD dilarang memproses ulang periode yang sudah ACC
        $this->actingAs($hr)
            ->post('/kompensasi/gaji-pokok/proses', ['periode' => '2026-12'])
            ->assertUnprocessable();

        // 4. Bagian Penggajian mengunduh PDF + CSV rekap resmi (sesudah ACC, sebelum arsipkan)
        $distResp = $this->actingAs($payroll)
            ->get('/kompensasi/distribusi');
        $distResp->assertOk();
        $distResp->assertSee($rekap->id_rekap, escape: false);
        $distResp->assertSee('DI-ACC SECARA ELEKTRONIK', escape: false);
        $distResp->assertSee('Menunggu Konfirmasi Terima Penggajian', escape: false);
        $distResp->assertDontSee('DITERIMA &amp; DIARSIPKAN', escape: false);

        $pdfResp = $this->actingAs($payroll)
            ->get("/kompensasi/distribusi/{$rekap->id_rekap}/pdf");
        $pdfResp->assertOk();
        $pdfResp->assertHeader('content-type', 'application/pdf');

        $csvResp = $this->actingAs($payroll)
            ->get("/kompensasi/distribusi/{$rekap->id_rekap}/csv");
        $csvResp->assertOk();
        $this->assertStringContainsString('5600000.00', $csvResp->streamedContent());

        // Tandai diserahkan -> stempel Bagian Penggajian berubah menjadi DITERIMA & DIARSIPKAN
        $this->actingAs($payroll)
            ->post("/kompensasi/distribusi/{$rekap->id_rekap}/arsipkan")
            ->assertRedirect(route('kompensasi.distribusi'));
        $this->assertNotNull($rekap->fresh()->tgl_serah_penggajian);

        $this->actingAs($payroll)->get('/kompensasi/distribusi')
            ->assertOk()
            ->assertSee('DITERIMA &amp; DIARSIPKAN', escape: false);

        // 5. Kontrak View Integrasi PostgreSQL `v_master_pegawai_integrasi`
        $integrationRows = DB::select('SELECT * FROM v_master_pegawai_integrasi ORDER BY nip');
        $this->assertNotEmpty($integrationRows);
        $this->assertSame(
            ['nip', 'nama_pegawai', 'id_divisi', 'nama_divisi', 'id_jabatan', 'nama_jabatan', 'status_pegawai', 'tgl_masuk_kerja', 'updated_at'],
            array_keys((array) $integrationRows[0]),
        );
    }

    /**
     * Kalkulasi batch 2.000 pegawai berjalan cepat dan memenuhi target NFR-01 (< 120 detik).
     */
    public function test_batch_calculation_scales_efficiently_for_2000_employees(): void
    {
        $this->seedCompensationFixtures();
        $now = now()->toDateTimeString();
        $rows = [];

        for ($i = 1; $i <= 2000; $i++) {
            $rows[] = [
                'nip' => '2027'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'kode_golongan' => '1A',
                'id_jabatan' => ($i % 5 === 0) ? 'JAB-01' : null,
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Pegawai Batch '.$i,
                'pendidikan' => 'SMA/SMK',
                'tgl_masuk_kerja' => '2023-01-15',
                'status_pegawai' => 'Aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('buku_induk_pegawai')->insert($chunk);
        }

        $service = new PayrollCalculationService;
        $started = microtime(true);
        $rekap = $service->generateMonthlyRecap('2026-10');
        $elapsedSeconds = microtime(true) - $started;

        $this->assertLessThan(15.0, $elapsedSeconds);
        $this->assertSame(2002, $rekap->details()->count());
        $this->assertTrue(Schema::hasTable('rekap_gaji'));
    }
}
