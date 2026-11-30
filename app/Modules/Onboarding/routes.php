<?php

use App\Modules\Governance\Support\Navigation;
use App\Modules\Onboarding\Http\Controllers\ApplicationController;
use App\Modules\Onboarding\Http\Controllers\OnboardingScreenController;
use App\Modules\Onboarding\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

/*
 * Onboarding module routes (Event 1: Oprec, Lamaran, Seleksi, SK Penerimaan, Berkas Lengkap).
 */

// Portal publik: tanpa autentikasi dan tanpa data pelamar lain (DESIGN.md 12.1).
Route::prefix('oprec')->name('oprec.')->group(function (): void {
    Route::get('/', [PublicPortalController::class, 'index'])->name('index');
    Route::get('/{lowongan}/lamar', [ApplicationController::class, 'create'])->name('form');
    Route::post('/{lowongan}/lamar', [ApplicationController::class, 'store'])->name('submit');
});

// Portal calon pegawai: hanya dapat dibuka lewat tautan bertanda tangan (Milestone M4).
Route::get('/calon-pegawai/berkas/{token}', [OnboardingScreenController::class, 'berkasLengkap'])
    ->middleware('signed')
    ->where('token', '[A-Za-z0-9\-_]+')
    ->name('calon-pegawai.berkas');

/*
 * Layar internal: pratinjau tanpa RBAC sampai Milestone M2–M5.
 * Tidak didaftarkan pada produksi agar tidak ada data terekspos tanpa Policy.
 */
if (! app()->isProduction()) {
    Route::get('/onboarding/lowongan/{role?}', [OnboardingScreenController::class, 'lowongan'])
        ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('onboarding.lowongan');

    Route::get('/onboarding/seleksi/{role?}', [OnboardingScreenController::class, 'seleksi'])
        ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('onboarding.seleksi');

    Route::get('/onboarding/laporan-seleksi/{role?}', [OnboardingScreenController::class, 'laporanSeleksi'])
        ->whereIn('role', Navigation::ROLES)->defaults('role', 'executive')->name('onboarding.laporan-seleksi');

    Route::get('/onboarding/sk-penerimaan/{role?}', [OnboardingScreenController::class, 'skPenerimaan'])
        ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('onboarding.sk-penerimaan');

    Route::get('/onboarding/verifikasi/{role?}', [OnboardingScreenController::class, 'verifikasi'])
        ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('onboarding.verifikasi');
}
