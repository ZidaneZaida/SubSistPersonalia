<?php

namespace Tests\Feature\Frontend;

use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\Onboarding\Models\LowonganOprec;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use App\Support\QrVerification;
use App\Support\Role;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi E2E Sprint 2 Modul Onboarding: lowongan, lamaran privat & saring kualifikasi,
 * penilaian & ACC/Tolak Pimpinan, Guard U-04/U-06, SK PDF ber-QR & verifikasi publik,
 * unggah berkas lengkap (tanpa data keluarga), anti-IDOR, terbit NIP & transisi akun, serta retensi.
 */
class OnboardingFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Siapkan referensi Divisi, Skala Golongan, SK Jabatan, dan 1 lowongan terbuka default.
     */
    private function seedOnboardingFixtures(): LowonganOprec
    {
        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-01'],
            ['nama_divisi' => 'Sumber Daya Manusia & Umum', 'kepala_divisi' => 'Raka Pratama'],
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

        return LowonganOprec::query()->firstOrCreate(
            ['id_lowongan' => 'LWK-2026-001'],
            [
                'id_divisi' => 'DIV-01',
                'posisi' => 'Staf Administrasi',
                'info_oprec' => 'Mengelola arsip kepegawaian dan seleksi pelamar.',
                'kualifikasi_pendidikan' => 'D3',
                'tgl_buka_oprec' => now()->subDays(2)->toDateString(),
                'tgl_tutup_oprec' => now()->addDays(14)->toDateString(),
                'status_lowongan' => 'Buka',
            ],
        );
    }

    /**
     * Seluruh 8 layar Onboarding dirender tanpa galat serta bebas istilah lama (Rangkap / Keluarga).
     */
    public function test_all_eight_onboarding_screens_render_without_legacy_terms(): void
    {
        $vacancy = $this->seedOnboardingFixtures();

        $pelamar = PelamarOnboarding::query()->create([
            'id_pelamar' => 'PLM-2026-0001',
            'id_lowongan' => $vacancy->id_lowongan,
            'nama_pelamar' => 'Sari Wulandari',
            'pendidikan_pelamar' => 'S1',
            'berkas_lamaran' => 'onboarding/lamaran/sample.pdf',
            'tgl_lamar' => now()->toDateString(),
            'nilai_tes_wawancara' => 88.5,
            'status_seleksi' => 'Lulus',
            'status_acc_seleksi' => 'ACC',
            'tgl_acc_seleksi' => now()->toDateString(),
            'no_sk_penerimaan' => 'SK/ONB/2026/0001',
            'tgl_sk_penerimaan' => now()->toDateString(),
            'sk_qr_hash' => QrVerification::hash('SK_PENERIMAAN', 'SK/ONB/2026/0001', 'PLM-2026-0001'),
        ]);

        $cases = [
            [Role::HrStaff, '/oprec'],
            [Role::HrStaff, "/oprec/{$vacancy->id_lowongan}/lamar"],
            [Role::HrStaff, '/onboarding/lowongan'],
            [Role::HrStaff, '/onboarding/seleksi'],
            [Role::Executive, '/onboarding/laporan-seleksi'],
            [Role::HrStaff, '/onboarding/sk-penerimaan'],
            [Role::HrStaff, '/onboarding/verifikasi'],
        ];

        foreach ($cases as [$role, $path]) {
            $response = $this->getAs($role, $path);
            $response->assertOk();
            $content = (string) $response->getContent();
            $this->assertStringNotContainsString('1/2 Rangkap', $content);
            $this->assertStringNotContainsString('Rangkap 1', $content);
            $this->assertStringNotContainsString('Rangkap 2', $content);
            $this->assertStringNotContainsString('Nama Anggota Keluarga', $content);
        }

        $signedUrl = URL::temporarySignedRoute(
            'calon-pegawai.berkas',
            now()->addHour(),
            ['token' => $pelamar->id_pelamar],
        );

        $signedResponse = $this->get($signedUrl);
        $signedResponse->assertOk();
        $signedContent = (string) $signedResponse->getContent();
        $this->assertStringNotContainsString('Nama Anggota Keluarga', $signedContent);
        $this->assertStringNotContainsString('Rangkap 1', $signedContent);
    }

    /**
     * Portal calon pegawai menolak tautan tanpa tanda tangan (403).
     */
    public function test_candidate_portal_requires_signed_url(): void
    {
        $this->getAs(Role::HrStaff, '/calon-pegawai/berkas/PLM-2026-0001')->assertForbidden();
    }

    /**
     * HRD dapat membuat lowongan baru dan menutupnya; lowongan tutup tersembunyi dari portal & 404 saat dilamar.
     */
    public function test_hrd_can_create_and_toggle_vacancy_status(): void
    {
        $this->seedOnboardingFixtures();
        $hr = $this->userWithRole(Role::HrStaff);

        $this->actingAs($hr)
            ->post('/onboarding/lowongan', [
                'id_divisi' => 'DIV-01',
                'posisi' => 'Analis SDM',
                'kualifikasi_pendidikan' => 'S1',
                'tgl_buka_oprec' => now()->toDateString(),
                'tgl_tutup_oprec' => now()->addDays(20)->toDateString(),
                'info_oprec' => 'Melaksanakan analisis kompetensi dan seleksi.',
            ])
            ->assertRedirect(route('onboarding.lowongan'))
            ->assertSessionHas('status');

        $created = LowonganOprec::query()->where('posisi', 'Analis SDM')->firstOrFail();
        $this->assertSame('Buka', $created->status_lowongan);

        $this->get('/oprec')->assertOk()->assertSee($created->id_lowongan, escape: false);

        // Tutup lowongan
        $this->actingAs($hr)
            ->patch("/onboarding/lowongan/{$created->id_lowongan}/status")
            ->assertRedirect(route('onboarding.lowongan'));

        $this->assertSame('Tutup', $created->fresh()->status_lowongan);
        $this->get('/oprec')->assertOk()->assertDontSee($created->id_lowongan, escape: false);
        $this->get("/oprec/{$created->id_lowongan}/lamar")->assertNotFound();
    }

    /**
     * Portal Oprec publik tidak membocorkan data pelamar, dan lowongan asing mengembalikan 404.
     */
    public function test_public_portal_hides_applicant_data_and_rejects_unknown_vacancy(): void
    {
        $vacancy = $this->seedOnboardingFixtures();

        PelamarOnboarding::query()->create([
            'id_pelamar' => 'PLM-2026-0077',
            'id_lowongan' => $vacancy->id_lowongan,
            'nama_pelamar' => 'Pelamar Rahasia',
            'pendidikan_pelamar' => 'S1',
            'berkas_lamaran' => 'onboarding/lamaran/secret.pdf',
            'tgl_lamar' => now()->toDateString(),
        ]);

        $response = $this->get('/oprec');
        $response->assertOk();
        $response->assertSee('Staf Administrasi', escape: false);
        $response->assertDontSee('Pelamar Rahasia', escape: false);
        $response->assertDontSee('PLM-2026-0077', escape: false);

        $this->get('/oprec/LWK-TIDAK-ADA/lamar')->assertNotFound();
        $this->post('/oprec/LWK-TIDAK-ADA/lamar', [])->assertNotFound();
    }

    /**
     * Unggahan lamaran menolak non-PDF/lebih 5 MB, menyimpan file sah ke disk `private`,
     * dan otomatis meloloskan atau menggagalkan pelamar sesuai kualifikasi pendidikan.
     */
    public function test_application_upload_enforces_pdf_limits_private_disk_and_auto_qualification_filter(): void
    {
        Storage::fake('private');
        $this->seedOnboardingFixtures();

        $s1Vacancy = LowonganOprec::query()->create([
            'id_lowongan' => 'LWK-2026-009',
            'id_divisi' => 'DIV-01',
            'posisi' => 'Analis Kebijakan',
            'info_oprec' => 'Khusus S1 ke atas.',
            'kualifikasi_pendidikan' => 'S1',
            'tgl_buka_oprec' => now()->subDay()->toDateString(),
            'tgl_tutup_oprec' => now()->addDays(10)->toDateString(),
            'status_lowongan' => 'Buka',
        ]);

        // Tolak file non-PDF
        $this->from("/oprec/{$s1Vacancy->id_lowongan}/lamar")
            ->post("/oprec/{$s1Vacancy->id_lowongan}/lamar", [
                'nama_lengkap' => 'Sari Wulandari',
                'pendidikan' => 'S1',
                'cv' => UploadedFile::fake()->create('cv.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
                'berkas' => UploadedFile::fake()->create('berkas.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            ])
            ->assertSessionHasErrors(['cv', 'berkas']);

        // Tolak > 5 MB
        $this->from("/oprec/{$s1Vacancy->id_lowongan}/lamar")
            ->post("/oprec/{$s1Vacancy->id_lowongan}/lamar", [
                'nama_lengkap' => 'Sari Wulandari',
                'pendidikan' => 'S1',
                'cv' => UploadedFile::fake()->create('cv.pdf', 6000, 'application/pdf'),
                'berkas' => UploadedFile::fake()->create('berkas.pdf', 6000, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['cv', 'berkas']);

        // Pelamar di bawah kualifikasi (SMA untuk syarat S1) otomatis Gagal + set retensi 90 hari
        $this->post("/oprec/{$s1Vacancy->id_lowongan}/lamar", [
            'nama_lengkap' => 'Pelamar Kurang Syarat',
            'pendidikan' => 'SMA',
            'cv' => UploadedFile::fake()->create('cv-gagal.pdf', 200, 'application/pdf'),
            'berkas' => UploadedFile::fake()->create('lamaran-gagal.pdf', 300, 'application/pdf'),
        ])
            ->assertRedirect(route('oprec.form', ['lowongan' => $s1Vacancy->id_lowongan]))
            ->assertSessionHas('error');

        $failedApplicant = PelamarOnboarding::query()->where('nama_pelamar', 'Pelamar Kurang Syarat')->firstOrFail();
        $this->assertSame('Gagal', $failedApplicant->status_seleksi);
        $this->assertNotNull($failedApplicant->retensi_kedaluwarsa_pada);
        Storage::disk('private')->assertExists($failedApplicant->file_cv);
        Storage::disk('private')->assertExists($failedApplicant->berkas_lamaran);

        // Pelamar memenuhi syarat masuk status Proses
        $this->post("/oprec/{$s1Vacancy->id_lowongan}/lamar", [
            'nama_lengkap' => 'Pelamar Memenuhi',
            'pendidikan' => 'S1',
            'cv' => UploadedFile::fake()->create('cv-lolos.pdf', 200, 'application/pdf'),
            'berkas' => UploadedFile::fake()->create('lamaran-lolos.pdf', 300, 'application/pdf'),
        ])
            ->assertRedirect(route('oprec.form', ['lowongan' => $s1Vacancy->id_lowongan]))
            ->assertSessionHas('status');

        $okApplicant = PelamarOnboarding::query()->where('nama_pelamar', 'Pelamar Memenuhi')->firstOrFail();
        $this->assertSame('Proses', $okApplicant->status_seleksi);
        $this->assertNull($okApplicant->retensi_kedaluwarsa_pada);
        Storage::disk('private')->assertExists($okApplicant->file_cv);
        Storage::disk('private')->assertExists($okApplicant->berkas_lamaran);
    }

    /**
     * Alur E2E penuh Event 1:
     * Lamaran -> Penilaian HRD -> Tolak Pimpinan -> Nilai ulang -> ACC (Guard U-04) ->
     * Guard U-06 -> SK PDF ber-QR & Verifikasi Publik -> Signed URL Berkas Lengkap ->
     * Anti-IDOR 403 -> Terbit NIP & Buku Induk -> Transisi Akun ke Employee & Login NIP.
     */
    public function test_full_event1_onboarding_lifecycle_and_security_guards(): void
    {
        Storage::fake('private');
        $vacancy = $this->seedOnboardingFixtures();

        $applicantUser = $this->userWithRole(Role::Applicant);
        $applicantUser->forceFill(['password' => Hash::make('Personalia#2026')])->save();

        $otherApplicantUser = $this->userWithRole(Role::Applicant);
        $payrollUser = $this->userWithRole(Role::PayrollStaff);
        $hrUser = $this->userWithRole(Role::HrStaff);
        $execUser = $this->userWithRole(Role::Executive);

        // 1. Pelamar terautentikasi melamar posisi
        $this->actingAs($applicantUser)
            ->post("/oprec/{$vacancy->id_lowongan}/lamar", [
                'nama_lengkap' => 'Sari Wulandari',
                'pendidikan' => 'S1',
                'cv' => UploadedFile::fake()->create('cv-sari.pdf', 250, 'application/pdf'),
                'berkas' => UploadedFile::fake()->create('lamaran-sari.pdf', 350, 'application/pdf'),
            ])
            ->assertRedirect(route('oprec.form', ['lowongan' => $vacancy->id_lowongan]));

        $pelamar = PelamarOnboarding::query()->where('nama_pelamar', 'Sari Wulandari')->firstOrFail();
        $this->assertSame($applicantUser->id, $pelamar->user_id);

        // Guard U-06: Terbitkan SK sebelum ACC ditolak 422
        $this->actingAs($hrUser)
            ->post("/onboarding/sk-penerimaan/{$pelamar->id_pelamar}/terbitkan")
            ->assertUnprocessable();

        // Guard wajib bertahap: dilarang Lulus sebelum lolos administrasi & punya jadwal wawancara (422)
        $this->actingAs($hrUser)
            ->patch("/onboarding/seleksi/{$pelamar->id_pelamar}", [
                'nilai_tes_wawancara' => 86,
                'status_seleksi' => 'Lulus',
            ])
            ->assertUnprocessable();

        // 2a. Tahap 1 — HRD verifikasi administrasi Lulus & tetapkan jadwal wawancara
        $this->actingAs($hrUser)
            ->patch("/onboarding/seleksi/{$pelamar->id_pelamar}/administrasi", [
                'status_administrasi' => 'Lulus',
                'tgl_wawancara' => now()->addDays(2)->setTime(10, 0)->format('Y-m-d\TH:i'),
                'lokasi_wawancara' => 'Ruang Rapat HRD Lt. 2',
            ])
            ->assertRedirect(route('onboarding.seleksi'));

        $pelamar->refresh();
        $this->assertSame('Lulus', $pelamar->status_administrasi);
        $this->assertSame('Dijadwalkan', $pelamar->status_wawancara);
        $this->assertNotNull($pelamar->tgl_wawancara);

        // 2b. Tahap 2 — Setelah wawancara, HRD menilai & menyatakan Lulus
        $this->actingAs($hrUser)
            ->patch("/onboarding/seleksi/{$pelamar->id_pelamar}", [
                'nilai_tes_wawancara' => 86,
                'status_seleksi' => 'Lulus',
                'catatan_wawancara' => 'Menguasai administrasi kepegawaian.',
            ])
            ->assertRedirect(route('onboarding.seleksi'));

        $this->assertSame('Lulus', $pelamar->fresh()->status_wawancara);

        // Sebelum ACC Pimpinan, Dok. 3 menampilkan placeholder menunggu ACC
        $this->actingAs($execUser)->get('/onboarding/laporan-seleksi')
            ->assertOk()
            ->assertSee('DISUSUN SECARA ELEKTRONIK', escape: false)
            ->assertSee('Menunggu ACC Pimpinan', escape: false)
            ->assertDontSee('DI-ACC SECARA ELEKTRONIK', escape: false);

        // HRD mencoba memanggil rute ACC Pimpinan -> 403
        $this->actingAs($hrUser)
            ->post("/onboarding/laporan-seleksi/{$pelamar->id_pelamar}/acc")
            ->assertForbidden();

        // 3. Pimpinan menolak dengan catatan -> status kembali Proses
        $this->actingAs($execUser)
            ->post("/onboarding/laporan-seleksi/{$pelamar->id_pelamar}/tolak", [
                'catatan_acc_seleksi' => 'Mohon lengkapi hasil wawancara teknis.',
            ])
            ->assertRedirect(route('onboarding.laporan-seleksi'));

        $pelamar->refresh();
        $this->assertSame('Tolak', $pelamar->status_acc_seleksi);
        $this->assertSame('Proses', $pelamar->status_seleksi);
        $this->assertSame('Mohon lengkapi hasil wawancara teknis.', $pelamar->catatan_acc_seleksi);

        // 4. HRD memperbarui nilai lalu Pimpinan mengesahkan (ACC)
        $this->actingAs($hrUser)
            ->patch("/onboarding/seleksi/{$pelamar->id_pelamar}", [
                'nilai_tes_wawancara' => 92,
                'status_seleksi' => 'Lulus',
            ])
            ->assertRedirect(route('onboarding.seleksi'));

        $this->actingAs($execUser)
            ->post("/onboarding/laporan-seleksi/{$pelamar->id_pelamar}/acc")
            ->assertRedirect(route('onboarding.laporan-seleksi'));

        // Layar Dok. 3 & PDF Laporan Hasil Seleksi
        $laporanResp = $this->actingAs($hrUser)->get('/onboarding/laporan-seleksi');
        $laporanResp->assertOk();
        $laporanResp->assertSee('Laporan Hasil Seleksi Penerimaan Pegawai', escape: false);
        $laporanResp->assertSee('Jl. Khatib Sulaiman', escape: false);
        $laporanResp->assertSee('DI-ACC SECARA ELEKTRONIK', escape: false);
        $laporanResp->assertDontSee('Menunggu ACC Pimpinan', escape: false);
        $laporanPdf = $this->actingAs($execUser)->get("/onboarding/laporan-seleksi/{$vacancy->id_lowongan}/pdf");
        $laporanPdf->assertOk();
        $laporanPdf->assertHeader('content-type', 'application/pdf');
        $this->actingAs($this->userWithRole(Role::Employee))->get("/onboarding/laporan-seleksi/{$vacancy->id_lowongan}/pdf")->assertForbidden();

        $pelamar->refresh();
        $this->assertSame('ACC', $pelamar->status_acc_seleksi);

        // Guard U-04: HRD tidak dapat mengubah nilai setelah Di-ACC
        $this->actingAs($hrUser)
            ->patch("/onboarding/seleksi/{$pelamar->id_pelamar}", [
                'nilai_tes_wawancara' => 50,
                'status_seleksi' => 'Gagal',
            ])
            ->assertForbidden();

        // 5. Terbitkan SK Penerimaan secara atomik & idempoten + unduh PDF + verifikasi QR publik
        $this->actingAs($hrUser)
            ->post("/onboarding/sk-penerimaan/{$pelamar->id_pelamar}/terbitkan")
            ->assertRedirect(route('onboarding.sk-penerimaan'));

        $pelamar->refresh();
        $firstSk = $pelamar->no_sk_penerimaan;
        $this->assertNotNull($firstSk);
        $this->assertNotNull($pelamar->sk_qr_hash);

        // Pemanggilan ulang idempoten mempertahankan nomor SK yang sama
        $this->actingAs($hrUser)
            ->post("/onboarding/sk-penerimaan/{$pelamar->id_pelamar}/terbitkan")
            ->assertRedirect(route('onboarding.sk-penerimaan'));
        $this->assertSame($firstSk, $pelamar->fresh()->no_sk_penerimaan);

        // Layar Dok. 4 menampilkan stempel DISAHKAN SECARA ELEKTRONIK sesudah SK terbit
        $this->actingAs($hrUser)->get('/onboarding/sk-penerimaan')
            ->assertOk()
            ->assertSee('DISAHKAN SECARA ELEKTRONIK', escape: false);

        // Unduh PDF A4
        $pdfResponse = $this->actingAs($hrUser)
            ->get("/onboarding/sk-penerimaan/{$pelamar->id_pelamar}/pdf");
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');

        // Verifikasi QR publik sah tanpa membocorkan PII sensitif
        $qrResponse = $this->get("/verifikasi-dokumen/{$pelamar->sk_qr_hash}");
        $qrResponse->assertOk();
        $qrResponse->assertSee('Dokumen Terdaftar dan Sah', escape: false);
        $qrResponse->assertSee($firstSk, escape: false);
        $qrResponse->assertDontSee('92', escape: false);

        // Hash QR palsu menunjukkan dokumen tidak dikenali
        $this->get('/verifikasi-dokumen/'.str_repeat('a', 64))
            ->assertOk()
            ->assertSee('Dokumen Tidak Dikenali', escape: false);

        // 6. Calon pegawai mengunggah berkas lengkap via signed URL (tanpa nama_keluarga)
        $postSignedUrl = URL::temporarySignedRoute(
            'calon-pegawai.berkas.store',
            now()->addHour(),
            ['token' => $pelamar->id_pelamar],
        );

        $this->post($postSignedUrl, [
            'no_ijazah' => 'IJZ-2026-8899',
            'riwayat_kerja_awal' => '2 tahun sebagai staf administrasi kontrak.',
            'berkas' => UploadedFile::fake()->create('berkas-lengkap.pdf', 400, 'application/pdf'),
        ])->assertSessionHas('status');

        $pelamar->refresh();
        $this->assertSame('IJZ-2026-8899', $pelamar->no_ijazah);
        Storage::disk('private')->assertExists($pelamar->file_berkas_lengkap);

        // Anti-IDOR pada rute unduh berkas privat
        $this->actingAs($otherApplicantUser)->get("/onboarding/berkas/{$pelamar->id_pelamar}/lengkap")->assertForbidden();
        $this->actingAs($payrollUser)
            ->get("/onboarding/berkas/{$pelamar->id_pelamar}/lengkap")
            ->assertForbidden();
        $this->actingAs($applicantUser)->get("/onboarding/berkas/{$pelamar->id_pelamar}/lengkap")->assertOk();
        $this->actingAs($hrUser)
            ->get("/onboarding/berkas/{$pelamar->id_pelamar}/lengkap")
            ->assertOk();

        // Layar verifikasi menyamarkan nomor ijazah (PII)
        $this->getAs(Role::HrStaff, '/onboarding/verifikasi')
            ->assertSee('•••••8899', escape: false);

        // 7. HRD menerbitkan NIP -> Buku Induk tanpa kolom `masa_kerja`, cegah duplikasi, & transisi akun
        $this->assertFalse(Schema::hasColumn('buku_induk_pegawai', 'masa_kerja'));

        $this->actingAs($hrUser)
            ->post("/onboarding/verifikasi/{$pelamar->id_pelamar}/terbitkan-nip", [
                'nip' => '2026105',
                'kode_golongan' => '3A',
                'id_jabatan' => 'JAB-01',
                'tgl_masuk_kerja' => now()->toDateString(),
            ])
            ->assertRedirect(route('onboarding.verifikasi'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('buku_induk_pegawai', [
            'nip' => '2026105',
            'id_pelamar' => $pelamar->id_pelamar,
            'status_pegawai' => 'Aktif',
        ]);

        // Terbit NIP ganda untuk pelamar yang sama diblokir
        $this->actingAs($hrUser)
            ->post("/onboarding/verifikasi/{$pelamar->id_pelamar}/terbitkan-nip", [
                'nip' => '2026106',
                'kode_golongan' => '3A',
                'tgl_masuk_kerja' => now()->toDateString(),
            ])
            ->assertUnprocessable();

        $applicantUser->refresh();
        $this->assertSame(Role::Employee, $applicantUser->roleEnum());
        $this->assertSame('2026105', $applicantUser->nip);

        // Pastikan sesi HRD ditutup sebelum menguji login menggunakan NIP pegawai baru
        $this->post('/logout');

        // Pengguna yang baru diangkat bisa masuk memakai NIP barunya
        $this->post('/login', [
            'identity' => '2026105',
            'password' => 'Personalia#2026',
        ])->assertRedirect(route('beranda'));

        // 9. Pelamar baru yang dinyatakan Gagal Administrasi langsung gagal beserta jadwal retensi 90 hari
        $this->post('/logout');
        $this->actingAs($applicantUser)
            ->post("/oprec/{$vacancy->id_lowongan}/lamar", [
                'nama_lengkap' => 'Budi Gagal Admin',
                'pendidikan' => 'S1',
                'cv' => UploadedFile::fake()->create('cv-budi.pdf', 150, 'application/pdf'),
                'berkas' => UploadedFile::fake()->create('lamaran-budi.pdf', 150, 'application/pdf'),
            ])
            ->assertRedirect(route('oprec.form', ['lowongan' => $vacancy->id_lowongan]));

        $pelamarGagalAdmin = PelamarOnboarding::query()->where('nama_pelamar', 'Budi Gagal Admin')->firstOrFail();

        $this->actingAs($hrUser)
            ->patch("/onboarding/seleksi/{$pelamarGagalAdmin->id_pelamar}/administrasi", [
                'status_administrasi' => 'Gagal',
                'catatan_administrasi' => 'Lampiran ijazah tidak terbaca.',
            ])
            ->assertRedirect(route('onboarding.seleksi'));

        $pelamarGagalAdmin->refresh();
        $this->assertSame('Gagal', $pelamarGagalAdmin->status_administrasi);
        $this->assertSame('Gagal', $pelamarGagalAdmin->status_seleksi);
        $this->assertNotNull($pelamarGagalAdmin->retensi_kedaluwarsa_pada);
    }

    /**
     * Command retensi menghapus berkas fisik pelamar Gagal yang kedaluwarsa dan menyisakan yang belum kedaluwarsa.
     */
    public function test_purge_expired_applicants_command_removes_only_expired_files(): void
    {
        Storage::fake('private');
        $vacancy = $this->seedOnboardingFixtures();

        $expiredCv = UploadedFile::fake()->create('old-cv.pdf', 100, 'application/pdf')->store('onboarding/lamaran', 'private');
        $expiredBerkas = UploadedFile::fake()->create('old-lamaran.pdf', 100, 'application/pdf')->store('onboarding/lamaran', 'private');

        $freshCv = UploadedFile::fake()->create('new-cv.pdf', 100, 'application/pdf')->store('onboarding/lamaran', 'private');
        $freshBerkas = UploadedFile::fake()->create('new-lamaran.pdf', 100, 'application/pdf')->store('onboarding/lamaran', 'private');

        PelamarOnboarding::query()->create([
            'id_pelamar' => 'PLM-2026-0801',
            'id_lowongan' => $vacancy->id_lowongan,
            'nama_pelamar' => 'Pelamar Kedaluwarsa',
            'pendidikan_pelamar' => 'SMA',
            'file_cv' => $expiredCv,
            'berkas_lamaran' => $expiredBerkas,
            'tgl_lamar' => now()->subDays(95)->toDateString(),
            'status_seleksi' => 'Gagal',
            'retensi_kedaluwarsa_pada' => now()->subDay(),
        ]);

        PelamarOnboarding::query()->create([
            'id_pelamar' => 'PLM-2026-0802',
            'id_lowongan' => $vacancy->id_lowongan,
            'nama_pelamar' => 'Pelamar Masih Dalam Retensi',
            'pendidikan_pelamar' => 'SMA',
            'file_cv' => $freshCv,
            'berkas_lamaran' => $freshBerkas,
            'tgl_lamar' => now()->subDays(10)->toDateString(),
            'status_seleksi' => 'Gagal',
            'retensi_kedaluwarsa_pada' => now()->addDays(80),
        ]);

        $this->artisan('personalia:purge-expired-applicants')->assertSuccessful();

        Storage::disk('private')->assertMissing($expiredCv);
        Storage::disk('private')->assertMissing($expiredBerkas);
        Storage::disk('private')->assertExists($freshCv);
        Storage::disk('private')->assertExists($freshBerkas);

        $this->assertDatabaseHas('pelamar_onboarding', [
            'id_pelamar' => 'PLM-2026-0801',
            'berkas_lamaran' => '[DIHAPUS-RETENSI]',
        ]);

        $this->assertDatabaseHas('audit_perubahan', [
            'tabel_terdampak' => 'pelamar_onboarding',
            'id_baris' => 'PLM-2026-0801',
            'aksi' => 'RETENSI_DIHAPUS',
        ]);
    }
}
