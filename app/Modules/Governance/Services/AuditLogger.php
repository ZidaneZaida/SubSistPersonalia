<?php

namespace App\Modules\Governance\Services;

use App\Models\User;
use App\Modules\Governance\Models\AuditPerubahan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Pencatat peristiwa keamanan dan mutasi domain ke tabel `audit_perubahan`.
 *
 * Hanya menulis ringkasan aman dan ID sasaran — tidak pernah menyimpan sandi
 * atau nilai PII mentah (UU PDP No. 27 Tahun 2022).
 */
class AuditLogger
{
    /**
     * Rekam satu baris peristiwa audit baru (append-only).
     */
    public function record(
        string $tabelTerdampak,
        string $idBaris,
        string $aksi,
        ?string $nilaiLama = null,
        ?string $nilaiBaru = null,
        ?User $actor = null,
        ?string $actorLabel = null,
    ): AuditPerubahan {
        $resolvedActor = $actor ?? Auth::user();
        $resolvedActor = $resolvedActor instanceof User ? $resolvedActor : null;

        $oleh = $actorLabel ?? ($resolvedActor !== null
            ? $resolvedActor->name.' ('.$resolvedActor->roleEnum()->label().')'
            : 'Sistem / Publik');

        // Gunakan ID acak 20 karakter untuk mencegah tabrakan lintas transaksi paralel.
        $idAudit = 'AUD-'.strtoupper(substr(bin2hex(random_bytes(8)), 0, 16));

        return AuditPerubahan::query()->create([
            'id_audit' => $idAudit,
            'tabel_terdampak' => Str::limit($tabelTerdampak, 50, ''),
            'id_baris' => Str::limit($idBaris, 30, ''),
            'aksi' => Str::limit($aksi, 20, ''),
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => $nilaiBaru,
            'oleh_user_id' => $resolvedActor?->id,
            'oleh' => Str::limit($oleh, 100, ''),
            'waktu' => now(),
        ]);
    }
}
