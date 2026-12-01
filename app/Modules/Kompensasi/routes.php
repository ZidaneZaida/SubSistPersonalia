<?php

use App\Modules\Kompensasi\Http\Controllers\CompensationController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * Kompensasi module routes (Event 3: SK Jabatan, Golongan, Gaji Pokok, Draf Rekap, ACC & Distribusi).
 *
 * Guard U-25 ditegakkan di server: Bagian Penggajian tidak memiliki rute
 * menuju layar draf/perhitungan, sehingga tidak dapat membukanya lewat URL.
 */
Route::middleware(['auth', 'mfa.verified'])->group(function (): void {
    Route::prefix('kompensasi')->name('kompensasi.')->group(function (): void {
        Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
            Route::get('/referensi', [CompensationController::class, 'referensi'])->name('referensi');
            Route::get('/gaji-pokok', [CompensationController::class, 'gajiPokok'])->name('gaji-pokok');
            Route::post('/gaji-pokok/proses', [CompensationController::class, 'proses'])
                ->middleware('throttle:10,1')
                ->name('gaji-pokok.proses');
            Route::get('/draf-rekap', [CompensationController::class, 'drafRekap'])->name('draf-rekap');
        });

        Route::middleware('role:'.Role::Executive->value)->group(function (): void {
            Route::get('/acc-rekap', [CompensationController::class, 'acc'])->name('acc-rekap');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::PayrollStaff->value)->group(function (): void {
            Route::get('/distribusi', [CompensationController::class, 'distribusi'])->name('distribusi');
        });
    });
});
