<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `lowongan_oprec` (Tabel_Lowongan_Oprec pada ERD v2).
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `lowongan_oprec` beserta FK `divisi` dan constraint status.
     */
    public function up(): void
    {
        Schema::create('lowongan_oprec', function (Blueprint $table): void {
            $table->string('id_lowongan', 15)->primary();
            $table->string('id_divisi', 10);
            $table->string('posisi', 50);
            $table->text('info_oprec');
            $table->string('kualifikasi_pendidikan', 20);
            $table->date('tgl_buka_oprec');
            $table->date('tgl_tutup_oprec');
            $table->string('status_lowongan', 10)->default('Buka');
            $table->timestamps();

            $table->foreign('id_divisi')->references('id_divisi')->on('divisi')->restrictOnDelete();
            $table->index(['status_lowongan', 'tgl_tutup_oprec']);
        });

        DB::statement("ALTER TABLE lowongan_oprec ADD CONSTRAINT chk_lowongan_status CHECK (status_lowongan IN ('Buka', 'Tutup'))");
    }

    /**
     * Hapus tabel `lowongan_oprec`.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongan_oprec');
    }
};
