<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `audit_perubahan` (Tabel_Audit_Perubahan pada ERD v2)
 * bersifat append-only untuk mencatat login, akses PII, mutasi master, dan ACC.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `audit_perubahan`.
     */
    public function up(): void
    {
        Schema::create('audit_perubahan', function (Blueprint $table): void {
            $table->string('id_audit', 20)->primary();
            $table->string('tabel_terdampak', 50)->index();
            $table->string('id_baris', 30)->index();
            $table->string('aksi', 20)->index();
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru')->nullable();
            $table->foreignId('oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('oleh', 100);
            $table->timestamp('waktu')->index();
        });
    }

    /**
     * Hapus tabel `audit_perubahan`.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_perubahan');
    }
};
