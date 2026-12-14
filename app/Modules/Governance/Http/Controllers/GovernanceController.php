<?php

namespace App\Modules\Governance\Http\Controllers;

use App\Models\User;
use App\Modules\Governance\Http\Requests\StoreUserRequest;
use App\Modules\Governance\Models\AuditPerubahan;
use App\Modules\Governance\Services\AuditLogger;
use App\Support\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Layar Governance: log audit immutable (SCR-GOV-01) dan manajemen akun RBAC (SCR-GOV-02).
 *
 * Pemisahan tugas (SoD): Admin Sistem tidak memiliki akses nominal gaji maupun hak ACC Pimpinan.
 */
class GovernanceController
{
    /**
     * SCR-GOV-01 — log audit & jejak akses sensitif (baca-saja, filter & paginasi server).
     */
    public function auditLog(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $filters = $this->extractAuditFilters($request);

        $logs = $this->filteredAuditQuery($filters)
            ->orderByDesc('waktu')
            ->paginate(25)
            ->withQueryString();

        $tableOptions = AuditPerubahan::query()
            ->select('tabel_terdampak')
            ->distinct()
            ->orderBy('tabel_terdampak')
            ->pluck('tabel_terdampak', 'tabel_terdampak')
            ->all();

        $actionOptions = AuditPerubahan::query()
            ->select('aksi')
            ->distinct()
            ->orderBy('aksi')
            ->pluck('aksi', 'aksi')
            ->all();

        return view('governance.audit-log', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'logs' => $logs,
            'filters' => $filters,
            'tableOptions' => $tableOptions,
            'actionOptions' => $actionOptions,
        ]);
    }

    /**
     * Ekspor hasil filter log audit ke CSV dan catat peristiwa ekspor pada log audit itu sendiri.
     */
    public function exportAuditLog(Request $request, AuditLogger $audit): StreamedResponse
    {
        $filters = $this->extractAuditFilters($request);

        $audit->record(
            tabelTerdampak: 'audit_perubahan',
            idBaris: 'EXPORT',
            aksi: 'AUDIT_EXPORTED',
            nilaiBaru: json_encode(array_filter($filters)) ?: 'all',
        );

        // shortcut: batas ekspor sinkron 5.000 baris, pindahkan ke queued job bila log tumbuh besar.
        $rows = $this->filteredAuditQuery($filters)
            ->orderByDesc('waktu')
            ->limit(5000)
            ->get();

        $filename = 'audit-log-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                return;
            }

            fputcsv($stream, ['ID Audit', 'Waktu', 'Oleh', 'Aksi', 'Tabel', 'ID Baris', 'Nilai Lama', 'Nilai Baru']);

            foreach ($rows as $row) {
                fputcsv($stream, [
                    $row->id_audit,
                    $row->waktu->format('Y-m-d H:i:s'),
                    $row->oleh,
                    $row->aksi,
                    $row->tabel_terdampak,
                    $row->id_baris,
                    $row->nilai_lama ?? '',
                    $row->nilai_baru ?? '',
                ]);
            }

            fclose($stream);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * SCR-GOV-02 — daftar akun pengguna dan formulir tambah akun RBAC.
     */
    public function users(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $search = trim($request->string('q')->toString());
        $filterRole = $request->string('role')->toString();
        $filterStatus = $request->string('status')->toString();

        $users = User::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.addcslashes($search, '%_').'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'ilike', $like)
                        ->orWhere('email', 'ilike', $like)
                        ->orWhere('nip', 'ilike', $like);
                });
            })
            ->when(in_array($filterRole, Role::values(), true), function (Builder $query) use ($filterRole): void {
                $query->where('role', $filterRole);
            })
            ->when($filterStatus === 'aktif', fn (Builder $query) => $query->where('is_active', true))
            ->when($filterStatus === 'nonaktif', fn (Builder $query) => $query->where('is_active', false))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $peranOptions = [];
        foreach (Role::cases() as $case) {
            $peranOptions[$case->value] = $case->label();
        }

        return view('governance.users', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'currentUserId' => $request->user()->id,
            'users' => $users,
            'peranOptions' => $peranOptions,
            'filters' => [
                'q' => $search,
                'role' => $filterRole,
                'status' => $filterStatus,
            ],
        ]);
    }

    /**
     * Buat akun pengguna baru dengan peran RBAC yang dipilih.
     */
    public function storeUser(
        StoreUserRequest $request,
        AuditLogger $audit,
    ): RedirectResponse {
        $validated = $request->validated();
        $targetRole = Role::from($validated['role']);
        $nip = isset($validated['nip']) && trim((string) $validated['nip']) !== ''
            ? trim((string) $validated['nip'])
            : null;

        $created = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $nip,
            'password' => Hash::make($validated['password']),
            'role' => $targetRole,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $audit->record(
            tabelTerdampak: 'users',
            idBaris: (string) $created->id,
            aksi: 'USER_CREATED',
            nilaiBaru: 'role:'.$targetRole->value.($nip !== null ? '; nip:'.$nip : ''),
        );

        return redirect()
            ->route('governance.pengguna')
            ->with('status', 'Akun '.$created->name.' ('.$targetRole->label().') berhasil dibuat.');
    }

    /**
     * Aktifkan atau nonaktifkan akun pengguna; admin dilarang menonaktifkan dirinya sendiri.
     */
    public function toggleActive(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()
                ->route('governance.pengguna')
                ->with('error', 'Admin Sistem tidak dapat menonaktifkan akun dirinya sendiri.');
        }

        $oldState = $user->is_active ? 'Aktif' : 'Nonaktif';
        $nextActive = ! $user->is_active;
        $newState = $nextActive ? 'Aktif' : 'Nonaktif';

        $user->forceFill(['is_active' => $nextActive])->save();

        $audit->record(
            tabelTerdampak: 'users',
            idBaris: (string) $user->id,
            aksi: $nextActive ? 'USER_ACTIVATED' : 'USER_DEACTIVATED',
            nilaiLama: $oldState,
            nilaiBaru: $newState,
        );

        return redirect()
            ->route('governance.pengguna')
            ->with('status', 'Status akun '.$user->name.' diubah menjadi '.$newState.'.');
    }

    /**
     * Ambil parameter filter log audit secara aman.
     *
     * @return array{tabel: string, aksi: string, dari: string, sampai: string}
     */
    private function extractAuditFilters(Request $request): array
    {
        return [
            'tabel' => trim($request->string('tabel')->toString()),
            'aksi' => trim($request->string('aksi')->toString()),
            'dari' => trim($request->string('dari')->toString()),
            'sampai' => trim($request->string('sampai')->toString()),
        ];
    }

    /**
     * Bangun query terfilter pada `audit_perubahan`.
     *
     * @param  array{tabel: string, aksi: string, dari: string, sampai: string}  $filters
     * @return Builder<AuditPerubahan>
     */
    private function filteredAuditQuery(array $filters): Builder
    {
        return AuditPerubahan::query()
            ->when($filters['tabel'] !== '', fn (Builder $query) => $query->where('tabel_terdampak', $filters['tabel']))
            ->when($filters['aksi'] !== '', fn (Builder $query) => $query->where('aksi', $filters['aksi']))
            ->when($filters['dari'] !== '', fn (Builder $query) => $query->whereDate('waktu', '>=', $filters['dari']))
            ->when($filters['sampai'] !== '', fn (Builder $query) => $query->whereDate('waktu', '<=', $filters['sampai']));
    }
}
