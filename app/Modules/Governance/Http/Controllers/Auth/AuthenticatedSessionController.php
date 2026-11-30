<?php

namespace App\Modules\Governance\Http\Controllers\Auth;

use App\Modules\Governance\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Layar masuk berbasis sesi (SCR-AUTH-01).
 *
 * Sprint FE-1 hanya memvalidasi input; verifikasi kredensial, regenerasi
 * session ID, dan rate limiting dipasang pada Milestone M2.
 */
class AuthenticatedSessionController
{
    /**
     * Tampilkan formulir masuk.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Validasi kredensial lalu arahkan ke tantangan MFA.
     *
     * Sengaja tidak melakukan Auth::attempt: autentikasi sesi sesungguhnya
     * baru aktif pada Milestone M2 sehingga belum ada sesi palsu di sini.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->validated();

        return redirect()
            ->route('mfa.challenge')
            ->with('status', 'Kredensial diterima. Lanjutkan verifikasi MFA.');
    }
}
