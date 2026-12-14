<?php

namespace App\Modules\PegawaiPsdm\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Usulan rencana pelatihan PSDM (`program_pelatihan`).
 *
 * @property string $id_pelatihan
 * @property string $usulan_program_pelatihan
 * @property Carbon $tgl_pelatihan
 * @property string $status_acc_pelatihan
 * @property Carbon|null $tgl_acc_pelatihan
 * @property int|null $disetujui_oleh_user_id
 * @property string|null $disetujui_oleh
 * @property string|null $catatan_acc
 */
#[Fillable([
    'id_pelatihan',
    'usulan_program_pelatihan',
    'tgl_pelatihan',
    'status_acc_pelatihan',
    'tgl_acc_pelatihan',
    'disetujui_oleh_user_id',
    'disetujui_oleh',
    'catatan_acc',
])]
class ProgramPelatihan extends Model
{
    protected $table = 'program_pelatihan';

    protected $primaryKey = 'id_pelatihan';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal pelatihan dan ACC.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_pelatihan' => 'date',
            'tgl_acc_pelatihan' => 'date',
        ];
    }

    /**
     * Daftar peserta dan riwayat sertifikat dalam program ini.
     *
     * @return HasMany<RiwayatSertifikasi, $this>
     */
    public function riwayatSertifikasi(): HasMany
    {
        return $this->hasMany(RiwayatSertifikasi::class, 'id_pelatihan', 'id_pelatihan');
    }

    /**
     * Pimpinan yang memberikan ACC atau penolakan usulan pelatihan.
     *
     * @return BelongsTo<User, $this>
     */
    public function disetujuiOlehUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_user_id');
    }

    /**
     * Guard U-13: Surat Tugas hanya boleh diterbitkan bila usulan sudah Di-ACC Pimpinan.
     */
    public function isApproved(): bool
    {
        return $this->status_acc_pelatihan === 'ACC';
    }
}
