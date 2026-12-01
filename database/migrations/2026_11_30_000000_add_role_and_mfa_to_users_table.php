<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan atribut otorisasi & MFA pada tabel `users`.
 *
 * Skema 17 tabel domain personalia tidak disentuh (PRD Bagian 7.3);
 * kolom ini murni infrastruktur Governance (ASM-01, ASM-06).
 */
return new class extends Migration
{
    /**
     * Tambahkan kolom peran RBAC, rahasia TOTP, dan status aktif akun.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('employee')->after('email');
            $table->text('mfa_secret')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('mfa_secret');
            $table->timestamp('last_login_at')->nullable()->after('is_active');

            $table->index('role');
        });
    }

    /**
     * Hapus kolom tambahan saat rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'mfa_secret', 'is_active', 'last_login_at']);
        });
    }
};
