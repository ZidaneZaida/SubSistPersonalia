<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\PegawaiPsdm\Models\ProgramPelatihan;
use App\Modules\PegawaiPsdm\Models\RiwayatSertifikasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Mengisi data contoh lengkap Event 2 (PSDM & Sertifikasi) pada lingkungan lokal/pengujian:
 * usulan ACC/Pending/Tolak, Surat Tugas ber-QR, dan sertifikat terverifikasi Lulus/Menunggu.
 */
class PsdmDemoSeeder extends Seeder
{
    /**
     * Isi 4 program pelatihan dan 6 baris riwayat sertifikasi peserta.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $executive = User::query()->where('email', 'pimpinan@pt-abc.test')->first();
        $execName = $executive?->name ?? 'Pimpinan PT ABC';

        $programs = [
            [
                'id_pelatihan' => 'PLT-2026-001',
                'usulan_program_pelatihan' => 'Manajemen Kepatuhan Ketenagakerjaan & Audit SDM',
                'tgl_pelatihan' => now()->subWeeks(3)->toDateString(),
                'status_acc_pelatihan' => 'ACC',
                'tgl_acc_pelatihan' => now()->subWeeks(4)->toDateString(),
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $execName,
                'catatan_acc' => null,
            ],
            [
                'id_pelatihan' => 'PLT-2026-002',
                'usulan_program_pelatihan' => 'Pengelolaan Arsip Digital & Perlindungan Data Pribadi',
                'tgl_pelatihan' => now()->addDays(10)->toDateString(),
                'status_acc_pelatihan' => 'ACC',
                'tgl_acc_pelatihan' => now()->subDays(3)->toDateString(),
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $execName,
                'catatan_acc' => null,
            ],
            [
                'id_pelatihan' => 'PLT-2026-003',
                'usulan_program_pelatihan' => 'Analisis Kompensasi & Struktur Skala Upah',
                'tgl_pelatihan' => now()->addDays(21)->toDateString(),
                'status_acc_pelatihan' => 'Pending',
                'tgl_acc_pelatihan' => null,
                'disetujui_oleh_user_id' => null,
                'disetujui_oleh' => null,
                'catatan_acc' => null,
            ],
            [
                'id_pelatihan' => 'PLT-2026-004',
                'usulan_program_pelatihan' => 'Workshop Kepemimpinan Operasional',
                'tgl_pelatihan' => now()->addDays(30)->toDateString(),
                'status_acc_pelatihan' => 'Tolak',
                'tgl_acc_pelatihan' => null,
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $execName,
                'catatan_acc' => 'Lampirkan silabus lengkap dan target capaian peserta terlebih dahulu.',
            ],
        ];

        foreach ($programs as $program) {
            ProgramPelatihan::query()->updateOrCreate(
                ['id_pelatihan' => $program['id_pelatihan']],
                $program,
            );
        }

        $minimalPdf = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [] /Count 0 >> endobj\nxref\n0 3\n0000000000 65535 f \ntrailer << /Size 3 /Root 1 0 R >>\nstartxref\n96\n%%EOF\n";
        $disk = Storage::disk('private');

        $histories = [
            [
                'id_riwayat' => 'RWT-2026-0001',
                'id_pelatihan' => 'PLT-2026-001',
                'nip' => '2026001',
                'no_surat_tugas' => 'ST/PSDM/2026/0001',
                'tgl_surat_tugas' => now()->subWeeks(4)->addDay()->toDateString(),
                'st_qr_hash' => hash('sha256', 'SEED-ST-0001'),
                'no_sertifikat' => 'CERT-SDM-2026-001',
                'nama_sertifikasi' => 'Sertifikasi Audit Kepatuhan SDM',
                'file_sertifikat' => 'psdm/sertifikat/2026001/RWT-2026-0001.pdf',
                'tgl_sertifikat' => now()->subWeeks(2)->toDateString(),
                'status_kelulusan' => 'Lulus',
                'catatan_verifikasi' => 'Terverifikasi sesuai dokumen resmi penyelenggara.',
            ],
            [
                'id_riwayat' => 'RWT-2026-0002',
                'id_pelatihan' => 'PLT-2026-001',
                'nip' => '2026002',
                'no_surat_tugas' => 'ST/PSDM/2026/0002',
                'tgl_surat_tugas' => now()->subWeeks(4)->addDay()->toDateString(),
                'st_qr_hash' => hash('sha256', 'SEED-ST-0002'),
                'no_sertifikat' => 'CERT-SDM-2026-002',
                'nama_sertifikasi' => 'Sertifikasi Administrasi Ketenagakerjaan',
                'file_sertifikat' => 'psdm/sertifikat/2026002/RWT-2026-0002.pdf',
                'tgl_sertifikat' => now()->subDays(5)->toDateString(),
                'status_kelulusan' => 'Menunggu',
                'catatan_verifikasi' => null,
            ],
            [
                'id_riwayat' => 'RWT-2026-0003',
                'id_pelatihan' => 'PLT-2026-002',
                'nip' => '2026001',
                'no_surat_tugas' => 'ST/PSDM/2026/0003',
                'tgl_surat_tugas' => now()->subDays(2)->toDateString(),
                'st_qr_hash' => hash('sha256', 'SEED-ST-0003'),
                'no_sertifikat' => null,
                'nama_sertifikasi' => null,
                'file_sertifikat' => null,
                'tgl_sertifikat' => null,
                'status_kelulusan' => 'Menunggu',
                'catatan_verifikasi' => null,
            ],
            [
                'id_riwayat' => 'RWT-2026-0004',
                'id_pelatihan' => 'PLT-2026-003',
                'nip' => '2026003',
                'no_surat_tugas' => null,
                'tgl_surat_tugas' => null,
                'st_qr_hash' => null,
                'no_sertifikat' => null,
                'nama_sertifikasi' => null,
                'file_sertifikat' => null,
                'tgl_sertifikat' => null,
                'status_kelulusan' => 'Menunggu',
                'catatan_verifikasi' => null,
            ],
            [
                'id_riwayat' => 'RWT-2026-0005',
                'id_pelatihan' => 'PLT-2026-003',
                'nip' => '2026005',
                'no_surat_tugas' => null,
                'tgl_surat_tugas' => null,
                'st_qr_hash' => null,
                'no_sertifikat' => null,
                'nama_sertifikasi' => null,
                'file_sertifikat' => null,
                'tgl_sertifikat' => null,
                'status_kelulusan' => 'Menunggu',
                'catatan_verifikasi' => null,
            ],
            [
                'id_riwayat' => 'RWT-2026-0006',
                'id_pelatihan' => 'PLT-2026-004',
                'nip' => '2026003',
                'no_surat_tugas' => null,
                'tgl_surat_tugas' => null,
                'st_qr_hash' => null,
                'no_sertifikat' => null,
                'nama_sertifikasi' => null,
                'file_sertifikat' => null,
                'tgl_sertifikat' => null,
                'status_kelulusan' => 'Menunggu',
                'catatan_verifikasi' => null,
            ],
        ];

        foreach ($histories as $row) {
            if (is_string($row['file_sertifikat']) && ! $disk->exists($row['file_sertifikat'])) {
                $disk->put($row['file_sertifikat'], $minimalPdf);
            }

            RiwayatSertifikasi::query()->updateOrCreate(
                ['id_riwayat' => $row['id_riwayat']],
                $row,
            );
        }
    }
}
