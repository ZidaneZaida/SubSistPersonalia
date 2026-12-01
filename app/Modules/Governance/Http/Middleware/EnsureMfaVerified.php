<?php

namespace App\Modules\Governance\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mewajibkan tantangan MFA selesai sebelum mengakses layar domain (NFR-02).
 *
 * Peran berisiko tinggi (HRD, Pimpinan, Penggajian, Admin) harus melewati
 * `POST /mfa/challenge` lebih dulu; sesi lain dipaksa kembali ke tantangan,
 * bukan sekadar diberi pesan galat.
 */
class EnsureMfaVerified
{
    /**
     * Alihkan ke tantangan MFA bila sesi belum terverifikasi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        if (! $user->requiresMfa()) {
            return $next($request);
        }

        if (! $request->session()->get('mfa_verified', false)) {
            return redirect()->route('mfa.challenge');
        }

        return $next($request);
    }
}
