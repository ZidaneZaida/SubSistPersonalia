<?php

namespace App\Http\Controllers;

use App\Modules\Onboarding\Models\LowonganOprec;
use Illuminate\Support\Facades\Schema;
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
     * Render landing page beserta tautan masuk dan jumlah lowongan Oprec terbuka.
     */
    public function __invoke(): View
    {
        $lowonganAktif = Schema::hasTable('lowongan_oprec')
            ? LowonganOprec::query()->terbuka()->count()
            : 0;

        return view('landing.index', [
            'lowonganAktif' => $lowonganAktif,
        ]);
    }
}
