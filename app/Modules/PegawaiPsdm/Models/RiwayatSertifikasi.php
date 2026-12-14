<?php

namespace App\Modules\PegawaiPsdm\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Riwayat Surat Tugas dan sertifikasi pelatihan pegawai (`riwayat_sertifikasi`).
 *
 * @property string $id_riwayat
 * @property string $id_pelatihan
 * @property string $nip
 * @property string|null $no_surat_tugas
 * @property Carbon|null $tgl_surat_tugas
 * @property string|null $st_qr_hash
 * @property string|null $no_sertifikat
 * @property string|null $nama_sertifikasi
 * @property string|null $file_sertifikat
 * @property Carbon|null $tgl_sertifikat
 * @property string $status_kelulusan
 * @property string|null $catatan_verifikasi
 */
#[Fillable([
    'id_riwayat',
    'id_pelatihan',
    'nip',
    'no_surat_tugas',
    'tgl_surat_tugas',
    'st_qr_hash',
    'no_sertifikat',
    'nama_sertifikasi',
    'file_sertifikat',
    'tgl_sertifikat',
    'status_kelulusan',
    'catatan_verifikasi',
])]
class RiwayatSertifikasi extends Model
{
    protected $table = 'riwayat_sertifikasi';

    protected $primaryKey = 'id_riwayat';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal Surat Tugas dan sertifikat.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_surat_tugas' => 'date',
            'tgl_sertifikat' => 'date',
        ];
    }

    /**
     * Program pelatihan induk.
     *
     * @return BelongsTo<ProgramPelatihan, $this>
     */
    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(ProgramPelatihan::class, 'id_pelatihan', 'id_pelatihan');
    }

    /**
     * Pegawai peserta pelatihan.
     *
     * @return BelongsTo<BukuIndukPegawai, $this>
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(BukuIndukPegawai::class, 'nip', 'nip');
    }

    /**
     * Peserta dapat mengunggah bukti sertifikat jika Surat Tugas sudah terbit dan belum Lulus.
     */
    public function canUploadCertificate(): bool
    {
        return $this->no_surat_tugas !== null && $this->status_kelulusan !== 'Lulus';
    }
}
