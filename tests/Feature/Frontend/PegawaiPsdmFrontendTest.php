<?php

namespace Tests\Feature\Frontend;

use App\Support\Role;
use Illuminate\Http\UploadedFile;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint FE-3: Buku Induk, profil pegawai, dan alur PSDM
 * (usulan → ACC → Surat Tugas → arsip sertifikat).
 */
class PegawaiPsdmFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Enam layar Pegawai & PSDM dirender tanpa galat.
     */
    public function test_all_six_pegawai_psdm_screens_render(): void
    {
        $cases = [
            [Role::HrStaff, '/pegawai/buku-induk'],
            [Role::HrStaff, '/pegawai/9000001/profil'],
            [Role::HrStaff, '/psdm/pelatihan'],
            [Role::Executive, '/psdm/acc-pelatihan'],
            [Role::HrStaff, '/psdm/surat-tugas'],
            [Role::HrStaff, '/psdm/arsip-sertifikat'],
        ];

        foreach ($cases as [$role, $path]) {
            $this->getAs($role, $path)->assertOk();
        }
    }

    /**
     * NIP yang tidak ada pada Buku Induk tidak membuka profil (anti enumeration).
     */
    public function test_unknown_nip_returns_not_found(): void
    {
        $this->getAs(Role::HrStaff, '/pegawai/9999999/profil')->assertNotFound();
        $this->getAs(Role::HrStaff, '/pegawai/abc/profil')->assertNotFound();
    }

    /**
     * Daftar Buku Induk memuat jumlah pegawai aktif dan tautan profil per NIP.
     */
    public function test_buku_induk_lists_active_employees_with_profile_links(): void
    {
        $response = $this->getAs(Role::HrStaff, '/pegawai/buku-induk');

        $response->assertSee('6 / 200 Pegawai Aktif', escape: false);
        $response->assertSee('/pegawai/9000001/profil', escape: false);
        $response->assertSee('9000006', escape: false);
        $response->assertSee('Tingkatan Jabatan', escape: false);
    }

    /**
     * Pegawai dapat mengakses Surat Tugas serta mengunggah bukti sertifikat (simulasi FE).
     */
    public function test_employee_can_open_surat_tugas_and_submit_certificate_upload(): void
    {
        $this->getAs(Role::Employee, '/psdm/surat-tugas')->assertOk();
        $this->getAs(Role::Employee, '/psdm/arsip-sertifikat')->assertOk();

        $user = $this->userWithRole(Role::Employee);
        $this->actingAs($user)->withSession(['mfa_verified' => true])
            ->from('/psdm/arsip-sertifikat')
            ->post('/psdm/arsip-sertifikat', [
                'no_surat_tugas' => '001/ST-PSDM/DEMO/2026',
                'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 300, 'application/pdf'),
            ])
            ->assertRedirect(route('psdm.arsip-sertifikat'))
            ->assertSessionHas('status');
    }

    /**
     * Filter golongan mempersempit hasil.
     */
    public function test_buku_induk_filter_narrows_rows(): void
    {
        $response = $this->getAs(Role::HrStaff, '/pegawai/buku-induk?golongan=1B');

        $response->assertSee('Total 1 baris tersaring', escape: false);
        $response->assertDontSee('9000002', escape: false);
    }

    /**
     * Ukuran halaman di luar opsi baku dikembalikan ke 50.
     */
    public function test_page_size_is_clamped_to_allowed_options(): void
    {
        $this->getAs(Role::HrStaff, '/pegawai/buku-induk?per_page=1000')
            ->assertSee('50 / halaman', escape: false);
    }

    /**
     * Profil menampilkan PII tersamar; nilai penuh tidak muncul sebagai teks terlihat.
     */
    public function test_profile_masks_sensitive_identity_number(): void
    {
        $response = $this->getAs(Role::HrStaff, '/pegawai/9000001/profil');

        $response->assertSee('IJZ-•••••-8912', escape: false);
        $response->assertSee('Tampilkan (30 dtk)', escape: false);
    }

    /**
     * Pegawai tanpa sertifikasi menampilkan state kosong, bukan tabel kosong.
     */
    public function test_profile_without_certification_shows_empty_state(): void
    {
        $this->getAs(Role::HrStaff, '/pegawai/9000002/profil')
            ->assertSee('Belum ada sertifikasi tercatat', escape: false);
    }

    /**
     * Usulan pelatihan menolak peserta di luar Buku Induk Aktif (RB-01).
     */
    public function test_training_proposal_rejects_unknown_participant(): void
    {
        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->from('/psdm/pelatihan')
            ->post('/psdm/pelatihan', [
                'program' => 'Audit Kepatuhan Administrasi SDM',
                'peserta' => ['9999999'],
            ])
            ->assertSessionHasErrors(['peserta.0' => 'Peserta harus berasal dari Buku Induk Aktif (RB-01).']);
    }

    /**
     * Usulan valid diterima dan menampilkan notifikasi sukses.
     */
    public function test_valid_training_proposal_is_accepted(): void
    {
        $this->actingAs($this->userWithRole(Role::HrStaff))->withSession(['mfa_verified' => true])->post('/psdm/pelatihan', [
            'program' => 'Audit Kepatuhan Administrasi SDM',
            'peserta' => ['9000001', '9000002'],
            'role' => 'hr_staff',
        ])
            ->assertRedirect(route('psdm.pelatihan'))
            ->assertSessionHas('status');
    }

    /**
     * Guard U-13 memblokir Surat Tugas selama usulan belum Di-ACC.
     */
    public function test_surat_tugas_is_blocked_while_proposal_not_approved(): void
    {
        $response = $this->getAs(Role::HrStaff, '/psdm/surat-tugas');

        $response->assertSee('Blokir Surat Tugas (Guard U-13)', escape: false);
        $response->assertSee('disabled', escape: false);
    }

    /**
     * Dokumen ACC pelatihan terkunci setelah disahkan (U-12).
     */
    public function test_approved_training_plan_is_locked_document(): void
    {
        $response = $this->getAs(Role::Executive, '/psdm/acc-pelatihan');

        $response->assertSee('Penerbitan Surat Tugas terbuka (U-12)', escape: false);
        $response->assertSee('id="doc-title"', escape: false);
        $response->assertSee('Dok. 7', escape: false);
    }

    /**
     * Arsip sertifikat menyatakan batasan berkas secara eksplisit.
     */
    public function test_certificate_archive_states_upload_constraints(): void
    {
        $response = $this->getAs(Role::HrStaff, '/psdm/arsip-sertifikat');

        $response->assertSee('Maks. 5 MB', escape: false);
        $response->assertSee('SERT-DEMO-001', escape: false);
    }

    /**
     * Menu Pegawai & PSDM kini menjadi tautan aktif pada sidebar HRD.
     */
    public function test_hrd_sidebar_links_pegawai_and_psdm_screens(): void
    {
        $response = $this->getAs(Role::HrStaff, '/beranda');

        $response->assertSee('/pegawai/buku-induk', escape: false);
        $response->assertSee('/psdm/pelatihan', escape: false);
    }
}
