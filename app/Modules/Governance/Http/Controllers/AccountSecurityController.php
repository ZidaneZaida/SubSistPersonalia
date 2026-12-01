<?php

namespace App\Modules\Governance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Keamanan akun & pengaturan MFA milik sendiri (SCR-AUTH-03).
 *
 * Selalu menampilkan data akun yang sedang masuk; daftar sesi aktif
 * masih berupa contoh sampai pembacaan tabel `sessions` pada Milestone M10.
 */
class AccountSecurityController
{
    /**
     * Render halaman keamanan akun untuk pengguna yang sedang masuk.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $role = $user->roleEnum();

        return view('account.security', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'mfaEnabled' => $user->mfa_secret !== null,
            'mfaVerified' => (bool) $request->session()->get('mfa_verified', false),
        ]);
    }
}
