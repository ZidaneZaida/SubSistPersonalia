<?php

use App\Modules\Governance\Http\Controllers\AccountSecurityController;
use App\Modules\Governance\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Modules\Governance\Http\Controllers\Auth\MfaChallengeController;
use App\Modules\Governance\Http\Controllers\GovernanceController;
use App\Modules\Governance\Http\Controllers\RoleHomeController;
use App\Support\Role;
use Illuminate\Support\Facades\Route;

/*
 * Governance module routes (Auth, MFA, RBAC Users, Immutable Audit Logs).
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

// Tantangan MFA: wajib sudah lolos kata sandi, dibatasi agar tidak dijadikan tebakan kode.
Route::middleware('auth')->group(function (): void {
    Route::get('/mfa/challenge', [MfaChallengeController::class, 'create'])->name('mfa.challenge');
    Route::post('/mfa/challenge', [MfaChallengeController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('mfa.verify');
});

// Layar internal: seluruh peran berautentikasi, dengan MFA wajib per peran.
Route::middleware(['auth', 'mfa.verified'])->group(function (): void {
    Route::get('/beranda', RoleHomeController::class)->name('beranda');
    Route::get('/akun/keamanan', AccountSecurityController::class)->name('akun.keamanan');

    Route::prefix('governance')->name('governance.')->group(function (): void {
        Route::middleware('role:'.Role::SysAdmin->value.','.Role::Executive->value)->group(function (): void {
            Route::get('/audit-log', [GovernanceController::class, 'auditLog'])->name('audit-log');
        });

        Route::middleware('role:'.Role::SysAdmin->value)->group(function (): void {
            Route::get('/pengguna', [GovernanceController::class, 'users'])->name('pengguna');
            Route::post('/pengguna', [GovernanceController::class, 'storeUser'])->name('pengguna.store');
        });
    });
});
