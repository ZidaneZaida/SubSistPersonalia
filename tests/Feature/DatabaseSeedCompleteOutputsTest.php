<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Kompensasi\Models\RekapGaji;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Memastikan DatabaseSeeder bersifat idempoten dan langsung mengisi seluruh output
 * Modul Onboarding, Buku Induk/PSDM, Kompensasi Bulanan, 7 PDF, CSV, & QR verifikasi.
 */
class DatabaseSeedCompleteOutputsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seeding penuh berjalan idempoten dan seluruh layar output serta PDF/CSV merespons 200 OK.
     */
    public function test_complete_seeding_populates_every_module_and_all_seven_pdfs(): void
    {
        Storage::fake('private');

        // Jalankan 2x untuk memastikan idempotensi penuh
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(3, DB::table('lowongan_oprec')->count());
        $this->assertSame(6, DB::table('pelamar_onboarding')->count());
        $this->assertSame(5, DB::table('buku_induk_pegawai')->count());
        $this->assertSame(4, DB::table('program_pelatihan')->count());
        $this->assertSame(6, DB::table('riwayat_sertifikasi')->count());
        $this->assertSame(3, DB::table('rekap_gaji')->count());
        $this->assertSame(12, DB::table('detail_rekap_gaji')->count());
        $this->assertGreaterThanOrEqual(8, DB::table('audit_perubahan')->count());

        $hr = User::query()->where('email', 'hrd@pt-abc.test')->firstOrFail();
        $exec = User::query()->where('email', 'pimpinan@pt-abc.test')->firstOrFail();
        $payroll = User::query()->where('email', 'penggajian@pt-abc.test')->firstOrFail();
        $employee = User::query()->where('email', 'pegawai@pt-abc.test')->firstOrFail();
        $applicant = User::query()->where('email', 'pelamar@pt-abc.test')->firstOrFail();

        // Layar web utama untuk HRD, Pimpinan, Penggajian, Pegawai, & Calon Pegawai
        foreach ([
            '/beranda',
            '/onboarding/lowongan',
            '/onboarding/seleksi',
            '/onboarding/laporan-seleksi',
            '/onboarding/sk-penerimaan',
            '/onboarding/verifikasi',
            '/pegawai/buku-induk',
            '/pegawai/2026001/profil',
            '/psdm/pelatihan',
            '/psdm/acc-pelatihan',
            '/psdm/surat-tugas',
            '/psdm/arsip-sertifikat',
            '/kompensasi/referensi',
            '/kompensasi/gaji-pokok',
            '/kompensasi/draf-rekap',
            '/kompensasi/distribusi',
        ] as $path) {
            $this->actingAs($hr)->get($path)->assertOk();
        }

        foreach (['/onboarding/laporan-seleksi', '/psdm/acc-pelatihan', '/kompensasi/acc-rekap', '/governance/audit-log'] as $path) {
            $this->actingAs($exec)->get($path)->assertOk();
        }

        $this->actingAs($payroll)->get('/kompensasi/distribusi')->assertOk();

        foreach (['/beranda', '/pegawai/2026001/profil', '/psdm/surat-tugas', '/psdm/arsip-sertifikat'] as $path) {
            $this->actingAs($employee)->get($path)->assertOk();
        }

        $this->actingAs($applicant)->get('/beranda')->assertOk()->assertSee('SK PDF Terbit', escape: false);

        // Seluruh 7 dokumen PDF resmi
        $rekapAcc = RekapGaji::query()->where('status_acc_rekap', 'ACC')->orderByDesc('periode')->firstOrFail();

        $pdfRoutes = [
            [$hr, '/onboarding/laporan-seleksi/LWK-2026-001/pdf'],
            [$hr, '/onboarding/sk-penerimaan/PLM-2026-0001/pdf'],
            [$hr, '/pegawai/buku-induk/pdf'],
            [$hr, '/psdm/acc-pelatihan/PLT-2026-001/pdf'],
            [$employee, '/psdm/surat-tugas/RWT-2026-0001/pdf'],
            [$hr, '/kompensasi/gaji-pokok/pdf'],
            [$payroll, "/kompensasi/distribusi/{$rekapAcc->id_rekap}/pdf"],
        ];

        foreach ($pdfRoutes as [$actor, $pdfPath]) {
            $resp = $this->actingAs($actor)->get($pdfPath);
            $resp->assertOk();
            $resp->assertHeader('content-type', 'application/pdf');
        }

        // CSV Distribusi + Verifikasi QR Publik + Unduhan Berkas Privat
        $this->actingAs($payroll)->get("/kompensasi/distribusi/{$rekapAcc->id_rekap}/csv")->assertOk();
        $this->get('/verifikasi-dokumen/'.hash('sha256', 'SEED-SK-0001'))->assertOk()->assertSee('SK/ONB/2026/0001', escape: false);
        $this->get('/verifikasi-dokumen/'.hash('sha256', 'SEED-ST-0001'))->assertOk()->assertSee('ST/PSDM/2026/0001', escape: false);
        $this->actingAs($hr)->get('/onboarding/berkas/PLM-2026-0001/lengkap')->assertOk();
        $this->actingAs($hr)->get('/psdm/sertifikat/RWT-2026-0001/berkas')->assertOk();
    }
}
