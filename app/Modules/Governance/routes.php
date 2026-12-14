<?php

use App\Modules\Governance\Http\Controllers\AccountSecurityController;
use App\Modules\Governance\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Governance\Http\Controllers\GovernanceController;
use App\Modules\Governance\Http\Controllers\RoleHomeController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * Governance module routes (Auth, Security Self-Service, RBAC Users, Immutable Audit Logs).
 *
 * Peran TIDAK pernah dibaca dari URL; seluruh batas kewenangan ditegakkan
 * middleware `role:` di server sehingga menebak path tidak menembus Policy.
 */

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Layar internal: seluruh peran terautentikasi.
Route::middleware('auth')->group(function (): void {
    Route::get('/beranda', RoleHomeController::class)->name('beranda');

    Route::prefix('akun')->name('akun.')->group(function (): void {
        Route::get('/keamanan', [AccountSecurityController::class, 'show'])->name('keamanan');
        Route::post('/keamanan/password', [AccountSecurityController::class, 'updatePassword'])->name('keamanan.password');
    });

    Route::prefix('governance')->name('governance.')->group(function (): void {
        Route::middleware('role:'.Role::SysAdmin->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/audit-log', [GovernanceController::class, 'auditLog'])->name('audit-log');
            Route::get('/audit-log/export', [GovernanceController::class, 'exportAuditLog'])->name('audit-log.export');
        });

        Route::middleware('role:'.Role::SysAdmin->value)->group(function (): void {
            Route::get('/pengguna', [GovernanceController::class, 'users'])->name('pengguna');
            Route::post('/pengguna', [GovernanceController::class, 'storeUser'])->name('pengguna.store');
            Route::patch('/pengguna/{user}/toggle-active', [GovernanceController::class, 'toggleActive'])->name('pengguna.toggle-active');
        });
    });
});
