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
Route::middleware('auth')->group(function (): void {
    Route::prefix('pegawai')->name('pegawai.')->group(function (): void {
        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/buku-induk', [EmployeeController::class, 'index'])->name('buku-induk');
            Route::get('/buku-induk/pdf', [EmployeeController::class, 'pdf'])->name('buku-induk.pdf');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value.','.Role::Employee->value)->group(function (): void {
            Route::get('/{nip}/profil', [EmployeeController::class, 'show'])
                ->where('nip', '[A-Za-z0-9\-]+')
                ->name('profil');
        });

        Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
            Route::patch('/{nip}', [EmployeeController::class, 'update'])
                ->where('nip', '[A-Za-z0-9\-]+')
                ->name('update');
        });
    });

    Route::prefix('psdm')->name('psdm.')->group(function (): void {
        Route::middleware('role:'.Role::HrStaff->value)->group(function (): void {
            Route::get('/pelatihan', [TrainingController::class, 'usulan'])->name('pelatihan');
            Route::post('/pelatihan', [TrainingController::class, 'storeUsulan'])
                ->middleware('throttle:10,1')
                ->name('pelatihan.store');

            Route::post('/surat-tugas/{pelatihan}/terbitkan', [TrainingController::class, 'terbitkanSuratTugas'])
                ->name('surat-tugas.terbitkan');

            Route::post('/arsip-sertifikat/{riwayat}/verifikasi', [TrainingController::class, 'verifySertifikat'])
                ->name('arsip-sertifikat.verifikasi');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/acc-pelatihan', [TrainingController::class, 'acc'])->name('acc-pelatihan');
            Route::get('/acc-pelatihan/{pelatihan}/pdf', [TrainingController::class, 'downloadUsulanPdf'])->name('acc-pelatihan.pdf');
        });

        Route::middleware('role:'.Role::Executive->value)->group(function (): void {
            Route::post('/acc-pelatihan/{pelatihan}/acc', [TrainingController::class, 'approvePelatihan'])
                ->name('acc-pelatihan.acc');
            Route::post('/acc-pelatihan/{pelatihan}/tolak', [TrainingController::class, 'rejectPelatihan'])
                ->name('acc-pelatihan.tolak');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::Employee->value)->group(function (): void {
            Route::get('/surat-tugas', [TrainingController::class, 'suratTugas'])->name('surat-tugas');
            Route::get('/arsip-sertifikat', [TrainingController::class, 'arsip'])->name('arsip-sertifikat');
            Route::post('/arsip-sertifikat', [TrainingController::class, 'storeArsip'])
                ->middleware('throttle:10,1')
                ->name('arsip-sertifikat.store');
        });

        Route::middleware('role:'.Role::HrStaff->value.','.Role::Executive->value.','.Role::Employee->value)->group(function (): void {
            Route::get('/surat-tugas/{riwayat}/pdf', [TrainingController::class, 'downloadSuratTugasPdf'])
                ->name('surat-tugas.pdf');
            Route::get('/sertifikat/{riwayat}/berkas', [TrainingController::class, 'downloadSertifikat'])
                ->name('sertifikat.download');
        });
    });
});
