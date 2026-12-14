<?php

namespace App\Modules\Onboarding\Models;

use App\Models\User;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Pelamar Onboarding sepanjang siklus Event 1 (`pelamar_onboarding`).
 *
 * @property string $id_pelamar
 * @property string $id_lowongan
 * @property int|null $user_id
 * @property string $nama_pelamar
 * @property string $pendidikan_pelamar
 * @property string|null $file_cv
 * @property string $berkas_lamaran
 * @property Carbon $tgl_lamar
 * @property string $status_administrasi
 * @property string $status_wawancara
 * @property Carbon|null $tgl_wawancara
 * @property string|null $lokasi_wawancara
 * @property string|null $nilai_tes_wawancara
 * @property string|null $catatan_wawancara
 * @property string $status_seleksi
 * @property string $status_acc_seleksi
 * @property Carbon|null $tgl_acc_seleksi
 * @property string|null $no_sk_penerimaan
 * @property Carbon|null $tgl_sk_penerimaan
 * @property string|null $sk_qr_hash
 * @property string|null $no_ijazah
 * @property string|null $riwayat_kerja_awal
 * @property string|null $file_berkas_lengkap
 * @property int|null $disetujui_oleh_user_id
 * @property string|null $disetujui_oleh
 * @property string|null $catatan_acc_seleksi
 * @property Carbon|null $retensi_kedaluwarsa_pada
 */
#[Fillable([
    'id_pelamar',
    'id_lowongan',
    'user_id',
    'nama_pelamar',
    'pendidikan_pelamar',
    'file_cv',
    'berkas_lamaran',
    'tgl_lamar',
    'status_administrasi',
    'status_wawancara',
    'tgl_wawancara',
    'lokasi_wawancara',
    'nilai_tes_wawancara',
    'catatan_wawancara',
    'status_seleksi',
    'status_acc_seleksi',
    'tgl_acc_seleksi',
    'no_sk_penerimaan',
    'tgl_sk_penerimaan',
    'sk_qr_hash',
    'no_ijazah',
    'riwayat_kerja_awal',
    'file_berkas_lengkap',
    'disetujui_oleh_user_id',
    'disetujui_oleh',
    'catatan_acc_seleksi',
    'retensi_kedaluwarsa_pada',
])]
class PelamarOnboarding extends Model
{
    protected $table = 'pelamar_onboarding';

    protected $primaryKey = 'id_pelamar';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal dan tipe kolom.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_lamar' => 'date',
            'tgl_wawancara' => 'datetime',
            'tgl_acc_seleksi' => 'date',
            'tgl_sk_penerimaan' => 'date',
            'retensi_kedaluwarsa_pada' => 'datetime',
        ];
    }

    /**
     * Lowongan yang dilamar.
     *
     * @return BelongsTo<LowonganOprec, $this>
     */
    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(LowonganOprec::class, 'id_lowongan', 'id_lowongan');
    }

    /**
     * Akun portal Calon Pegawai (bila pelamar masuk sebelum mengirim lamaran).
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Pimpinan yang memberikan ACC atau penolakan seleksi.
     *
     * @return BelongsTo<User, $this>
     */
    public function disetujuiOlehUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_user_id');
    }

    /**
     * Entri Buku Induk Pegawai apabila NIP telah diterbitkan.
     *
     * @return HasOne<BukuIndukPegawai, $this>
     */
    public function bukuInduk(): HasOne
    {
        return $this->hasOne(BukuIndukPegawai::class, 'id_pelamar', 'id_pelamar');
    }

    /**
     * Cek apakah pelamar sudah dinyatakan lulus seleksi administrasi.
     */
    public function passedAdministration(): bool
    {
        return $this->status_administrasi === 'Lulus';
    }

    /**
     * Cek apakah pelamar siap dinilai pada tahap wawancara (wajib lulus administrasi dan punya jadwal).
     */
    public function canBeEvaluatedForInterview(): bool
    {
        return $this->passedAdministration() && $this->tgl_wawancara !== null;
    }

    /**
     * Guard U-06: SK hanya boleh diterbitkan bila Lulus DAN Di-ACC Pimpinan.
     */
    public function canIssueSk(): bool
    {
        return $this->status_seleksi === 'Lulus' && $this->status_acc_seleksi === 'ACC';
    }

    /**
     * Masking nomor ijazah agar nilai PII penuh tidak langsung terekspos (UU PDP).
     */
    public function maskedNoIjazah(): string
    {
        if (! $this->no_ijazah) {
            return 'Belum Diunggah';
        }

        $len = strlen($this->no_ijazah);
        if ($len <= 4) {
            return str_repeat('•', $len);
        }

        return substr($this->no_ijazah, 0, min(3, $len - 4)).'•••••'.substr($this->no_ijazah, -4);
    }
}
