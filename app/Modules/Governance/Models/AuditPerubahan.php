<?php

namespace App\Modules\Governance\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Catatan log audit append-only pada tabel `audit_perubahan`.
 *
 * Model memblokir operasi update dan delete pada level aplikasi untuk
 * menegakkan sifat immutable log audit (UU PDP No. 27/2022 & PRD-v2 §3.2).
 *
 * @property string $id_audit
 * @property string $tabel_terdampak
 * @property string $id_baris
 * @property string $aksi
 * @property string|null $nilai_lama
 * @property string|null $nilai_baru
 * @property int|null $oleh_user_id
 * @property string $oleh
 * @property Carbon $waktu
 */
#[Fillable([
    'id_audit',
    'tabel_terdampak',
    'id_baris',
    'aksi',
    'nilai_lama',
    'nilai_baru',
    'oleh_user_id',
    'oleh',
    'waktu',
])]
class AuditPerubahan extends Model
{
    protected $table = 'audit_perubahan';

    protected $primaryKey = 'id_audit';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * Definisi cast kolom model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    /**
     * Tolak setiap operasi ubah atau hapus agar jejak audit tetap immutable.
     */
    protected static function booted(): void
    {
        static::updating(static function (): never {
            throw new LogicException('Log audit bersifat append-only dan tidak dapat diubah.');
        });

        static::deleting(static function (): never {
            throw new LogicException('Log audit bersifat append-only dan tidak dapat dihapus.');
        });
    }

    /**
     * Aktor internal yang memicu peristiwa audit (bila ada).
     *
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'oleh_user_id');
    }
}
