<?php

namespace Tests\Feature\Frontend;

use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Modules\PegawaiPsdm\Models\ProgramPelatihan;
use App\Modules\PegawaiPsdm\Models\RiwayatSertifikasi;
use App\Support\Role;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi E2E Sprint 3 Modul Buku Induk & PSDM:
 * daftar Buku Induk (tanpa batas 200 & tanpa kolom gaji), profil + mutasi audit,
 * anti-IDOR antar pegawai, usulan peserta Aktif (RB-01), ACC/Tolak Pimpinan,
 * Guard U-13, Surat Tugas PDF ber-QR & verifikasi publik, unggah sertifikat
 * ke disk `private`, serta siklus Unggah Ulang -> Lulus.
 */
class PegawaiPsdmFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Siapkan referensi Divisi, Golongan, Jabatan, serta 3 pegawai (`2026001` Aktif, `2026002` Aktif, `2026004` Non-Aktif).
     */
    private function seedPegawaiFixtures(): void
    {
        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-01'],
            ['nama_divisi' => 'Sumber Daya Manusia & Umum', 'kepala_divisi' => 'Raka Pratama'],
        );

        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-02'],
            ['nama_divisi' => 'Keuangan & Akuntansi', 'kepala_divisi' => 'Hendra Wijaya'],
        );

        SkalaGolongan::query()->firstOrCreate(
            ['kode_golongan' => '1A'],
            ['pendidikan_acuan' => 'SMA/SMK', 'gaji_pokok_golongan' => 3000000],
        );

        SkalaGolongan::query()->firstOrCreate(
            ['kode_golongan' => '3A'],
            ['pendidikan_acuan' => 'S1', 'gaji_pokok_golongan' => 4850000],
        );

        SkJabatan::query()->firstOrCreate(
            ['id_jabatan' => 'JAB-01'],
            [
                'id_divisi' => 'DIV-01',
                'no_sk_jabatan' => 'SK-JAB/2026/001',
                'nama_jabatan' => 'Staf Administrasi Personalia',
                'nominal_tunjangan_jabatan' => 750000,
                'tgl_berlaku' => '2026-01-01',
            ],
        );

        BukuIndukPegawai::query()->firstOrCreate(
            ['nip' => '2026001'],
            [
                'kode_golongan' => '3A',
                'id_jabatan' => 'JAB-01',
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Raka Pratama',
                'pendidikan' => 'S1',
                'tgl_masuk_kerja' => now()->subYears(2)->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
        );

        BukuIndukPegawai::query()->firstOrCreate(
            ['nip' => '2026002'],
            [
                'kode_golongan' => '1A',
                'id_jabatan' => null,
                'id_divisi' => 'DIV-02',
                'nama_pegawai' => 'Dina Lestari',
                'pendidikan' => 'SMA/SMK',
                'tgl_masuk_kerja' => now()->subYears(1)->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
        );

        BukuIndukPegawai::query()->firstOrCreate(
            ['nip' => '2026004'],
            [
                'kode_golongan' => '1A',
                'id_jabatan' => null,
                'id_divisi' => 'DIV-02',
                'nama_pegawai' => 'Budi Santoso',
                'pendidikan' => 'SMA/SMK',
                'tgl_masuk_kerja' => now()->subYears(3)->toDateString(),
                'status_pegawai' => 'Non-Aktif',
            ],
        );
    }

    /**
     * Seluruh 6 layar Pegawai & PSDM dirender tanpa galat dan bebas istilah v1 (200 pegawai / Gaji Pokok / Keluarga).
     */
    public function test_all_six_pegawai_psdm_screens_render_without_legacy_terms(): void
    {
        $this->seedPegawaiFixtures();

        $cases = [
            [Role::HrStaff, '/pegawai/buku-induk'],
            [Role::HrStaff, '/pegawai/2026001/profil'],
            [Role::HrStaff, '/psdm/pelatihan'],
            [Role::Executive, '/psdm/acc-pelatihan'],
            [Role::HrStaff, '/psdm/surat-tugas'],
            [Role::HrStaff, '/psdm/arsip-sertifikat'],
        ];

        foreach ($cases as [$role, $path]) {
            $response = $this->getAs($role, $path);
            $response->assertOk();
            $html = (string) $response->getContent();
            $mainPos = strpos($html, '<main id="main-content"');
            $mainContent = $mainPos !== false ? substr($html, $mainPos) : $html;

            $this->assertStringNotContainsString('200 pegawai', $mainContent);
            $this->assertStringNotContainsString('s/d 200', $mainContent);
            $this->assertStringNotContainsString('Gaji Pokok', $mainContent);
            $this->assertStringNotContainsString('Nama Anggota Keluarga', $mainContent);
        }

        $this->assertFalse(Schema::hasColumn('buku_induk_pegawai', 'masa_kerja'));
    }

    /**
     * Daftar Buku Induk mendukung filter divisi/golongan/status, ukuran halaman, PDF Dok. 6, & NIP asing -> 404.
     */
    public function test_buku_induk_filtering_pdf_and_unknown_nip_handling(): void
    {
        $this->seedPegawaiFixtures();
        $hr = $this->userWithRole(Role::HrStaff);

        $filtered = $this->actingAs($hr)
            ->get('/pegawai/buku-induk?divisi=DIV-01&golongan=3A&per_page=1000');

        $filtered->assertOk();
        $filtered->assertSee('2026001', escape: false);
        $filtered->assertSee('(50 / halaman)', escape: false);
        $filtered->assertSee('Laporan Buku Induk Pegawai', escape: false);
        $filtered->assertSee('DOKUMEN DIGITAL RESMI — DOK. 6', escape: false);
        $filtered->assertSee('Sumber Daya Manusia &amp; Umum', escape: false);
        $filtered->assertSee('Dibuat oleh,', escape: false);
        $filtered->assertSee('Diketahui oleh,', escape: false);
        $filtered->assertSee('DISUSUN SECARA ELEKTRONIK', escape: false);
        $filtered->assertSee('DIKETAHUI SECARA ELEKTRONIK', escape: false);
        $filtered->assertDontSee('2026002', escape: false);

        $pdf = $this->actingAs($hr)
            ->get('/pegawai/buku-induk/pdf?divisi=DIV-01');
        $pdf->assertOk();
        $pdf->assertHeader('content-type', 'application/pdf');

        $this->getAs(Role::HrStaff, '/pegawai/9999999/profil')->assertNotFound();
    }

    /**
     * Anti-IDOR profil pegawai: pegawai melihat profil sendiri (200), ditolak ke profil lain (403),
     * & HRD dapat melakukan mutasi yang tercatat di audit_perubahan.
     */
    public function test_employee_profile_anti_idor_and_hr_mutation_audit(): void
    {
        $this->seedPegawaiFixtures();
        $hr = $this->userWithRole(Role::HrStaff);

        $empOne = $this->userWithRole(Role::Employee);
        $empOne->forceFill(['nip' => '2026001'])->save();

        // Pegawai 2026001 tidak bisa membuka daftar Buku Induk atau profil 2026002
        $this->actingAs($empOne)->get('/pegawai/buku-induk')->assertForbidden();
        $this->actingAs($empOne)->get('/pegawai/2026002/profil')->assertForbidden();
        $this->actingAs($empOne)->get('/pegawai/2026001/profil')->assertOk()->assertSee('Raka Pratama', escape: false);

        // HRD melakukan mutasi divisi & status
        $this->actingAs($hr)
            ->patch('/pegawai/2026002', [
                'id_divisi' => 'DIV-01',
                'kode_golongan' => '1A',
                'id_jabatan' => 'JAB-01',
                'pendidikan' => 'D3',
                'status_pegawai' => 'Aktif',
            ])
            ->assertRedirect(route('pegawai.profil', ['nip' => '2026002']))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('buku_induk_pegawai', [
            'nip' => '2026002',
            'id_divisi' => 'DIV-01',
            'id_jabatan' => 'JAB-01',
            'pendidikan' => 'D3',
        ]);

        $this->assertDatabaseHas('audit_perubahan', [
            'tabel_terdampak' => 'buku_induk_pegawai',
            'id_baris' => '2026002',
            'aksi' => 'PEGAWAI_MUTASI',
        ]);
    }

    /**
     * Siklus penuh Event 2 PSDM:
     * Tolak peserta Non-Aktif (RB-01) -> Buat usulan Aktif -> Tolak Pimpinan ber-catatan ->
     * ACC Pimpinan -> Guard U-13 -> Surat Tugas PDF ber-QR & verifikasi publik ->
     * Unggah sertifikat ke disk `private` -> HRD minta Unggah Ulang -> Unggah ulang ->
     * HRD verifikasi Lulus -> Muncul di profil Buku Induk -> Anti-IDOR 403 lintas pegawai.
     */
    public function test_full_event2_psdm_lifecycle_with_anti_idor_and_guards(): void
    {
        Storage::fake('private');
        $this->seedPegawaiFixtures();

        $hr = $this->userWithRole(Role::HrStaff);
        $exec = $this->userWithRole(Role::Executive);

        $empOne = $this->userWithRole(Role::Employee);
        $empOne->forceFill(['nip' => '2026001'])->save();

        $empTwo = $this->userWithRole(Role::Employee);
        $empTwo->forceFill(['nip' => '2026002'])->save();

        // 1. Tolak peserta Non-Aktif dan NIP tidak dikenal (RB-01)
        $this->actingAs($hr)
            ->from('/psdm/pelatihan')
            ->post('/psdm/pelatihan', [
                'program' => 'Audit Kepatuhan Administrasi SDM',
                'tgl_pelatihan' => now()->addDays(10)->toDateString(),
                'peserta' => ['2026004'],
            ])
            ->assertSessionHasErrors(['peserta.0' => 'Peserta harus berasal dari Buku Induk Aktif (RB-01).']);

        // 2. HRD mengusulkan 2 peserta Aktif
        $this->actingAs($hr)
            ->post('/psdm/pelatihan', [
                'program' => 'Audit Kepatuhan Administrasi SDM',
                'tgl_pelatihan' => now()->addDays(10)->toDateString(),
                'peserta' => ['2026001', '2026002'],
            ])
            ->assertRedirect(route('psdm.pelatihan'))
            ->assertSessionHas('status');

        $program = ProgramPelatihan::query()->firstOrFail();
        $this->assertSame('Pending', $program->status_acc_pelatihan);

        // Sebelum ACC Pimpinan, Dok. 7 menampilkan placeholder Menunggu ACC Pimpinan
        $this->actingAs($exec)->get('/psdm/acc-pelatihan')
            ->assertOk()
            ->assertSee('DISUSUN SECARA ELEKTRONIK', escape: false)
            ->assertSee('Menunggu ACC Pimpinan', escape: false)
            ->assertDontSee('DI-ACC SECARA ELEKTRONIK', escape: false);

        // Guard U-13: Terbitkan Surat Tugas sebelum ACC ditolak 422
        $this->actingAs($hr)
            ->post("/psdm/surat-tugas/{$program->id_pelatihan}/terbitkan")
            ->assertUnprocessable();

        // HRD tidak boleh memanggil rute ACC Pimpinan -> 403
        $this->actingAs($hr)
            ->post("/psdm/acc-pelatihan/{$program->id_pelatihan}/acc")
            ->assertForbidden();

        // 3. Pimpinan menolak dengan catatan wajib -> status Tolak
        $this->actingAs($exec)
            ->post("/psdm/acc-pelatihan/{$program->id_pelatihan}/tolak", [
                'catatan_acc' => 'Tambahkan jadwal evaluasi pasca pelatihan.',
            ])
            ->assertRedirect(route('psdm.acc-pelatihan'));

        $program->refresh();
        $this->assertSame('Tolak', $program->status_acc_pelatihan);
        $this->assertSame('Tambahkan jadwal evaluasi pasca pelatihan.', $program->catatan_acc);

        // 4. Pimpinan mengesahkan (ACC) + cetak PDF Dok. 7
        $this->actingAs($exec)
            ->post("/psdm/acc-pelatihan/{$program->id_pelatihan}/acc")
            ->assertRedirect(route('psdm.acc-pelatihan'));

        $this->assertSame('ACC', $program->fresh()->status_acc_pelatihan);

        // Sesudah ACC Pimpinan, Dok. 7 menampilkan stempel DI-ACC SECARA ELEKTRONIK
        $this->actingAs($exec)->get('/psdm/acc-pelatihan')
            ->assertOk()
            ->assertSee('DI-ACC SECARA ELEKTRONIK', escape: false)
            ->assertDontSee('Menunggu ACC Pimpinan', escape: false);

        $usulanPdf = $this->actingAs($hr)->get("/psdm/acc-pelatihan/{$program->id_pelatihan}/pdf");
        $usulanPdf->assertOk();
        $usulanPdf->assertHeader('content-type', 'application/pdf');
        $this->actingAs($empOne)->get("/psdm/acc-pelatihan/{$program->id_pelatihan}/pdf")->assertForbidden();

        // 5. HRD menerbitkan Surat Tugas secara atomik & idempoten
        $this->actingAs($hr)
            ->post("/psdm/surat-tugas/{$program->id_pelatihan}/terbitkan")
            ->assertRedirect(route('psdm.surat-tugas'));

        $rwtOne = RiwayatSertifikasi::query()
            ->where('id_pelatihan', $program->id_pelatihan)
            ->where('nip', '2026001')
            ->firstOrFail();

        $rwtTwo = RiwayatSertifikasi::query()
            ->where('id_pelatihan', $program->id_pelatihan)
            ->where('nip', '2026002')
            ->firstOrFail();

        $firstNoSt = $rwtOne->no_surat_tugas;
        $this->assertNotNull($firstNoSt);
        $this->assertNotNull($rwtOne->st_qr_hash);

        // Panggilan kedua tetap mempertahankan nomor Surat Tugas yang sama (idempoten)
        $this->actingAs($hr)
            ->post("/psdm/surat-tugas/{$program->id_pelatihan}/terbitkan")
            ->assertRedirect(route('psdm.surat-tugas'));
        $this->assertSame($firstNoSt, $rwtOne->fresh()->no_surat_tugas);

        // Anti-IDOR Surat Tugas PDF: Pegawai 1 boleh unduh miliknya (200), ditolak unduh milik Pegawai 2 (403)
        $pdfResp = $this->actingAs($empOne)->get("/psdm/surat-tugas/{$rwtOne->id_riwayat}/pdf");
        $pdfResp->assertOk();
        $pdfResp->assertHeader('content-type', 'application/pdf');
        $this->actingAs($empOne)->get("/psdm/surat-tugas/{$rwtTwo->id_riwayat}/pdf")->assertForbidden();

        // Verifikasi QR publik Surat Tugas valid tanpa membocorkan nama pegawai
        $qrResp = $this->get("/verifikasi-dokumen/{$rwtOne->st_qr_hash}");
        $qrResp->assertOk();
        $qrResp->assertSee('Surat Tugas Pelatihan (PSDM)', escape: false);
        $qrResp->assertSee($firstNoSt, escape: false);
        $qrResp->assertDontSee('Raka Pratama', escape: false);

        // 6. Pegawai 1 mencoba unggah sertifikat untuk Surat Tugas Pegawai 2 -> 403 (anti-IDOR)
        $this->actingAs($empOne)->post('/psdm/arsip-sertifikat', [
            'id_riwayat' => $rwtTwo->id_riwayat,
            'no_sertifikat' => 'SERT-ILEGAL',
            'nama_sertifikasi' => 'Tidak Sah',
            'tgl_sertifikat' => now()->toDateString(),
            'sertifikat' => UploadedFile::fake()->create('ilegal.pdf', 150, 'application/pdf'),
        ])->assertForbidden();

        // 7. Pegawai 1 mengunggah sertifikat miliknya ke disk `private`
        $this->actingAs($empOne)->post('/psdm/arsip-sertifikat', [
            'id_riwayat' => $rwtOne->id_riwayat,
            'no_sertifikat' => 'SERT-PSDM-001',
            'nama_sertifikasi' => 'Certified Audit SDM',
            'tgl_sertifikat' => now()->toDateString(),
            'sertifikat' => UploadedFile::fake()->create('sertifikat-1.pdf', 300, 'application/pdf'),
        ])->assertRedirect(route('psdm.arsip-sertifikat'));

        $rwtOne->refresh();
        $firstFile = $rwtOne->file_sertifikat;
        $this->assertNotNull($firstFile);
        Storage::disk('private')->assertExists($firstFile);

        // Anti-IDOR unduhan sertifikat privat
        $this->actingAs($empTwo)->get("/psdm/sertifikat/{$rwtOne->id_riwayat}/berkas")->assertForbidden();
        $this->actingAs($empOne)->get("/psdm/sertifikat/{$rwtOne->id_riwayat}/berkas")->assertOk();
        $this->actingAs($hr)
            ->get("/psdm/sertifikat/{$rwtOne->id_riwayat}/berkas")
            ->assertOk();

        // 8. HRD meminta Unggah Ulang (tanpa alasan ditolak validasi; dengan alasan tersimpan)
        $this->actingAs($hr)
            ->from('/psdm/arsip-sertifikat')
            ->post("/psdm/arsip-sertifikat/{$rwtOne->id_riwayat}/verifikasi", [
                'status_kelulusan' => 'Unggah Ulang',
                'catatan_verifikasi' => '',
            ])
            ->assertSessionHasErrors(['catatan_verifikasi']);

        $this->actingAs($hr)
            ->post("/psdm/arsip-sertifikat/{$rwtOne->id_riwayat}/verifikasi", [
                'status_kelulusan' => 'Unggah Ulang',
                'catatan_verifikasi' => 'Scan buram, unggah ulang PDF berwarna.',
            ])
            ->assertRedirect(route('psdm.arsip-sertifikat'));

        $this->assertSame('Unggah Ulang', $rwtOne->fresh()->status_kelulusan);

        // 9. Pegawai 1 mengunggah ulang berkas pengganti -> berkas lama terhapus -> HRD verifikasi Lulus
        $this->actingAs($empOne)->post('/psdm/arsip-sertifikat', [
            'id_riwayat' => $rwtOne->id_riwayat,
            'no_sertifikat' => 'SERT-PSDM-001-REV',
            'nama_sertifikasi' => 'Certified Audit SDM',
            'tgl_sertifikat' => now()->toDateString(),
            'sertifikat' => UploadedFile::fake()->create('sertifikat-jelas.pdf', 320, 'application/pdf'),
        ])->assertRedirect(route('psdm.arsip-sertifikat'));

        $rwtOne->refresh();
        Storage::disk('private')->assertMissing($firstFile);
        Storage::disk('private')->assertExists($rwtOne->file_sertifikat);

        $this->actingAs($hr)
            ->post("/psdm/arsip-sertifikat/{$rwtOne->id_riwayat}/verifikasi", [
                'status_kelulusan' => 'Lulus',
            ])
            ->assertRedirect(route('psdm.arsip-sertifikat'));

        $this->assertSame('Lulus', $rwtOne->fresh()->status_kelulusan);

        // Sertifikat Lulus tampil pada profil Buku Induk pegawai
        $this->actingAs($empOne)->get('/pegawai/2026001/profil')
            ->assertOk()
            ->assertSee('SERT-PSDM-001-REV', escape: false)
            ->assertSee('Certified Audit SDM', escape: false);
    }
}
