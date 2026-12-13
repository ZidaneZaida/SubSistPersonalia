<?php

use App\Modules\PegawaiPsdm\Http\Controllers\EmployeeController;
use App\Modules\PegawaiPsdm\Http\Controllers\TrainingController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * PegawaiPsdm module routes (Buku Induk Pegawai & Event 2: Pelatihan, Surat Tugas, Sertifikat).
 *
 * Peran dibaca dari sesi terautentikasi; kolom gaji tidak pernah dirender modul ini.
 */
Route::middleware(['auth', 'mfa.verified'])->group(function (): void {
    Route::prefix('pegawai')->name('pegawai.')->group(function (): void {
        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/buku-induk', [EmployeeController::class, 'index'])->name('buku-induk');
            Route::get('/{nip}/profil', [EmployeeController::class, 'show'])
                ->where('nip', '[0-9]{7}')
                ->name('profil');
        });
    });

    Route::prefix('psdm')->name('psdm.')->group(function (): void {
        Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
            Route::get('/pelatihan', [TrainingController::class, 'usulan'])->name('pelatihan');
            Route::post('/pelatihan', [TrainingController::class, 'storeUsulan'])
                ->middleware('throttle:10,1')
                ->name('pelatihan.store');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/acc-pelatihan', [TrainingController::class, 'acc'])->name('acc-pelatihan');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::Employee->value)->group(function (): void {
            Route::get('/surat-tugas', [TrainingController::class, 'suratTugas'])->name('surat-tugas');
            Route::get('/arsip-sertifikat', [TrainingController::class, 'arsip'])->name('arsip-sertifikat');
            Route::post('/arsip-sertifikat', [TrainingController::class, 'storeArsip'])
                ->middleware('throttle:10,1')
                ->name('arsip-sertifikat.store');
        });
    });
});
