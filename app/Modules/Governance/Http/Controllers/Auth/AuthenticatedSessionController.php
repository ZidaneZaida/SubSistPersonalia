<?php

namespace App\Modules\Governance\Http\Controllers\Auth;

use App\Modules\Governance\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Layar masuk berbasis sesi (SCR-AUTH-01).
 *
 * Verifikasi kredensial memakai guard `web`; pesan gagal selalu generik
 * agar tidak membocorkan keberadaan akun (OWASP ASVS 5.0 L2, prinsip P-06).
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
     * Verifikasi kredensial lalu arahkan ke MFA atau beranda sesuai peran.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => $request->string('identity')->toString(),
            'password' => $request->string('password')->toString(),
        ];

        $authenticated = Auth::attempt($credentials, $request->boolean('remember'));

        if (! $authenticated) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Kredensial tidak cocok. Periksa kembali identitas dan kata sandi Anda.']);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Kredensial tidak cocok. Periksa kembali identitas dan kata sandi Anda.']);
        }

        $request->session()->regenerate();
        $request->session()->forget('mfa_verified');

        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(
            $user->requiresMfa() ? route('mfa.challenge') : route('beranda'),
        );
    }

    /**
     * Akhiri sesi dan bersihkan state autentikasi.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
