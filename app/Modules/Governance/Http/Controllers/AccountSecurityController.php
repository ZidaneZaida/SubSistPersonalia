<?php

namespace App\Modules\Governance\Http\Controllers;

use App\Modules\Governance\Support\Navigation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Keamanan akun & pengaturan MFA milik sendiri (SCR-AUTH-03).
 *
 * Daftar sesi aktif masih berupa data demo; pembacaan tabel `sessions`
 * dan rotasi kode pemulihan diimplementasikan pada Milestone M2.
 */
class AccountSecurityController
{
    /**
     * Render halaman keamanan akun untuk peran pada parameter rute.
     */
    public function __invoke(Request $request, string $role = 'hr_staff'): View
    {
        return view('account.security', [
            'role' => $role,
            'roleLabel' => Navigation::label($role),
        ]);
    }
}
