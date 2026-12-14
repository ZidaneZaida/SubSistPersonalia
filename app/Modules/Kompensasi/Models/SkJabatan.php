<?php

namespace App\Modules\Kompensasi\Models;

use App\Modules\Onboarding\Models\Divisi;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Master SK Jabatan dan tunjangan jabatan (`sk_jabatan`).
 *
 * @property string $id_jabatan
 * @property string $id_divisi
 * @property string $no_sk_jabatan
 * @property string $nama_jabatan
 * @property string $nominal_tunjangan_jabatan
 * @property Carbon $tgl_berlaku
 */
#[Fillable([
    'id_jabatan',
    'id_divisi',
    'no_sk_jabatan',
    'nama_jabatan',
    'nominal_tunjangan_jabatan',
    'tgl_berlaku',
])]
class SkJabatan extends Model
{
    protected $table = 'sk_jabatan';

    protected $primaryKey = 'id_jabatan';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Definisi cast tanggal berlaku SK jabatan.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_berlaku' => 'date',
        ];
    }

    /**
     * Divisi terkait SK jabatan.
     *
     * @return BelongsTo<Divisi, $this>
     */
    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id_divisi');
    }
}
