<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `detail_rekap_gaji` (Tabel_Detail_Rekap_Gaji pada ERD v2)
 * menyimpan snapshot nominal 1 bulan per pegawai aktif dan hasil uji kepatuhan UMK & rasio 75%.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `detail_rekap_gaji` dengan composite PK `(id_rekap, nip)`.
     */
    public function up(): void
    {
        Schema::create('detail_rekap_gaji', function (Blueprint $table): void {
            $table->string('id_rekap', 20);
            $table->string('nip', 20);
            $table->string('kode_golongan', 5);
            $table->string('id_jabatan', 10)->nullable();
            $table->decimal('gaji_pokok', 12, 2);
            $table->decimal('tunjangan_jabatan', 12, 2);
            $table->decimal('total_gaji_dan_tunjangan', 14, 2);
            $table->boolean('lolos_umk')->default(true);
            $table->boolean('lolos_rasio_75')->default(true);
            $table->timestamps();

            $table->primary(['id_rekap', 'nip']);
            $table->foreign('id_rekap')->references('id_rekap')->on('rekap_gaji')->cascadeOnDelete();
            $table->foreign('nip')->references('nip')->on('buku_induk_pegawai')->restrictOnDelete();
            $table->foreign('kode_golongan')->references('kode_golongan')->on('skala_golongan')->restrictOnDelete();
            $table->foreign('id_jabatan')->references('id_jabatan')->on('sk_jabatan')->nullOnDelete();
        });
    }

    /**
     * Hapus tabel `detail_rekap_gaji`.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_rekap_gaji');
    }
};
