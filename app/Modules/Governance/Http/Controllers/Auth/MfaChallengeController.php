<?php

namespace App\Modules\Governance\Http\Controllers\Auth;

use App\Modules\Governance\Http\Requests\VerifyMfaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

/**
 * Tantangan autentikasi dua faktor TOTP (SCR-AUTH-02).
 *
 * Kode diverifikasi dengan `pragmarx/google2fa`; rahasia tersimpan
 * terenkripsi pada kolom `users.mfa_secret` dan tidak pernah dicatat ke log.
 */
class MfaChallengeController
{
    /**
     * Tampilkan formulir kode TOTP; hanya untuk sesi yang sudah lolos kata sandi.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        if (! $user->requiresMfa()) {
            return redirect()->route('beranda');
        }

        if ($request->session()->get('mfa_verified', false)) {
            return redirect()->route('beranda');
        }

        $google2fa = new Google2FA;
        $secret = $user->mfa_secret;

        return view('auth.mfa', [
            'roleLabel' => $user->roleEnum()->label(),
            // Panel bantu khusus local/testing: kode TOTP saat ini untuk pengujian tanpa perangkat.
            'devOtp' => app()->environment(['local', 'testing']) && $secret
                ? $google2fa->getCurrentOtp($secret)
                : null,
            'devSecret' => app()->environment(['local', 'testing']) ? $secret : null,
        ]);
    }

    /**
     * Verifikasi kode 6 digit dan tandai sesi sebagai terverifikasi MFA.
     */
    public function store(VerifyMfaRequest $request, Google2FA $google2fa): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        $secret = $user->mfa_secret;

        if (! $secret || ! $google2fa->verifyKey($secret, $request->string('code')->toString(), 1)) {
            return back()->withErrors([
                'code' => 'Kode verifikasi tidak valid. Periksa kembali kode pada aplikasi autentikator Anda.',
            ]);
        }

        $request->session()->put('mfa_verified', true);

        return redirect()->intended(route('beranda'));
    }
}
