<?php

namespace App\Modules\Onboarding\Http\Controllers;

use App\Modules\Onboarding\Models\LowonganOprec;
use Illuminate\View\View;

/**
 * Portal Oprec publik (SCR-ONB-01).
 *
 * Hanya menayangkan lowongan berstatus Buka dan masih dalam rentang tanggal,
 * tanpa membocorkan data pelamar atau statistik internal.
 */
class PublicPortalController
{
    /**
     * Tampilkan daftar lowongan aktif pada portal publik.
     */
    public function index(): View
    {
        $lowongan = LowonganOprec::query()
            ->with('divisi')
            ->terbuka()
            ->orderByDesc('tgl_buka_oprec')
            ->get();

        return view('oprec.portal', [
            'lowongan' => $lowongan,
        ]);
    }
}
