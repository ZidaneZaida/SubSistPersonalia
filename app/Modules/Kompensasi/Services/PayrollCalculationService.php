<?php

namespace App\Modules\Kompensasi\Services;

use App\Modules\Kompensasi\Models\DetailRekapGaji;
use App\Modules\Kompensasi\Models\RekapGaji;
use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Mesin kalkulasi gaji pokok & tunjangan jabatan periode 1 bulan kalender (`YYYY-MM`).
 *
 * Pendidikan menentukan golongan awal (SMA/SMK=1A, D3=2A, S1=3A, S2=4A) dan setiap
 * 1 tahun masa kerja penuh menaikkan golongan 1 tingkat berurutan hingga 4D.
 */
class PayrollCalculationService
{
    /**
     * Urutan 16 tingkat golongan resmi dari terendah (1A) sampai tertinggi (4D).
     *
     * @var list<string>
     */
    public const LADDER = [
        '1A', '1B', '1C', '1D',
        '2A', '2B', '2C', '2D',
        '3A', '3B', '3C', '3D',
        '4A', '4B', '4C', '4D',
    ];

    /**
     * Hitung ulang dan simpan snapshot rincian rekap 1 bulan ke `rekap_gaji` dan `detail_rekap_gaji`.
     */
    public function generateMonthlyRecap(string $periode): RekapGaji
    {
        $periodEnd = Carbon::createFromFormat('Y-m', $periode)->endOfMonth();

        $skalaAll = SkalaGolongan::query()->orderBy('kode_golongan')->get();
        $skalaByKode = $skalaAll->keyBy('kode_golongan');
        $jabatanMap = SkJabatan::query()->get()->keyBy('id_jabatan');

        if ($skalaAll->isEmpty()) {
            abort(422, 'Referensi Skala Golongan belum tersedia.');
        }

        return DB::transaction(function () use (
            $periode,
            $periodEnd,
            $skalaAll,
            $skalaByKode,
            $jabatanMap
        ): RekapGaji {
            $rekap = RekapGaji::query()
                ->where('periode', $periode)
                ->lockForUpdate()
                ->first();

            if ($rekap !== null && ! $rekap->isEditable()) {
                abort(422, "Rekap periode {$periode} berstatus {$rekap->status_acc_rekap} dan tidak dapat diproses ulang.");
            }

            if ($rekap === null) {
                $rekap = RekapGaji::query()->create([
                    'id_rekap' => "RKP-{$periode}",
                    'periode' => $periode,
                    'status_acc_rekap' => 'Draf',
                ]);
            }

            DetailRekapGaji::query()->where('id_rekap', $rekap->id_rekap)->delete();

            $now = now()->toDateTimeString();

            BukuIndukPegawai::query()
                ->where('status_pegawai', 'Aktif')
                ->whereDate('tgl_masuk_kerja', '<=', $periodEnd->toDateString())
                ->orderBy('nip')
                ->chunk(500, function ($employees) use (
                    $rekap,
                    $periodEnd,
                    $skalaAll,
                    $skalaByKode,
                    $jabatanMap,
                    $now
                ): void {
                    $batch = [];

                    foreach ($employees as $emp) {
                        $masaKerjaTahun = max(0, $emp->masaKerjaTahun($periodEnd));
                        $tier = $this->resolveTier($emp->pendidikan, $masaKerjaTahun, $emp->kode_golongan, $skalaAll, $skalaByKode);

                        $gajiPokok = (float) $tier->gaji_pokok_golongan;
                        $tunjangan = ($emp->id_jabatan !== null && isset($jabatanMap[$emp->id_jabatan]))
                            ? (float) $jabatanMap[$emp->id_jabatan]->nominal_tunjangan_jabatan
                            : 0.0;

                        $total = round($gajiPokok + $tunjangan, 2);

                        $batch[] = [
                            'id_rekap' => $rekap->id_rekap,
                            'nip' => $emp->nip,
                            'kode_golongan' => $tier->kode_golongan,
                            'id_jabatan' => $emp->id_jabatan,
                            'gaji_pokok' => $gajiPokok,
                            'tunjangan_jabatan' => $tunjangan,
                            'total_gaji_dan_tunjangan' => $total,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if ($batch !== []) {
                        DB::table('detail_rekap_gaji')->insert($batch);
                    }
                });

            return $rekap->fresh();
        });
    }

    /**
     * Tentukan golongan dari pendidikan awal + kenaikan 1 tingkat per 1 tahun masa kerja.
     *
     * @param  Collection<int, SkalaGolongan>  $skalaAll
     * @param  Collection<string, SkalaGolongan>  $skalaByKode
     */
    private function resolveTier(
        string $pendidikan,
        int $masaKerjaTahun,
        string $fallbackKode,
        Collection $skalaAll,
        Collection $skalaByKode,
    ): SkalaGolongan {
        $startIndex = match (strtoupper(trim($pendidikan))) {
            'D3' => 4,
            'S1' => 8,
            'S2' => 12,
            default => 0, // SMA, SMK, SMA/SMK mulai dari 1A
        };

        $targetIndex = min($startIndex + max(0, $masaKerjaTahun), count(self::LADDER) - 1);

        // Jika fixture parsial belum mengisi seluruh 16 baris, mundur ke tingkat terdekat yang tersedia.
        for ($idx = $targetIndex; $idx >= $startIndex; $idx--) {
            $kode = self::LADDER[$idx];
            if ($skalaByKode->has($kode)) {
                return $skalaByKode->get($kode);
            }
        }

        return $skalaByKode->get($fallbackKode) ?? $skalaAll->first();
    }
}
