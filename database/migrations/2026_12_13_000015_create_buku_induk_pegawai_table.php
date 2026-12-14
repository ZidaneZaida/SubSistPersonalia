<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `buku_induk_pegawai` (Tabel_Buku_Induk_Pegawai pada ERD v2).
 *
 * Sesuai RB-05 dan ERD v2: tidak menyimpan kolom `masa_kerja` statis;
 * masa kerja selalu dihitung dinamis dari `tgl_masuk_kerja`.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `buku_induk_pegawai`.
     */
    public function up(): void
    {
        Schema::create('buku_induk_pegawai', function (Blueprint $table): void {
            $table->string('nip', 20)->primary();
            $table->string('id_pelamar', 15)->nullable()->unique();
            $table->string('kode_golongan', 5);
            $table->string('id_jabatan', 10)->nullable();
            $table->string('id_divisi', 10);
            $table->string('nama_pegawai', 100);
            $table->string('pendidikan', 20);
            $table->date('tgl_masuk_kerja');
            $table->string('status_pegawai', 10)->default('Aktif')->index();
            $table->timestamps();

            $table->foreign('id_pelamar')->references('id_pelamar')->on('pelamar_onboarding')->nullOnDelete();
            $table->foreign('kode_golongan')->references('kode_golongan')->on('skala_golongan')->restrictOnDelete();
            $table->foreign('id_jabatan')->references('id_jabatan')->on('sk_jabatan')->nullOnDelete();
            $table->foreign('id_divisi')->references('id_divisi')->on('divisi')->restrictOnDelete();
        });

        DB::statement("ALTER TABLE buku_induk_pegawai ADD CONSTRAINT chk_buku_induk_status CHECK (status_pegawai IN ('Aktif', 'Non-Aktif'))");
    }

    /**
     * Hapus tabel `buku_induk_pegawai`.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku_induk_pegawai');
    }
};
