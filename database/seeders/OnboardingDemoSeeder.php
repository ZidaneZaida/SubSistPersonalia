<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Onboarding\Models\LowonganOprec;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Mengisi data contoh lengkap Modul Onboarding (lowongan & seluruh status pelamar)
 * pada lingkungan lokal/pengujian agar seluruh alur & dokumen PDF langsung terlihat.
 */
class OnboardingDemoSeeder extends Seeder
{
    /**
     * Isi 3 lowongan Oprec dan 5 pelamar across semua tahap seleksi hingga SK ber-QR.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $vacancies = [
            [
                'id_lowongan' => 'LWK-2026-001',
                'id_divisi' => 'DIV-01',
                'posisi' => 'Staf Administrasi Personalia',
                'info_oprec' => 'Mengelola administrasi kepegawaian, arsip SK, dan koordinasi proses rekrutmen internal PT ABC.',
                'kualifikasi_pendidikan' => 'D3',
                'tgl_buka_oprec' => now()->subDays(10)->toDateString(),
                'tgl_tutup_oprec' => now()->addDays(25)->toDateString(),
                'status_lowongan' => 'Buka',
            ],
            [
                'id_lowongan' => 'LWK-2026-002',
                'id_divisi' => 'DIV-02',
                'posisi' => 'Staf Akuntansi & Pelaporan',
                'info_oprec' => 'Membantu penyusunan jurnal transaksi operasional, rekonsiliasi kas, dan pelaporan keuangan bulanan.',
                'kualifikasi_pendidikan' => 'S1',
                'tgl_buka_oprec' => now()->subDays(7)->toDateString(),
                'tgl_tutup_oprec' => now()->addDays(30)->toDateString(),
                'status_lowongan' => 'Buka',
            ],
            [
                'id_lowongan' => 'LWK-2026-003',
                'id_divisi' => 'DIV-05',
                'posisi' => 'Analis Sistem Informasi',
                'info_oprec' => 'Mengelola infrastruktur sistem internal, integrasi basis data, dan keamanan aplikasi PT ABC.',
                'kualifikasi_pendidikan' => 'S1',
                'tgl_buka_oprec' => now()->subDays(3)->toDateString(),
                'tgl_tutup_oprec' => now()->addDays(35)->toDateString(),
                'status_lowongan' => 'Buka',
            ],
        ];

        foreach ($vacancies as $vacancy) {
            LowonganOprec::query()->updateOrCreate(
                ['id_lowongan' => $vacancy['id_lowongan']],
                $vacancy,
            );
        }

        $minimalPdf = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\nxref\n0 3\n0000000000 65535 f \ntrailer << /Size 3 /Root 1 0 R >>\nstartxref\n96\n%%EOF\n";

        $executive = User::query()->where('email', 'pimpinan@pt-abc.test')->first();
        $applicantUser = User::query()->where('email', 'pelamar@pt-abc.test')->first();

        $applicants = [
            [
                'id_pelamar' => 'PLM-2026-0001',
                'id_lowongan' => 'LWK-2026-001',
                'user_id' => null,
                'nama_pelamar' => 'Ayu Rahmawati — Demo',
                'pendidikan_pelamar' => 'S1',
                'file_cv' => 'onboarding/lamaran/PLM-2026-0001-cv.pdf',
                'berkas_lamaran' => 'onboarding/lamaran/PLM-2026-0001-lamaran.pdf',
                'tgl_lamar' => now()->subMonths(6)->subDays(20)->toDateString(),
                'status_administrasi' => 'Lulus',
                'status_wawancara' => 'Lulus',
                'tgl_wawancara' => now()->subMonths(6)->subDays(14),
                'lokasi_wawancara' => 'Ruang Rapat HRD Lt. 2',
                'nilai_tes_wawancara' => 91.50,
                'catatan_wawancara' => 'Kompetensi administrasi personalia baik dan siap ditempatkan.',
                'status_seleksi' => 'Lulus',
                'status_acc_seleksi' => 'ACC',
                'tgl_acc_seleksi' => now()->subMonths(6)->subDays(10)->toDateString(),
                'no_sk_penerimaan' => 'SK/ONB/2026/0001',
                'tgl_sk_penerimaan' => now()->subMonths(6)->subDays(8)->toDateString(),
                'sk_qr_hash' => hash('sha256', 'SEED-SK-0001'),
                'no_ijazah' => 'IJZ-2023-UNP-00912',
                'riwayat_kerja_awal' => 'Staf Administrasi SDM (2 tahun) di PT Nusantara Padang.',
                'file_berkas_lengkap' => 'onboarding/berkas-lengkap/PLM-2026-0001/berkas.pdf',
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $executive?->name ?? 'Pimpinan PT ABC',
                'catatan_acc_seleksi' => null,
                'retensi_kedaluwarsa_pada' => null,
            ],
            [
                'id_pelamar' => 'PLM-2026-0002',
                'id_lowongan' => 'LWK-2026-001',
                'user_id' => $applicantUser?->id,
                'nama_pelamar' => 'Sari Wulandari — Demo',
                'pendidikan_pelamar' => 'D3',
                'file_cv' => 'onboarding/lamaran/PLM-2026-0002-cv.pdf',
                'berkas_lamaran' => 'onboarding/lamaran/PLM-2026-0002-lamaran.pdf',
                'tgl_lamar' => now()->subDays(9)->toDateString(),
                'status_administrasi' => 'Lulus',
                'status_wawancara' => 'Lulus',
                'tgl_wawancara' => now()->subDays(6),
                'lokasi_wawancara' => 'Ruang Rapat HRD Lt. 2',
                'nilai_tes_wawancara' => 88.00,
                'catatan_wawancara' => 'Lulus wawancara teknis dan sikap kerja.',
                'status_seleksi' => 'Lulus',
                'status_acc_seleksi' => 'ACC',
                'tgl_acc_seleksi' => now()->subDays(4)->toDateString(),
                'no_sk_penerimaan' => 'SK/ONB/2026/0002',
                'tgl_sk_penerimaan' => now()->subDays(3)->toDateString(),
                'sk_qr_hash' => hash('sha256', 'SEED-SK-0002'),
                'no_ijazah' => 'IJZ-2024-PNP-00418',
                'riwayat_kerja_awal' => 'Magang Administrasi Perkantoran (6 bulan).',
                'file_berkas_lengkap' => 'onboarding/berkas-lengkap/PLM-2026-0002/berkas.pdf',
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $executive?->name ?? 'Pimpinan PT ABC',
                'catatan_acc_seleksi' => null,
                'retensi_kedaluwarsa_pada' => null,
            ],
            [
                'id_pelamar' => 'PLM-2026-0003',
                'id_lowongan' => 'LWK-2026-002',
                'user_id' => null,
                'nama_pelamar' => 'Fajar Pratama — Demo',
                'pendidikan_pelamar' => 'S1',
                'file_cv' => 'onboarding/lamaran/PLM-2026-0003-cv.pdf',
                'berkas_lamaran' => 'onboarding/lamaran/PLM-2026-0003-lamaran.pdf',
                'tgl_lamar' => now()->subDays(6)->toDateString(),
                'status_administrasi' => 'Lulus',
                'status_wawancara' => 'Lulus',
                'tgl_wawancara' => now()->subDays(3),
                'lokasi_wawancara' => 'Ruang Meeting Keuangan Lt. 3',
                'nilai_tes_wawancara' => 86.25,
                'catatan_wawancara' => 'Menguasai pelaporan akuntansi dasar dengan baik.',
                'status_seleksi' => 'Lulus',
                'status_acc_seleksi' => 'Pending',
                'tgl_acc_seleksi' => null,
                'no_sk_penerimaan' => null,
                'tgl_sk_penerimaan' => null,
                'sk_qr_hash' => null,
                'no_ijazah' => null,
                'riwayat_kerja_awal' => null,
                'file_berkas_lengkap' => null,
                'disetujui_oleh_user_id' => null,
                'disetujui_oleh' => null,
                'catatan_acc_seleksi' => null,
                'retensi_kedaluwarsa_pada' => null,
            ],
            [
                'id_pelamar' => 'PLM-2026-0004',
                'id_lowongan' => 'LWK-2026-002',
                'user_id' => null,
                'nama_pelamar' => 'Nadia Kusuma — Demo',
                'pendidikan_pelamar' => 'S1',
                'file_cv' => 'onboarding/lamaran/PLM-2026-0004-cv.pdf',
                'berkas_lamaran' => 'onboarding/lamaran/PLM-2026-0004-lamaran.pdf',
                'tgl_lamar' => now()->subDays(2)->toDateString(),
                'status_administrasi' => 'Lulus',
                'status_wawancara' => 'Dijadwalkan',
                'tgl_wawancara' => now()->addDays(2)->setTime(10, 0),
                'lokasi_wawancara' => 'Ruang Rapat HRD Lt. 2',
                'nilai_tes_wawancara' => null,
                'catatan_wawancara' => null,
                'status_seleksi' => 'Proses',
                'status_acc_seleksi' => 'Pending',
                'tgl_acc_seleksi' => null,
                'no_sk_penerimaan' => null,
                'tgl_sk_penerimaan' => null,
                'sk_qr_hash' => null,
                'no_ijazah' => null,
                'riwayat_kerja_awal' => null,
                'file_berkas_lengkap' => null,
                'disetujui_oleh_user_id' => null,
                'disetujui_oleh' => null,
                'catatan_acc_seleksi' => null,
                'retensi_kedaluwarsa_pada' => null,
            ],
            [
                'id_pelamar' => 'PLM-2026-0005',
                'id_lowongan' => 'LWK-2026-001',
                'user_id' => null,
                'nama_pelamar' => 'Doni Saputra — Demo',
                'pendidikan_pelamar' => 'SMA/SMK',
                'file_cv' => 'onboarding/lamaran/PLM-2026-0005-cv.pdf',
                'berkas_lamaran' => 'onboarding/lamaran/PLM-2026-0005-lamaran.pdf',
                'tgl_lamar' => now()->subDays(5)->toDateString(),
                'status_administrasi' => 'Gagal',
                'status_wawancara' => 'Belum',
                'tgl_wawancara' => null,
                'lokasi_wawancara' => null,
                'nilai_tes_wawancara' => null,
                'catatan_wawancara' => null,
                'status_seleksi' => 'Gagal',
                'status_acc_seleksi' => 'Pending',
                'tgl_acc_seleksi' => null,
                'no_sk_penerimaan' => null,
                'tgl_sk_penerimaan' => null,
                'sk_qr_hash' => null,
                'no_ijazah' => null,
                'riwayat_kerja_awal' => null,
                'file_berkas_lengkap' => null,
                'disetujui_oleh_user_id' => null,
                'disetujui_oleh' => null,
                'catatan_acc_seleksi' => 'Pendidikan SMA/SMK belum memenuhi syarat minimal D3.',
                'retensi_kedaluwarsa_pada' => now()->addMonths(6),
            ],
            [
                'id_pelamar' => 'PLM-2026-0006',
                'id_lowongan' => 'LWK-2026-002',
                'user_id' => null,
                'nama_pelamar' => 'Bima Pratama — Demo',
                'pendidikan_pelamar' => 'S1',
                'file_cv' => 'onboarding/lamaran/PLM-2026-0006-cv.pdf',
                'berkas_lamaran' => 'onboarding/lamaran/PLM-2026-0006-lamaran.pdf',
                'tgl_lamar' => now()->subDay()->toDateString(),
                'status_administrasi' => 'Menunggu',
                'status_wawancara' => 'Belum',
                'tgl_wawancara' => null,
                'lokasi_wawancara' => null,
                'nilai_tes_wawancara' => null,
                'catatan_wawancara' => null,
                'status_seleksi' => 'Proses',
                'status_acc_seleksi' => 'Pending',
                'tgl_acc_seleksi' => null,
                'no_sk_penerimaan' => null,
                'tgl_sk_penerimaan' => null,
                'sk_qr_hash' => null,
                'no_ijazah' => null,
                'riwayat_kerja_awal' => null,
                'file_berkas_lengkap' => null,
                'disetujui_oleh_user_id' => null,
                'disetujui_oleh' => null,
                'catatan_acc_seleksi' => null,
                'retensi_kedaluwarsa_pada' => null,
            ],
        ];

        $disk = Storage::disk('private');

        foreach ($applicants as $row) {
            foreach (['file_cv', 'berkas_lamaran', 'file_berkas_lengkap'] as $fileCol) {
                if (is_string($row[$fileCol]) && ! $disk->exists($row[$fileCol])) {
                    $disk->put($row[$fileCol], $minimalPdf);
                }
            }

            PelamarOnboarding::query()->updateOrCreate(
                ['id_pelamar' => $row['id_pelamar']],
                $row,
            );
        }
    }
}
