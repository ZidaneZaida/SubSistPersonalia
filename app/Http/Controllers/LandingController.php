<?php

namespace App\Http\Controllers;

use App\Modules\Onboarding\Support\DemoData;
use Illuminate\View\View;

/**
 * Halaman utama publik (landing page).
 *
 * Menampilkan ringkasan peran sistem dan alur tiga event ASI tanpa
 * membocorkan angka internal, nominal gaji, atau data pegawai.
 */
class LandingController extends Controller
{
    /**
     * Render landing page beserta tautan masuk dan portal Oprec.
     */
    public function __invoke(): View
    {
        return view('landing.index', [
            'lowonganAktif' => count(DemoData::lowongan()),
        ]);
    }
}
