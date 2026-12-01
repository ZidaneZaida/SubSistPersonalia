<?php

namespace App\Modules\Governance\Http\Middleware;

use App\Support\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses rute berdasarkan peran RBAC (DESIGN.md Bagian 2.2, NFR-02).
 *
 * Dipakai sebagai `role:hr_staff,executive`. Peran tidak pernah dibaca dari URL,
 * sehingga menebak path tidak dapat menembus batas kewenangan.
 */
class EnsureRole
{
    /**
     * Tolak pengguna yang perannya tidak termasuk daftar yang diizinkan.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        $actual = $user->roleEnum()->value;

        if (! in_array($actual, $roles, true)) {
            abort(403, 'Peran '.Role::fromValue($actual)?->label().' tidak memiliki kewenangan untuk halaman ini.');
        }

        return $next($request);
    }
}
