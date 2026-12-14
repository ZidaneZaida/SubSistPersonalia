<?php

namespace App\Modules\Governance\Http\Controllers;

use App\Modules\Governance\Http\Requests\UpdatePasswordRequest;
use App\Modules\Governance\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Keamanan akun dan ubah kata sandi mandiri (SCR-AUTH-03).
 *
 * Seluruh operasi hanya memengaruhi akun pengguna yang sedang masuk (anti-IDOR).
 */
class AccountSecurityController
{
    /**
     * Render halaman keamanan akun beserta ringkasan identitas akun.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $role = $user->roleEnum();

        return view('account.security', [
            'user' => $user,
            'role' => $role->value,
            'roleLabel' => $role->label(),
        ]);
    }

    /**
     * Perbarui kata sandi pengguna yang sedang masuk dan catat ke log audit.
     */
    public function updatePassword(UpdatePasswordRequest $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        $user->forceFill([
            'password' => Hash::make($request->string('password')->toString()),
        ])->save();

        $audit->record(
            tabelTerdampak: 'users',
            idBaris: (string) $user->id,
            aksi: 'PASSWORD_CHANGED',
            actor: $user,
        );

        return redirect()
            ->route('akun.keamanan')
            ->with('status', 'Kata sandi akun berhasil diperbarui.');
    }
}
