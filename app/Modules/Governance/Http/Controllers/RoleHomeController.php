<?php

namespace App\Modules\Governance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Beranda operasional adaptif peran (SCR-CORE-01).
 *
 * Peran dibaca dari sesi terautentikasi, bukan dari URL. Seluruh angka pada
 * tahap ini adalah data demo bertanda [CONTOH FIKTIF] (PRD Bagian 9.4)
 * sampai modul domain terhubung pada M3–M9.
 */
class RoleHomeController
{
    /**
     * Render beranda sesuai peran pengguna yang sedang masuk.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $role = $user->roleEnum();

        return view('dashboard.beranda', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'userName' => $user->name,
        ]);
    }
}
