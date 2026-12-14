<?php

use App\Modules\Kompensasi\Http\Controllers\CompensationController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * Kompensasi module routes (Event 3: Referensi SK Jabatan & Skala Golongan,
 * Gaji Pokok 1 Bulan, Draf Rekap, ACC/Tolak Pimpinan, & Distribusi PDF/CSV dengan Guard U-25).
 */
Route::middleware('auth')->group(function (): void {
    Route::prefix('kompensasi')->name('kompensasi.')->group(function (): void {
        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/referensi', [CompensationController::class, 'referensi'])->name('referensi');
        });

        Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
            Route::post('/referensi/golongan', [CompensationController::class, 'storeGolongan'])->name('referensi.golongan.store');
            Route::post('/referensi/jabatan', [CompensationController::class, 'storeJabatan'])->name('referensi.jabatan.store');

            Route::get('/gaji-pokok', [CompensationController::class, 'gajiPokok'])->name('gaji-pokok');
            Route::get('/gaji-pokok/pdf', [CompensationController::class, 'downloadGajiPokokPdf'])->name('gaji-pokok.pdf');
            Route::post('/gaji-pokok/proses', [CompensationController::class, 'proses'])
                ->middleware('throttle:10,1')
                ->name('gaji-pokok.proses');

            Route::get('/draf-rekap', [CompensationController::class, 'drafRekap'])->name('draf-rekap');
            Route::post('/draf-rekap/{rekap}/ajukan', [CompensationController::class, 'ajukanDraf'])
                ->middleware('throttle:10,1')
                ->name('draf-rekap.ajukan');
        });

        Route::middleware('role:'.Role::Executive->value)->group(function (): void {
            Route::get('/acc-rekap', [CompensationController::class, 'acc'])->name('acc-rekap');
            Route::post('/acc-rekap/{rekap}/sahkan', [CompensationController::class, 'sahkanRekap'])
                ->middleware('throttle:10,1')
                ->name('acc-rekap.sahkan');
            Route::post('/acc-rekap/{rekap}/tolak', [CompensationController::class, 'tolakRekap'])
                ->middleware('throttle:10,1')
                ->name('acc-rekap.tolak');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::PayrollStaff->value)->group(function (): void {
            Route::get('/distribusi', [CompensationController::class, 'distribusi'])->name('distribusi');
            Route::get('/distribusi/{rekap}/pdf', [CompensationController::class, 'downloadPdf'])->name('distribusi.pdf');
            Route::get('/distribusi/{rekap}/csv', [CompensationController::class, 'downloadCsv'])->name('distribusi.csv');
            Route::post('/distribusi/{rekap}/arsipkan', [CompensationController::class, 'arsipkan'])
                ->middleware('throttle:10,1')
                ->name('distribusi.arsipkan');
        });
    });
});
