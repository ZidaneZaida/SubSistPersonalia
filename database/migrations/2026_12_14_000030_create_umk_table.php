<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `umk` (Tabel_UMK pada ERD v2) untuk batas bawah upah Kota Padang per tahun.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `umk`.
     */
    public function up(): void
    {
        Schema::create('umk', function (Blueprint $table): void {
            $table->smallInteger('tahun')->primary();
            $table->string('wilayah', 50);
            $table->decimal('nominal_umk', 12, 2);
            $table->string('no_sk_gubernur', 50);
            $table->date('tgl_berlaku');
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel `umk`.
     */
    public function down(): void
    {
        Schema::dropIfExists('umk');
    }
};
