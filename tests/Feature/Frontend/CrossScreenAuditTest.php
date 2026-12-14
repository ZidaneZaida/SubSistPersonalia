<?php

namespace Tests\Feature\Frontend;

use App\Modules\Governance\Support\Navigation;
use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\Onboarding\Models\LowonganOprec;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Support\Role;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Audit QA lintas sprint: aksesibilitas dasar, keamanan render, dan
 * kepatuhan cakupan 25 layar DESIGN.md sesudah autentikasi nyata.
 */
class CrossScreenAuditTest extends TestCase
{
    use ActsAsRole;

    /**
     * Siapkan lowongan aktif contoh agar layar publik `/oprec/LWK-901/lamar` teruji nyata.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Divisi::query()->firstOrCreate(
            ['id_divisi' => 'DIV-01'],
            ['nama_divisi' => 'Sumber Daya Manusia & Umum', 'kepala_divisi' => 'Raka Pratama'],
        );

        LowonganOprec::query()->firstOrCreate(
            ['id_lowongan' => 'LWK-901'],
            [
                'id_divisi' => 'DIV-01',
                'posisi' => 'Staf Administrasi',
                'info_oprec' => 'Lowongan contoh audit lintas layar.',
                'kualifikasi_pendidikan' => 'D3',
                'tgl_buka_oprec' => now()->subDay()->toDateString(),
                'tgl_tutup_oprec' => now()->addDays(14)->toDateString(),
                'status_lowongan' => 'Buka',
            ],
        );

        SkalaGolongan::query()->firstOrCreate(
            ['kode_golongan' => '1A'],
            ['pendidikan_acuan' => 'SMA/SMK', 'gaji_pokok_golongan' => 3000000],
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
            ['nip' => '9000001'],
            [
                'kode_golongan' => '1A',
                'id_jabatan' => 'JAB-01',
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Raka Pratama — Audit',
                'pendidikan' => 'SMA/SMK',
                'tgl_masuk_kerja' => now()->subYears(2)->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
        );
    }

    /**
     * Pasangan peran ↔ layar yang sah, dipakai berulang pada audit.
     *
     * @return list<array{0: Role, 1: string}>
     */
    private function screens(): array
    {
        return [
            [Role::HrStaff, '/beranda'],
            [Role::HrStaff, '/akun/keamanan'],
            [Role::HrStaff, '/onboarding/lowongan'],
            [Role::HrStaff, '/onboarding/seleksi'],
            [Role::HrStaff, '/onboarding/sk-penerimaan'],
            [Role::HrStaff, '/onboarding/verifikasi'],
            [Role::HrStaff, '/pegawai/buku-induk'],
            [Role::HrStaff, '/pegawai/9000001/profil'],
            [Role::HrStaff, '/psdm/pelatihan'],
            [Role::HrStaff, '/psdm/surat-tugas'],
            [Role::HrStaff, '/psdm/arsip-sertifikat'],
            [Role::HrStaff, '/kompensasi/referensi'],
            [Role::HrStaff, '/kompensasi/gaji-pokok'],
            [Role::HrStaff, '/kompensasi/draf-rekap'],
            [Role::Executive, '/onboarding/laporan-seleksi'],
            [Role::Executive, '/psdm/acc-pelatihan'],
            [Role::Executive, '/kompensasi/acc-rekap'],
            [Role::SysAdmin, '/governance/audit-log'],
            [Role::PayrollStaff, '/kompensasi/distribusi'],
            [Role::SysAdmin, '/governance/pengguna'],
        ];
    }

    /**
     * Setiap layar internal merender HTML lengkap dengan skip link & bahasa Indonesia.
     */
    public function test_every_internal_screen_renders_with_skip_link(): void
    {
        foreach ($this->screens() as [$role, $path]) {
            $response = $this->getAs($role, $path);

            $response->assertOk();
            $response->assertSee('Lewati ke konten utama', escape: false);
            $response->assertSee('id="main-content"', escape: false);
            $response->assertSee('<html lang="id">', escape: false);
        }
    }

    /**
     * Layar publik (landing, login, Oprec) juga memenuhi syarat dasar.
     */
    public function test_public_screens_render_with_skip_link(): void
    {
        foreach (['/', '/login', '/oprec', '/oprec/LWK-901/lamar'] as $path) {
            $this->get($path)->assertOk()->assertSee('Lewati ke konten utama', escape: false);
        }
    }

    /**
     * Setiap form POST menyertakan token CSRF.
     */
    public function test_all_post_forms_include_csrf_token(): void
    {
        $this->get('/login')->assertSee('name="_token"', escape: false);
        $this->get('/oprec/LWK-901/lamar')->assertSee('name="_token"', escape: false);

        $forms = [
            [Role::HrStaff, '/psdm/pelatihan'],
            [Role::HrStaff, '/kompensasi/gaji-pokok'],
            [Role::SysAdmin, '/governance/pengguna'],
        ];

        foreach ($forms as [$role, $path]) {
            $this->getAs($role, $path)->assertSee('name="_token"', escape: false);
        }
    }

    /**
     * Unggahan berkas selalu menyatakan batas ukuran.
     */
    public function test_file_uploads_state_size_limit(): void
    {
        $this->get('/oprec/LWK-901/lamar')->assertSee('Maks. 5 MB', escape: false);
        $this->getAs(Role::HrStaff, '/psdm/arsip-sertifikat')->assertSee('Maks. 5 MB', escape: false);
    }

    /**
     * Verifikasi negatif: fitur di luar ruang lingkup PRD tidak muncul.
     */
    public function test_out_of_scope_features_are_absent(): void
    {
        $forbidden = ['Absensi', 'Lembur', 'PPh 21', 'BPJS', 'Transfer Bank', 'Reminder Sertifikasi'];

        foreach ($this->screens() as [$role, $path]) {
            $content = (string) $this->getAs($role, $path)->getContent();

            foreach ($forbidden as $feature) {
                $this->assertStringNotContainsString($feature, $content, "Fitur '{$feature}' muncul pada {$path}.");
            }
        }
    }

    /**
     * Label tombol memakai kata kerja + objek; tidak ada "Submit"/"OK".
     */
    public function test_button_labels_avoid_generic_verbs(): void
    {
        foreach ($this->screens() as [$role, $path]) {
            $content = (string) $this->getAs($role, $path)->getContent();

            $this->assertStringNotContainsString('>Submit<', $content, "Label generik pada {$path}.");
            $this->assertStringNotContainsString('>OK<', $content, "Label generik pada {$path}.");
        }
    }

    /**
     * Seluruh tautan menu sidebar untuk setiap peran wajib merespons 200 OK (tanpa 403).
     */
    public function test_every_sidebar_link_for_every_role_returns_200(): void
    {
        foreach (Role::cases() as $role) {
            foreach (Navigation::for($role) as $section) {
                foreach ($section['items'] as $item) {
                    $url = route($item['route']);
                    $this->getAs($role, $url)->assertOk();
                }
            }
        }
    }
}
