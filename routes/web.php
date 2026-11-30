<?php

use Illuminate\Support\Facades\Route;

/*
 * Rute aplikasi tingkat atas. Rute per modul didaftarkan oleh masing-masing
 * ModuleServiceProvider (Governance, Onboarding, PegawaiPsdm, Kompensasi).
 */

/**
 * Halaman akar belum memiliki konten; arahkan ke layar masuk (SCR-AUTH-01).
 */
Route::get('/', fn () => redirect()->route('login'));

/*
 * Gaya komponen internal. Hanya tersedia di lingkungan lokal/pengujian
 * agar tidak pernah terekspos pada server produksi PT ABC.
 */
if (app()->environment(['local', 'testing'])) {
    Route::view('/_styleguide', 'styleguide')->name('styleguide');
}
