<?php

namespace App\Modules\Governance\Http\Controllers\Auth;

use App\Models\User;
use App\Modules\Governance\Http\Requests\LoginRequest;
use App\Modules\Governance\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Layar masuk berbasis sesi (SCR-AUTH-01) melalui Email atau NIP.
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
     * Verifikasi kredensial Email/NIP dan catat peristiwa audit login.
     */
    public function store(LoginRequest $request, AuditLogger $audit): RedirectResponse
    {
        $identity = trim($request->string('identity')->toString());
        $password = $request->string('password')->toString();

        $user = User::query()
            ->where('email', $identity)
            ->orWhere('nip', $identity)
            ->first();

        $validPassword = $user !== null && Hash::check($password, $user->password);

        if ($user === null || ! $validPassword || ! $user->is_active) {
            // Rekam hanya prefix hash identitas agar log tidak membocorkan email/NIP gagal login.
            $identityDigest = substr(hash('sha256', strtolower($identity)), 0, 12);
            $reason = $user !== null && ! $user->is_active ? 'akun_nonaktif' : 'kredensial_salah';

            $audit->record(
                tabelTerdampak: 'users',
                idBaris: $user !== null ? (string) $user->id : 'unknown',
                aksi: 'LOGIN_FAILED',
                nilaiBaru: "{$reason}; digest:{$identityDigest}",
                actor: $user,
                actorLabel: 'Autentikasi Publik',
            );

            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Kredensial tidak cocok. Periksa kembali identitas dan kata sandi Anda.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();

        $audit->record(
            tabelTerdampak: 'users',
            idBaris: (string) $user->id,
            aksi: 'LOGIN_SUCCESS',
            nilaiBaru: 'role:'.$user->roleEnum()->value,
            actor: $user,
        );

        return redirect()->intended(route('beranda'));
    }

    /**
     * Akhiri sesi, bersihkan state autentikasi, dan catat ke log audit.
     */
    public function destroy(Request $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user instanceof User) {
            $audit->record(
                tabelTerdampak: 'users',
                idBaris: (string) $user->id,
                aksi: 'LOGOUT',
                actor: $user,
            );
        }

        return redirect()->route('landing');
    }
}
