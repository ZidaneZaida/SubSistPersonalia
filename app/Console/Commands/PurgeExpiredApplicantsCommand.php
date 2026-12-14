<?php

namespace App\Console\Commands;

use App\Modules\Governance\Services\AuditLogger;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Perintah terjadwal pembersihan berkas pelamar yang ditolak setelah masa retensi UU PDP (RB-16).
 */
class PurgeExpiredApplicantsCommand extends Command
{
    protected $signature = 'personalia:purge-expired-applicants';

    protected $description = 'Hapus berkas PDF pelamar berstatus Gagal yang melewati tanggal retensi UU PDP.';

    /**
     * Bersihkan berkas fisik kedaluwarsa di disk `private` dan catat di log audit.
     */
    public function handle(AuditLogger $audit): int
    {
        $disk = Storage::disk('private');
        $purgedCount = 0;

        $expired = PelamarOnboarding::query()
            ->where('status_seleksi', 'Gagal')
            ->whereNotNull('retensi_kedaluwarsa_pada')
            ->where('retensi_kedaluwarsa_pada', '<=', now())
            ->where('berkas_lamaran', '!=', '[DIHAPUS-RETENSI]')
            ->get();

        foreach ($expired as $pelamar) {
            foreach ([$pelamar->file_cv, $pelamar->berkas_lamaran, $pelamar->file_berkas_lengkap] as $path) {
                if ($path && $path !== '[DIHAPUS-RETENSI]' && $disk->exists($path)) {
                    $disk->delete($path);
                }
            }

            $pelamar->forceFill([
                'file_cv' => null,
                'berkas_lamaran' => '[DIHAPUS-RETENSI]',
                'file_berkas_lengkap' => null,
            ])->save();

            $audit->record(
                tabelTerdampak: 'pelamar_onboarding',
                idBaris: $pelamar->id_pelamar,
                aksi: 'RETENSI_DIHAPUS',
                nilaiBaru: 'Berkas PDF pelamar gagal dihapus sesuai masa retensi UU PDP.',
                actorLabel: 'Scheduler Retensi UU PDP',
            );

            $purgedCount++;
        }

        $this->info("Pembersihan retensi selesai: {$purgedCount} berkas pelamar dihapus.");

        return self::SUCCESS;
    }
}
