<?php

namespace App\Modules\Governance\Http\Controllers\Auth;

use App\Modules\Governance\Http\Requests\VerifyMfaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Tantangan autentikasi dua faktor (SCR-AUTH-02).
 *
 * Sprint FE-1 memvalidasi format kode; verifikasi TOTP dengan
 * pragmarx/google2fa serta pembatasan percobaan dipasang pada Milestone M2.
 */
class MfaChallengeController
{
    /**
     * Tampilkan formulir kode TOTP.
     */
    public function create(): View
    {
        return view('auth.mfa');
    }

    /**
     * Validasi format kode 6 digit.
     *
     * Belum ada sesi terautentikasi, sehingga pengguna dikembalikan ke
     * formulir dengan pesan status, bukan diarahkan ke beranda.
     */
    public function store(VerifyMfaRequest $request): RedirectResponse
    {
        $request->validated();

        return redirect()
            ->route('mfa.challenge')
            ->with('status', 'Format kode valid. Verifikasi TOTP aktif pada Milestone M2.');
    }
}
