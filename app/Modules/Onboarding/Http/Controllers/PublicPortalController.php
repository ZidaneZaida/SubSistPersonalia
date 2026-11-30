<?php

namespace App\Modules\Onboarding\Http\Controllers;

use App\Modules\Onboarding\Support\DemoData;
use Illuminate\View\View;

/**
 * Portal Oprec publik (SCR-ONB-01).
 *
 * Berisi daftar lowongan aktif tanpa data pelamar; dapat diakses
 * tanpa autentikasi sesuai DESIGN.md Bagian 12.1.
 */
class PublicPortalController
{
    /**
     * Tampilkan daftar lowongan aktif.
     */
    public function index(): View
    {
        return view('oprec.portal', [
            'lowongan' => DemoData::lowongan(),
        ]);
    }
}
