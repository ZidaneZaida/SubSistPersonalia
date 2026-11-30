<?php

namespace App\Modules\Governance\Http\Controllers;

use App\Modules\Governance\Support\Navigation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Beranda operasional adaptif peran (SCR-CORE-01).
 *
 * Seluruh angka pada sprint FE-1 adalah data demo bertanda [CONTOH FIKTIF]
 * (PRD Bagian 9.4) sampai modul domain terhubung pada M3–M9.
 */
class RoleHomeController
{
    /**
     * Render beranda sesuai peran pada parameter rute.
     */
    public function __invoke(Request $request, string $role = 'hr_staff'): View
    {
        return view('dashboard.beranda', [
            'role' => $role,
            'roleLabel' => Navigation::label($role),
        ]);
    }
}
