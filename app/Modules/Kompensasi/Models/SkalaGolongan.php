<?php

namespace App\Modules\Kompensasi\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Referensi skala golongan gaji pokok (`skala_golongan`).
 *
 * @property string $kode_golongan
 * @property string $pendidikan_acuan
 * @property string $gaji_pokok_golongan
 */
#[Fillable([
    'kode_golongan',
    'pendidikan_acuan',
    'gaji_pokok_golongan',
])]
class SkalaGolongan extends Model
{
    protected $table = 'skala_golongan';

    protected $primaryKey = 'kode_golongan';

    public $incrementing = false;

    protected $keyType = 'string';
}
