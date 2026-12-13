<?php

use App\Modules\Onboarding\Http\Controllers\ApplicationController;
use App\Modules\Onboarding\Http\Controllers\OnboardingScreenController;
use App\Modules\Onboarding\Http\Controllers\PublicPortalController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * Onboarding module routes (Event 1: Oprec, Lamaran, Seleksi, SK Penerimaan, Berkas Lengkap).
 *
 * Peran dibaca dari sesi terautentikasi, bukan dari URL.
 */

// Portal publik: tanpa autentikasi dan tanpa data pelamar lain (DESIGN.md 12.1).
Route::prefix('oprec')->name('oprec.')->group(function (): void {
    Route::get('/', [PublicPortalController::class, 'index'])->name('index');
    Route::get('/{lowongan}/lamar', [ApplicationController::class, 'create'])->name('form');
    Route::post('/{lowongan}/lamar', [ApplicationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('submit');
});

// Portal calon pegawai: hanya dapat dibuka lewat tautan bertanda tangan (Milestone M4).
Route::get('/calon-pegawai/berkas/{token}', [OnboardingScreenController::class, 'berkasLengkap'])
    ->middleware('signed')
    ->where('token', '[A-Za-z0-9\-_]+')
    ->name('calon-pegawai.berkas');
Route::post('/calon-pegawai/berkas/{token}', [OnboardingScreenController::class, 'storeBerkasLengkap'])
    ->middleware(['signed', 'throttle:5,1'])
    ->where('token', '[A-Za-z0-9\-_]+')
    ->name('calon-pegawai.berkas.store');

// Layar internal Onboarding dengan MFA wajib & batas peran sesuai DESIGN.md Bagian 4.2.
Route::middleware(['auth', 'mfa.verified'])->group(function (): void {
    Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
        Route::get('/onboarding/lowongan', [OnboardingScreenController::class, 'lowongan'])->name('onboarding.lowongan');
        Route::get('/onboarding/seleksi', [OnboardingScreenController::class, 'seleksi'])->name('onboarding.seleksi');
        Route::get('/onboarding/sk-penerimaan', [OnboardingScreenController::class, 'skPenerimaan'])->name('onboarding.sk-penerimaan');
        Route::get('/onboarding/verifikasi', [OnboardingScreenController::class, 'verifikasi'])->name('onboarding.verifikasi');
    });

    Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
        Route::get('/onboarding/laporan-seleksi', [OnboardingScreenController::class, 'laporanSeleksi'])->name('onboarding.laporan-seleksi');
    });
});
