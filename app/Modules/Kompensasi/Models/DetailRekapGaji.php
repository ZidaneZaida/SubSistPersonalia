<?php

namespace App\Modules\Kompensasi\Models;

use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Rincian snapshot nominal gaji 1 bulan per pegawai pada suatu rekap (`detail_rekap_gaji`).
 *
 * @property string $id_rekap
 * @property string $nip
 * @property string $kode_golongan
 * @property string|null $id_jabatan
 * @property string $gaji_pokok
 * @property string $tunjangan_jabatan
 * @property string $total_gaji_dan_tunjangan
 */
#[Fillable([
    'id_rekap',
    'nip',
    'kode_golongan',
    'id_jabatan',
    'gaji_pokok',
    'tunjangan_jabatan',
    'total_gaji_dan_tunjangan',
])]
class DetailRekapGaji extends Model
{
    protected $table = 'detail_rekap_gaji';

    protected $primaryKey = 'nip';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Kepala rekap induk.
     *
     * @return BelongsTo<RekapGaji, $this>
     */
    public function rekap(): BelongsTo
    {
        return $this->belongsTo(RekapGaji::class, 'id_rekap', 'id_rekap');
    }

    /**
     * Data pegawai pada Buku Induk.
     *
     * @return BelongsTo<BukuIndukPegawai, $this>
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(BukuIndukPegawai::class, 'nip', 'nip');
    }

    /**
     * SK Jabatan yang dipakai saat snapshot diambil (null bila non-struktural).
     *
     * @return BelongsTo<SkJabatan, $this>
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(SkJabatan::class, 'id_jabatan', 'id_jabatan');
    }
}
