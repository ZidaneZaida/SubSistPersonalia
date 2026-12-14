<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `divisi` (Tabel_Divisi pada ERD v2) untuk master 6 divisi resmi PT ABC.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `divisi`.
     */
    public function up(): void
    {
        Schema::create('divisi', function (Blueprint $table): void {
            $table->string('id_divisi', 10)->primary();
            $table->string('nama_divisi', 50);
            $table->string('kepala_divisi', 100);
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel `divisi`.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisi');
    }
};
