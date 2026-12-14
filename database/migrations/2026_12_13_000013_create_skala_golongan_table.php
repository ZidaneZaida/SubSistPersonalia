<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `skala_golongan` (Tabel_Skala_Golongan pada ERD v2) sebagai fondasi FK Buku Induk.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `skala_golongan`.
     */
    public function up(): void
    {
        Schema::create('skala_golongan', function (Blueprint $table): void {
            $table->string('kode_golongan', 5)->primary();
            $table->string('pendidikan_acuan', 20);
            $table->integer('masa_kerja_min');
            $table->integer('masa_kerja_maks');
            $table->decimal('gaji_pokok_golongan', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel `skala_golongan`.
     */
    public function down(): void
    {
        Schema::dropIfExists('skala_golongan');
    }
};
