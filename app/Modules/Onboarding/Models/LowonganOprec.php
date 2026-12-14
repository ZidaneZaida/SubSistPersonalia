<?php

namespace App\Modules\Onboarding\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Lowongan rekrutmen terbuka (`lowongan_oprec`).
 *
 * @property string $id_lowongan
 * @property string $id_divisi
 * @property string $posisi
 * @property string $info_oprec
 * @property string $kualifikasi_pendidikan
 * @property Carbon $tgl_buka_oprec
 * @property Carbon $tgl_tutup_oprec
 * @property string $status_lowongan
 */
#[Fillable([
    'id_lowongan',
    'id_divisi',
    'posisi',
    'info_oprec',
    'kualifikasi_pendidikan',
    'tgl_buka_oprec',
    'tgl_tutup_oprec',
    'status_lowongan',
])]
class LowonganOprec extends Model
{
    protected $table = 'lowongan_oprec';

    protected $primaryKey = 'id_lowongan';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal lowongan.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_buka_oprec' => 'date',
            'tgl_tutup_oprec' => 'date',
        ];
    }

    /**
     * Relasi ke divisi pemilik formasi.
     *
     * @return BelongsTo<Divisi, $this>
     */
    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id_divisi');
    }

    /**
     * Daftar pelamar pada lowongan ini.
     *
     * @return HasMany<PelamarOnboarding, $this>
     */
    public function pelamar(): HasMany
    {
        return $this->hasMany(PelamarOnboarding::class, 'id_lowongan', 'id_lowongan');
    }

    /**
     * Scope lowongan yang sedang terbuka untuk portal Oprec publik.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeTerbuka(Builder $query): Builder
    {
        return $query
            ->where('status_lowongan', 'Buka')
            ->whereDate('tgl_tutup_oprec', '>=', now()->toDateString());
    }

    /**
     * Hitung peringkat numerik jenjang pendidikan (SMA/SMK < D3 < S1 < S2) untuk saringan otomatis.
     */
    public static function educationRank(string $level): int
    {
        return match (strtoupper(trim($level))) {
            'SMA', 'SMK', 'SMA/SMK' => 1,
            'D3' => 2,
            'S1' => 3,
            'S2' => 4,
            default => 0,
        };
    }

    /**
     * Periksa apakah pendidikan pelamar memenuhi kualifikasi minimum lowongan.
     */
    public function meetsQualification(string $applicantEducation): bool
    {
        $requiredRank = self::educationRank($this->kualifikasi_pendidikan);
        $applicantRank = self::educationRank($applicantEducation);

        if ($requiredRank === 0) {
            return false;
        }

        return $applicantRank >= $requiredRank;
    }
}
