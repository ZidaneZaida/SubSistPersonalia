<?php

use App\Modules\Governance\Support\Navigation;
use App\Modules\PegawaiPsdm\Http\Controllers\EmployeeController;
use App\Modules\PegawaiPsdm\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

/*
 * PegawaiPsdm module routes (Buku Induk Pegawai & Event 2: Pelatihan, Surat Tugas, Sertifikat).
 *
 * Layar internal belum memakai RBAC sampai Milestone M2–M6, sehingga rutenya
 * tidak didaftarkan pada produksi (tidak ada data yang terekspos tanpa Policy).
 */
if (! app()->isProduction()) {
    Route::prefix('pegawai')->name('pegawai.')->group(function (): void {
        Route::get('/buku-induk/{role?}', [EmployeeController::class, 'index'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('buku-induk');

        Route::get('/{nip}/profil/{role?}', [EmployeeController::class, 'show'])
            ->where('nip', '[0-9]{7}')
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('profil');
    });

    Route::prefix('psdm')->name('psdm.')->group(function (): void {
        Route::get('/pelatihan/{role?}', [TrainingController::class, 'usulan'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('pelatihan');

        Route::post('/pelatihan', [TrainingController::class, 'storeUsulan'])->name('pelatihan.store');

        Route::get('/acc-pelatihan/{role?}', [TrainingController::class, 'acc'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'executive')->name('acc-pelatihan');

        Route::get('/surat-tugas/{role?}', [TrainingController::class, 'suratTugas'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('surat-tugas');

        Route::get('/arsip-sertifikat/{role?}', [TrainingController::class, 'arsip'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'hr_staff')->name('arsip-sertifikat');
    });
}
