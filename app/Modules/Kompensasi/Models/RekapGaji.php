<?php

namespace App\Modules\Kompensasi\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Kepala Rekap Gaji bulanan (`rekap_gaji`) untuk satu periode `YYYY-MM`.
 *
 * @property string $id_rekap
 * @property string $periode
 * @property string $status_acc_rekap
 * @property Carbon|null $tgl_acc_rekap
 * @property Carbon|null $tgl_serah_penggajian
 * @property int|null $disetujui_oleh_user_id
 * @property string|null $disetujui_oleh
 * @property string|null $catatan_acc
 */
#[Fillable([
    'id_rekap',
    'periode',
    'status_acc_rekap',
    'tgl_acc_rekap',
    'tgl_serah_penggajian',
    'disetujui_oleh_user_id',
    'disetujui_oleh',
    'catatan_acc',
])]
class RekapGaji extends Model
{
    protected $table = 'rekap_gaji';

    protected $primaryKey = 'id_rekap';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal persetujuan dan penyerahan.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_acc_rekap' => 'date',
            'tgl_serah_penggajian' => 'date',
        ];
    }

    /**
     * Daftar rincian snapshot per NIP pada rekap ini.
     *
     * @return HasMany<DetailRekapGaji, $this>
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailRekapGaji::class, 'id_rekap', 'id_rekap');
    }

    /**
     * Pimpinan yang mengesahkan atau menolak rekap.
     *
     * @return BelongsTo<User, $this>
     */
    public function disetujuiOlehUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_user_id');
    }

    /**
     * Rekap telah disahkan Pimpinan dan terbuka untuk Bagian Penggajian (Guard U-25).
     */
    public function isApproved(): bool
    {
        return $this->status_acc_rekap === 'ACC';
    }

    /**
     * Hanya status Draf dan Revisi yang masih boleh dihitung ulang atau diajukan HRD.
     */
    public function isEditable(): bool
    {
        return in_array($this->status_acc_rekap, ['Draf', 'Revisi'], true);
    }
}
