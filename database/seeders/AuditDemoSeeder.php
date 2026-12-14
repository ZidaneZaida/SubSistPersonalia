<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Governance\Models\AuditPerubahan;
use Illuminate\Database\Seeder;

/**
 * Mengisi jejak audit contoh (append-only) pada lingkungan lokal/pengujian
 * agar linimasa dokumen & halaman Log Audit langsung memiliki riwayat peristiwa nyata.
 */
class AuditDemoSeeder extends Seeder
{
    /**
     * Isi 8 peristiwa audit lintas Onboarding, PSDM, dan Kompensasi secara idempoten.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $hr = User::query()->where('email', 'hrd@pt-abc.test')->first();
        $exec = User::query()->where('email', 'pimpinan@pt-abc.test')->first();
        $payroll = User::query()->where('email', 'penggajian@pt-abc.test')->first();

        $hrLabel = $hr ? $hr->name.' ('.$hr->roleEnum()->label().')' : 'Bagian Personalia (HRD)';
        $execLabel = $exec ? $exec->name.' ('.$exec->roleEnum()->label().')' : 'Pimpinan';
        $payrollLabel = $payroll ? $payroll->name.' ('.$payroll->roleEnum()->label().')' : 'Bagian Penggajian';

        $periodeLastMonth = now()->subMonthNoOverflow()->format('Y-m');
        $periodeArchived = now()->subMonthsNoOverflow(2)->format('Y-m');

        $entries = [
            [
                'id_audit' => 'AUD-SEED-0001',
                'tabel_terdampak' => 'pelamar_onboarding',
                'id_baris' => 'PLM-2026-0001',
                'aksi' => 'SELEKSI_ACC',
                'nilai_lama' => 'Pending',
                'nilai_baru' => 'ACC',
                'oleh_user_id' => $exec?->id,
                'oleh' => $execLabel,
                'waktu' => now()->subMonths(6)->subDays(10),
            ],
            [
                'id_audit' => 'AUD-SEED-0002',
                'tabel_terdampak' => 'pelamar_onboarding',
                'id_baris' => 'PLM-2026-0001',
                'aksi' => 'SK_DITERBITKAN',
                'nilai_lama' => null,
                'nilai_baru' => 'SK/ONB/2026/0001',
                'oleh_user_id' => $hr?->id,
                'oleh' => $hrLabel,
                'waktu' => now()->subMonths(6)->subDays(8),
            ],
            [
                'id_audit' => 'AUD-SEED-0003',
                'tabel_terdampak' => 'buku_induk_pegawai',
                'id_baris' => '2026005',
                'aksi' => 'NIP_DITERBITKAN',
                'nilai_lama' => null,
                'nilai_baru' => 'pelamar:PLM-2026-0001',
                'oleh_user_id' => $hr?->id,
                'oleh' => $hrLabel,
                'waktu' => now()->subMonths(6),
            ],
            [
                'id_audit' => 'AUD-SEED-0004',
                'tabel_terdampak' => 'program_pelatihan',
                'id_baris' => 'PLT-2026-001',
                'aksi' => 'PELATIHAN_ACC',
                'nilai_lama' => 'Pending',
                'nilai_baru' => 'ACC',
                'oleh_user_id' => $exec?->id,
                'oleh' => $execLabel,
                'waktu' => now()->subWeeks(4),
            ],
            [
                'id_audit' => 'AUD-SEED-0005',
                'tabel_terdampak' => 'program_pelatihan',
                'id_baris' => 'PLT-2026-001',
                'aksi' => 'SURAT_TUGAS_TERBIT',
                'nilai_lama' => null,
                'nilai_baru' => '2 Surat Tugas PDF digital diterbitkan.',
                'oleh_user_id' => $hr?->id,
                'oleh' => $hrLabel,
                'waktu' => now()->subWeeks(4)->addDay(),
            ],
            [
                'id_audit' => 'AUD-SEED-0006',
                'tabel_terdampak' => 'riwayat_sertifikasi',
                'id_baris' => 'RWT-2026-0001',
                'aksi' => 'SERTIFIKAT_VERIF',
                'nilai_lama' => 'Menunggu',
                'nilai_baru' => 'Lulus',
                'oleh_user_id' => $hr?->id,
                'oleh' => $hrLabel,
                'waktu' => now()->subWeeks(2),
            ],
            [
                'id_audit' => 'AUD-SEED-0007',
                'tabel_terdampak' => 'rekap_gaji',
                'id_baris' => "RKP-{$periodeLastMonth}",
                'aksi' => 'REKAP_ACC',
                'nilai_lama' => 'Diajukan',
                'nilai_baru' => 'ACC',
                'oleh_user_id' => $exec?->id,
                'oleh' => $execLabel,
                'waktu' => now()->subMonthNoOverflow()->day(20),
            ],
            [
                'id_audit' => 'AUD-SEED-0008',
                'tabel_terdampak' => 'rekap_gaji',
                'id_baris' => "RKP-{$periodeArchived}",
                'aksi' => 'REKAP_DISERAHKAN',
                'nilai_lama' => null,
                'nilai_baru' => 'Diserahkan ke Bagian Penggajian',
                'oleh_user_id' => $payroll?->id,
                'oleh' => $payrollLabel,
                'waktu' => now()->subMonthsNoOverflow(2)->day(20),
            ],
        ];

        foreach ($entries as $entry) {
            AuditPerubahan::query()->firstOrCreate(
                ['id_audit' => $entry['id_audit']],
                $entry,
            );
        }
    }
}
