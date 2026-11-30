<?php

use App\Modules\Governance\Http\Controllers\AccountSecurityController;
use App\Modules\Governance\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Governance\Http\Controllers\Auth\MfaChallengeController;
use App\Modules\Governance\Http\Controllers\GovernanceController;
use App\Modules\Governance\Http\Controllers\RoleHomeController;
use App\Modules\Governance\Support\Navigation;
use Illuminate\Support\Facades\Route;

/*
 * Governance module routes (Auth, MFA, RBAC Users, Immutable Audit Logs).
 */

// Layar masuk & tantangan MFA — publik sesuai DESIGN.md Bagian 12.1.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::get('/mfa/challenge', [MfaChallengeController::class, 'create'])->name('mfa.challenge');
Route::post('/mfa/challenge', [MfaChallengeController::class, 'store'])->name('mfa.verify');

/*
 * Pratinjau layar internal selama RBAC belum aktif (Milestone M2).
 * Peran dibawa sebagai segmen rute dan blok ini tidak pernah didaftarkan
 * pada lingkungan produksi, sehingga tidak ada data domain yang terekspos.
 */
if (! app()->isProduction()) {
    Route::get('/beranda/{role?}', RoleHomeController::class)
        ->whereIn('role', Navigation::ROLES)
        ->defaults('role', 'hr_staff')
        ->name('beranda');

    Route::get('/akun/keamanan/{role?}', AccountSecurityController::class)
        ->whereIn('role', Navigation::ROLES)
        ->defaults('role', 'hr_staff')
        ->name('akun.keamanan');
}

Route::prefix('governance')->name('governance.')->group(function (): void {
    /*
     * Log Audit (SCR-GOV-01) & Manajemen Akun (SCR-GOV-02).
     * Pratinjau tanpa RBAC: tidak didaftarkan pada produksi sampai Milestone M10.
     */
    if (! app()->isProduction()) {
        Route::get('/audit-log/{role?}', [GovernanceController::class, 'auditLog'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'sys_admin')->name('audit-log');

        Route::get('/pengguna/{role?}', [GovernanceController::class, 'users'])
            ->whereIn('role', Navigation::ROLES)->defaults('role', 'sys_admin')->name('pengguna');

        Route::post('/pengguna', [GovernanceController::class, 'storeUser'])->name('pengguna.store');
    }
});
