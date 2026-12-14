<?php

namespace App\Modules\PegawaiPsdm\Models;

use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Buku Induk Pegawai (`buku_induk_pegawai`).
 *
 * Masa kerja tidak disimpan sebagai kolom melainkan dihitung dinamis
 * dari `tgl_masuk_kerja` (RB-05).
 *
 * @property string $nip
 * @property string|null $id_pelamar
 * @property string $kode_golongan
 * @property string|null $id_jabatan
 * @property string $id_divisi
 * @property string $nama_pegawai
 * @property string $pendidikan
 * @property Carbon $tgl_masuk_kerja
 * @property string $status_pegawai
 */
#[Fillable([
    'nip',
    'id_pelamar',
    'kode_golongan',
    'id_jabatan',
    'id_divisi',
    'nama_pegawai',
    'pendidikan',
    'tgl_masuk_kerja',
    'status_pegawai',
])]
class BukuIndukPegawai extends Model
{
    protected $table = 'buku_induk_pegawai';

    protected $primaryKey = 'nip';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal masuk kerja.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_masuk_kerja' => 'date',
        ];
    }

    /**
     * Divisi penempatan pegawai.
     *
     * @return BelongsTo<Divisi, $this>
     */
    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id_divisi');
    }

    /**
     * Skala golongan aktif pegawai.
     *
     * @return BelongsTo<SkalaGolongan, $this>
     */
    public function golongan(): BelongsTo
    {
        return $this->belongsTo(SkalaGolongan::class, 'kode_golongan', 'kode_golongan');
    }

    /**
     * Jabatan struktural pegawai (null bila tanpa jabatan).
     *
     * @return BelongsTo<SkJabatan, $this>
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(SkJabatan::class, 'id_jabatan', 'id_jabatan');
    }

    /**
     * Rekaman pelamar asal dari proses Onboarding.
     *
     * @return BelongsTo<PelamarOnboarding, $this>
     */
    public function pelamar(): BelongsTo
    {
        return $this->belongsTo(PelamarOnboarding::class, 'id_pelamar', 'id_pelamar');
    }

    /**
     * Daftar riwayat pelatihan dan sertifikasi pegawai ini.
     *
     * @return HasMany<RiwayatSertifikasi, $this>
     */
    public function riwayatSertifikasi(): HasMany
    {
        return $this->hasMany(RiwayatSertifikasi::class, 'nip', 'nip');
    }

    /**
     * Hitung masa kerja dinamis (tahun penuh) dari `tgl_masuk_kerja` terhadap tanggal acuan (RB-05).
     */
    public function masaKerjaTahun(?Carbon $asOf = null): int
    {
        return (int) floor($this->tgl_masuk_kerja->diffInYears($asOf ?? now()));
    }
}
