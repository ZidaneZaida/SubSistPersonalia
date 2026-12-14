<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `sk_jabatan` (Tabel_SK_Jabatan pada ERD v2) sebagai fondasi FK Buku Induk.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `sk_jabatan`.
     */
    public function up(): void
    {
        Schema::create('sk_jabatan', function (Blueprint $table): void {
            $table->string('id_jabatan', 10)->primary();
            $table->string('id_divisi', 10);
            $table->string('no_sk_jabatan', 30);
            $table->string('nama_jabatan', 50);
            $table->decimal('nominal_tunjangan_jabatan', 12, 2);
            $table->date('tgl_berlaku');
            $table->timestamps();

            $table->foreign('id_divisi')->references('id_divisi')->on('divisi')->restrictOnDelete();
        });
    }

    /**
     * Hapus tabel `sk_jabatan`.
     */
    public function down(): void
    {
        Schema::dropIfExists('sk_jabatan');
    }
};
