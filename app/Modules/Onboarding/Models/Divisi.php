<?php

namespace App\Modules\Onboarding\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Master Divisi PT ABC (`divisi`).
 *
 * @property string $id_divisi
 * @property string $nama_divisi
 * @property string $kepala_divisi
 * @property string|null $keterangan
 */
#[Fillable(['id_divisi', 'nama_divisi', 'kepala_divisi', 'keterangan'])]
class Divisi extends Model
{
    protected $table = 'divisi';

    protected $primaryKey = 'id_divisi';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Daftar lowongan pada divisi ini.
     *
     * @return HasMany<LowonganOprec, $this>
     */
    public function lowongan(): HasMany
    {
        return $this->hasMany(LowonganOprec::class, 'id_divisi', 'id_divisi');
    }
}
