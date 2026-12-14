<?php

use App\Modules\Onboarding\Http\Controllers\ApplicationController;
use App\Modules\Onboarding\Http\Controllers\OnboardingScreenController;
use App\Modules\Onboarding\Http\Controllers\PublicPortalController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * Onboarding module routes (Event 1: Oprec, Lamaran, Seleksi, ACC Pimpinan,
 * SK PDF Digital Ber-QR, Berkas Lengkap Signed URL, & Penetapan NIP).
 */

// Portal publik: tanpa autentikasi dan tanpa data pelamar lain (DESIGN.md 12.1).
Route::prefix('oprec')->name('oprec.')->group(function (): void {
    Route::get('/', [PublicPortalController::class, 'index'])->name('index');
    Route::get('/{lowongan}/lamar', [ApplicationController::class, 'create'])->name('form');
    Route::post('/{lowongan}/lamar', [ApplicationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('submit');
});

// Verifikasi publik QR SK Penerimaan tanpa membocorkan PII sensitif.
Route::get('/verifikasi-dokumen/{hash}', [OnboardingScreenController::class, 'verifyDocument'])
    ->where('hash', '[a-f0-9]{64}')
    ->name('dokumen.verifikasi');

// Portal calon pegawai: hanya dapat dibuka lewat tautan bertanda tangan.
Route::get('/calon-pegawai/berkas/{token}', [OnboardingScreenController::class, 'berkasLengkap'])
    ->middleware('signed')
    ->where('token', '[A-Za-z0-9\-_]+')
    ->name('calon-pegawai.berkas');
Route::post('/calon-pegawai/berkas/{token}', [OnboardingScreenController::class, 'storeBerkasLengkap'])
    ->middleware(['signed', 'throttle:5,1'])
    ->where('token', '[A-Za-z0-9\-_]+')
    ->name('calon-pegawai.berkas.store');

// Layar internal Onboarding dengan batas peran + anti-IDOR Policy.
Route::middleware('auth')->group(function (): void {
    Route::get('/onboarding/berkas/{pelamar}/{jenis}', [OnboardingScreenController::class, 'downloadBerkas'])
        ->where('jenis', 'cv|lamaran|lengkap')
        ->name('onboarding.berkas.download');

    Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
        Route::get('/onboarding/lowongan', [OnboardingScreenController::class, 'lowongan'])->name('onboarding.lowongan');
        Route::post('/onboarding/lowongan', [OnboardingScreenController::class, 'storeLowongan'])->name('onboarding.lowongan.store');
        Route::patch('/onboarding/lowongan/{lowongan}', [OnboardingScreenController::class, 'updateLowongan'])->name('onboarding.lowongan.update');
        Route::patch('/onboarding/lowongan/{lowongan}/status', [OnboardingScreenController::class, 'toggleLowonganStatus'])->name('onboarding.lowongan.toggle-status');

        Route::get('/onboarding/seleksi', [OnboardingScreenController::class, 'seleksi'])->name('onboarding.seleksi');
        Route::patch('/onboarding/seleksi/{pelamar}/administrasi', [OnboardingScreenController::class, 'updateAdministrasi'])->name('onboarding.seleksi.administrasi');
        Route::patch('/onboarding/seleksi/{pelamar}', [OnboardingScreenController::class, 'updateSeleksi'])->name('onboarding.seleksi.nilai');

        Route::get('/onboarding/sk-penerimaan', [OnboardingScreenController::class, 'skPenerimaan'])->name('onboarding.sk-penerimaan');
        Route::post('/onboarding/sk-penerimaan/{pelamar}/terbitkan', [OnboardingScreenController::class, 'terbitkanSk'])->name('onboarding.sk-penerimaan.terbitkan');
        Route::get('/onboarding/sk-penerimaan/{pelamar}/pdf', [OnboardingScreenController::class, 'downloadSkPdf'])->name('onboarding.sk-penerimaan.pdf');

        Route::get('/onboarding/verifikasi', [OnboardingScreenController::class, 'verifikasi'])->name('onboarding.verifikasi');
        Route::post('/onboarding/verifikasi/{pelamar}/terbitkan-nip', [OnboardingScreenController::class, 'terbitkanNip'])->name('onboarding.verifikasi.terbitkan-nip');
    });

    Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
        Route::get('/onboarding/laporan-seleksi', [OnboardingScreenController::class, 'laporanSeleksi'])->name('onboarding.laporan-seleksi');
        Route::get('/onboarding/laporan-seleksi/{lowongan}/pdf', [OnboardingScreenController::class, 'downloadLaporanSeleksiPdf'])->name('onboarding.laporan-seleksi.pdf');
    });

    Route::middleware('role:'.Role::Executive->value)->group(function (): void {
        Route::post('/onboarding/laporan-seleksi/{pelamar}/acc', [OnboardingScreenController::class, 'accSeleksi'])->name('onboarding.laporan-seleksi.acc');
        Route::post('/onboarding/laporan-seleksi/{pelamar}/tolak', [OnboardingScreenController::class, 'tolakSeleksi'])->name('onboarding.laporan-seleksi.tolak');
    });
});
