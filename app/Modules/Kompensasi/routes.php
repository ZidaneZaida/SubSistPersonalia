<?php

use App\Modules\Governance\Support\Navigation;
use App\Modules\Kompensasi\Http\Controllers\CompensationController;
use Illuminate\Support\Facades\Route;

/*
 * Kompensasi module routes (Event 3: SK Jabatan, Golongan, Gaji Pokok, Draf Rekap, ACC & Distribusi).
 *
 * Rute tidak didaftarkan pada produksi sampai RBAC & Policy aktif (Milestone M2, M8–M9);
 * tanpa Policy, data nominal tidak boleh dapat diakses.
 */
if (! app()->isProduction()) {
    Route::prefix('kompensasi')->name('kompensasi.')->group(function (): void {
        Route::get('/referensi/{role?}', [CompensationController::class, 'referensi'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('referensi');

        Route::get('/gaji-pokok/{role?}', [CompensationController::class, 'gajiPokok'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('gaji-pokok');

        Route::post('/gaji-pokok/proses', [CompensationController::class, 'proses'])->name('gaji-pokok.proses');

        Route::get('/draf-rekap/{role?}', [CompensationController::class, 'drafRekap'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('draf-rekap');

        Route::get('/acc-rekap/{role?}', [CompensationController::class, 'acc'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'executive')->name('acc-rekap');

        Route::get('/distribusi/{role?}', [CompensationController::class, 'distribusi'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'payroll_staff')->name('distribusi');
    });
}
