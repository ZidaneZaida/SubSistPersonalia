<?php

namespace App\Modules\Governance\Http\Controllers;

use App\Modules\Governance\Support\AuditDemoData;
use App\Modules\Governance\Support\Navigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Layar Governance: log audit immutable (SCR-GOV-01) dan manajemen akun RBAC (SCR-GOV-02).
 *
 * Admin Sistem tidak memiliki akses nominal gaji maupun hak ACC (pemisahan tugas SoD).
 * Penulisan log sesungguhnya dan tabel `users`/`roles` aktif pada Milestone M10.
 */
class GovernanceController
{
    /**
     * SCR-GOV-01 — log audit & jejak akses PII (baca-saja).
     */
    public function auditLog(string $role = 'sys_admin'): View
    {
        return view('governance.audit-log', [
            'role' => $role,
            'roleLabel' => Navigation::label($role),
            'events' => AuditDemoData::events(),
            'columns' => AuditDemoData::columns(),
        ]);
    }

    /**
     * SCR-GOV-02 — manajemen akun internal & hak akses peran (RBAC).
     */
    public function users(string $role = 'sys_admin'): View
    {
        return view('governance.users', [
            'role' => $role,
            'roleLabel' => Navigation::label($role),
            'akun' => AuditDemoData::akun(),
            'peranOptions' => AuditDemoData::peranOptions(),
        ]);
    }

    /**
     * Validasi penambahan akun internal tanpa membuat kredensial sungguhan.
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $request->validate([
            'nip' => ['required', 'digits:7'],
            'peran' => ['required', 'string', 'in:'.implode(',', array_keys(AuditDemoData::peranOptions()))],
        ], [
            'nip.required' => 'NIP pegawai wajib diisi.',
            'nip.digits' => 'NIP harus terdiri dari 7 digit angka.',
            'peran.required' => 'Peran RBAC wajib dipilih.',
            'peran.in' => 'Peran yang dipilih tidak dikenal sistem.',
        ]);

        return redirect()
            ->route('governance.pengguna', ['role' => $request->input('role', 'sys_admin')])
            ->with('status', 'Permintaan penambahan akun tercatat. Aktivasi akun & MFA berjalan pada Milestone M10.');
    }
}
