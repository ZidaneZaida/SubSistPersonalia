<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan kolom NIP pada tabel `users` untuk mendukung login via Email atau NIP
 * serta menautkan akun ke `buku_induk_pegawai`.
 */
return new class extends Migration
{
    /**
     * Tambahkan kolom `nip` unik bernilai null pada `users`.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('nip', 20)->nullable()->unique()->after('email');
        });
    }

    /**
     * Hapus kolom `nip` saat rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['nip']);
            $table->dropColumn('nip');
        });
    }
};
