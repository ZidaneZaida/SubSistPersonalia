<?php

namespace Tests\Feature\Frontend;

use App\Support\Role;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\URL;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint FE-2: seluruh 8 layar Onboarding, portal publik,
 * guard U-06, dan perlindungan data PII.
 */
class OnboardingFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Delapan layar Onboarding dirender tanpa galat.
     */
    public function test_all_eight_onboarding_screens_render(): void
    {
        $cases = [
            [Role::HrStaff, '/oprec'],
            [Role::HrStaff, '/oprec/LWK-901/lamar'],
            [Role::HrStaff, '/onboarding/lowongan'],
            [Role::HrStaff, '/onboarding/seleksi'],
            [Role::Executive, '/onboarding/laporan-seleksi'],
            [Role::HrStaff, '/onboarding/sk-penerimaan'],
            [Role::HrStaff, '/onboarding/verifikasi'],
        ];

        foreach ($cases as [$role, $path]) {
            $this->getAs($role, $path)->assertOk();
        }

        $signedUrl = URL::temporarySignedRoute(
            'calon-pegawai.berkas',
            now()->addHour(),
            ['token' => 'DEMO-TOKEN'],
        );

        $this->get($signedUrl)->assertOk();
    }

    /**
     * Portal calon pegawai menolak tautan tanpa tanda tangan (403).
     */
    public function test_candidate_portal_requires_signed_url(): void
    {
        $this->getAs(Role::HrStaff, '/calon-pegawai/berkas/DEMO-TOKEN')->assertForbidden();
    }

    /**
     * Portal Oprec menampilkan lowongan aktif namun tidak membocorkan data pelamar.
     */
    public function test_public_portal_shows_vacancies_without_applicant_data(): void
    {
        $response = $this->getAs(Role::HrStaff, '/oprec');

        $response->assertOk();
        $response->assertSee('Staf Administrasi', escape: false);
        $response->assertSee('LWK-902', escape: false);
        $response->assertDontSee('Sari Wulandari', escape: false);
        $response->assertDontSee('Nilai', escape: false);
    }

    /**
     * Kode lowongan tak dikenal tidak membuka formulir (anti enumeration).
     */
    public function test_unknown_vacancy_code_is_not_found(): void
    {
        $this->getAs(Role::HrStaff, '/oprec/LWK-999/lamar')->assertNotFound();
        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->post('/oprec/LWK-999/lamar', [])->assertNotFound();
    }

    /**
     * Unggahan CV & berkas non-PDF serta berkas melebihi 5 MB ditolak di sisi server.
     */
    public function test_application_upload_enforces_pdf_and_size_limits(): void
    {
        $this->get('/oprec/LWK-901/lamar')
            ->assertOk()
            ->assertSee('name="cv"', escape: false)
            ->assertSee('Curriculum Vitae / CV (PDF)', escape: false);

        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->from('/oprec/LWK-901/lamar')
            ->post('/oprec/LWK-901/lamar', [
                'nama_lengkap' => 'Sari Wulandari — Demo',
                'pendidikan' => 'S1',
                'berkas' => UploadedFile::fake()->create('lamaran.pdf', 400, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['cv' => 'Curriculum Vitae (CV) wajib diunggah sebagai syarat lamaran.']);

        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->from('/oprec/LWK-901/lamar')
            ->post('/oprec/LWK-901/lamar', [
                'nama_lengkap' => 'Sari Wulandari — Demo',
                'pendidikan' => 'S1',
                'cv' => UploadedFile::fake()->create('cv.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
                'berkas' => UploadedFile::fake()->create('lamaran.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            ])
            ->assertSessionHasErrors([
                'cv' => 'CV harus berformat PDF.',
                'berkas' => 'Berkas harus berformat PDF.',
            ]);

        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->from('/oprec/LWK-901/lamar')
            ->post('/oprec/LWK-901/lamar', [
                'nama_lengkap' => 'Sari Wulandari — Demo',
                'pendidikan' => 'S1',
                'cv' => UploadedFile::fake()->create('cv.pdf', 6000, 'application/pdf'),
                'berkas' => UploadedFile::fake()->create('lamaran.pdf', 6000, 'application/pdf'),
            ])
            ->assertSessionHasErrors([
                'cv' => 'Ukuran CV maksimal 5 MB.',
                'berkas' => 'Ukuran berkas maksimal 5 MB.',
            ]);
    }

    /**
     * Lamaran valid dengan CV & berkas PDF diterima sebagai draf dan pelamar kembali ke formulir.
     */
    public function test_valid_application_is_accepted(): void
    {
        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->post('/oprec/LWK-901/lamar', [
            'nama_lengkap' => 'Sari Wulandari — Demo',
            'pendidikan' => 'S1',
            'cv' => UploadedFile::fake()->create('cv.pdf', 300, 'application/pdf'),
            'berkas' => UploadedFile::fake()->create('lamaran.pdf', 400, 'application/pdf'),
        ])
            ->assertRedirect(route('oprec.form', ['lowongan' => 'LWK-901']))
            ->assertSessionHas('status');
    }

    /**
     * Guard U-06 memblokir penerbitan SK dan menonaktifkan tombolnya.
     */
    public function test_sk_issuance_is_blocked_while_guard_u06_unsatisfied(): void
    {
        $response = $this->getAs(Role::HrStaff, '/onboarding/sk-penerimaan');

        $response->assertOk();
        $response->assertSee('Blokir Penerbitan SK (Guard U-06)', escape: false);
        $response->assertSee('disabled', escape: false);
        $response->assertSee('Tombol dinonaktifkan sampai status pelamar Lulus dan Laporan Seleksi Di-ACC.', escape: false);
    }

    /**
     * Laporan seleksi yang sudah Di-ACC menampilkan banner terkunci, bukan kontrol ubah.
     */
    public function test_approved_selection_report_is_locked(): void
    {
        $response = $this->getAs(Role::Executive, '/onboarding/laporan-seleksi');

        $response->assertSee('Nilai seleksi terkunci (U-04)', escape: false);
        $response->assertSee('[Tercatat Digital', escape: false);
    }

    /**
     * Nomor ijazah dirender tersamar; nilai penuh hanya di atribut data, bukan teks.
     */
    public function test_sensitive_identity_value_is_masked_in_document_flow(): void
    {
        $response = $this->getAs(Role::HrStaff, '/onboarding/verifikasi');

        $response->assertSee('IJZ-•••••-8912', escape: false);
        $response->assertSee('Tampilkan (30 dtk)', escape: false);
    }

    /**
     * Alur tahapan Onboarding tampil lengkap pada layar internal.
     */
    public function test_onboarding_step_bar_renders_full_process(): void
    {
        $response = $this->getAs(Role::HrStaff, '/onboarding/lowongan');

        foreach (['Publikasi Oprec', 'Lamaran &amp; Seleksi', 'ACC Seleksi', 'SK 1/2 Rangkap', 'Verifikasi &amp; Buku Induk'] as $step) {
            $response->assertSee($step, escape: false);
        }

        $response->assertSee('aria-current="step"', escape: false);
    }

    /**
     * Menu Onboarding kini menjadi tautan aktif di sidebar HRD.
     */
    public function test_hrd_sidebar_links_onboarding_screens(): void
    {
        $response = $this->getAs(Role::HrStaff, '/beranda');

        $response->assertSee('/onboarding/lowongan', escape: false);
        $response->assertSee('aria-current="page"', escape: false);
    }
}
