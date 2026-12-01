<?php

use App\Http\Controllers\DevController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
 * Rute aplikasi tingkat atas. Rute per modul didaftarkan oleh masing-masing
 * ModuleServiceProvider (Governance, Onboarding, PegawaiPsdm, Kompensasi).
 */

/**
 * Halaman utama publik: titik masuk sebelum layar masuk (SCR-AUTH-01).
 */
Route::get('/', LandingController::class)->name('landing');

/*
 * Alat bantu pengembangan. Hanya tersedia di lingkungan lokal/pengujian
 * agar tidak pernah terekspos pada server produksi PT ABC.
 */
if (app()->environment(['local', 'testing'])) {
    Route::view('/_styleguide', 'styleguide')->name('styleguide');

    Route::get('/_dev/screens', [DevController::class, 'screens'])->name('dev.screens');
    Route::post('/_dev/masuk-sebagai/{role}', [DevController::class, 'loginAs'])->name('dev.login-as');
}
