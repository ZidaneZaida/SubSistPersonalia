<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Kompensasi\Models\RekapGaji;
use App\Modules\Kompensasi\Services\PayrollCalculationService;
use Illuminate\Database\Seeder;

/**
 * Mengisi contoh Rekap Gaji 1 bulan kalender (3 periode: ACC+Diserahkan, ACC Siap Unduh, & Diajukan)
 * agar seluruh layar Dok. 11, Dok. 12, PDF, CSV, ACC, & Distribusi langsung terisi.
 */
class KompensasiDemoSeeder extends Seeder
{
    /**
     * Hitung dan simpan 3 periode bulanan secara idempoten melalui `PayrollCalculationService`.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        /** @var PayrollCalculationService $calculator */
        $calculator = app(PayrollCalculationService::class);
        $executive = User::query()->where('email', 'pimpinan@pt-abc.test')->first();
        $execName = $executive?->name ?? 'Pimpinan PT ABC';

        $twoMonthsAgo = now()->subMonthsNoOverflow(2);
        $periodeArchived = $twoMonthsAgo->format('Y-m');
        if (! RekapGaji::query()->where('periode', $periodeArchived)->exists()) {
            $rekapArchived = $calculator->generateMonthlyRecap($periodeArchived);
            $rekapArchived->forceFill([
                'status_acc_rekap' => 'ACC',
                'tgl_acc_rekap' => $twoMonthsAgo->copy()->day(20)->toDateString(),
                'tgl_serah_penggajian' => $twoMonthsAgo->copy()->day(21)->toDateString(),
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $execName,
            ])->save();
        }

        $lastMonth = now()->subMonthNoOverflow();
        $periodeApproved = $lastMonth->format('Y-m');
        if (! RekapGaji::query()->where('periode', $periodeApproved)->exists()) {
            $rekapApproved = $calculator->generateMonthlyRecap($periodeApproved);
            $rekapApproved->forceFill([
                'status_acc_rekap' => 'ACC',
                'tgl_acc_rekap' => $lastMonth->copy()->day(20)->toDateString(),
                'tgl_serah_penggajian' => null,
                'disetujui_oleh_user_id' => $executive?->id,
                'disetujui_oleh' => $execName,
            ])->save();
        }

        $periodeCurrent = now()->format('Y-m');
        if (! RekapGaji::query()->where('periode', $periodeCurrent)->exists()) {
            $rekapCurrent = $calculator->generateMonthlyRecap($periodeCurrent);
            $rekapCurrent->forceFill([
                'status_acc_rekap' => 'Diajukan',
            ])->save();
        }
    }
}
