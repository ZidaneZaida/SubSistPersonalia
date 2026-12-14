<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyederhanakan skema Modul Kompensasi: menghapus tabel `umk`, kolom batas masa kerja,
 * versi/tgl_gajian/batas_serah pada `rekap_gaji`, serta flag UMK & rasio 75% pada `detail_rekap_gaji`.
 */
return new class extends Migration
{
    /**
     * Terapkan penyederhanaan skema Modul Kompensasi.
     */
    public function up(): void
    {
        Schema::dropIfExists('umk');

        Schema::table('detail_rekap_gaji', function (Blueprint $table): void {
            $table->dropColumn(['lolos_umk', 'lolos_rasio_75']);
        });

        DB::statement('ALTER TABLE rekap_gaji DROP CONSTRAINT IF EXISTS chk_rekap_status_acc');

        Schema::table('rekap_gaji', function (Blueprint $table): void {
            $table->dropUnique(['periode', 'versi']);
            $table->dropIndex(['batas_serah']);
            $table->dropColumn(['versi', 'tgl_gajian', 'batas_serah']);
            $table->unique('periode');
        });

        DB::statement("ALTER TABLE rekap_gaji ADD CONSTRAINT chk_rekap_status_acc CHECK (status_acc_rekap IN ('Draf', 'Diajukan', 'ACC', 'Revisi'))");

        Schema::table('skala_golongan', function (Blueprint $table): void {
            $table->dropColumn(['masa_kerja_min', 'masa_kerja_maks']);
        });
    }

    /**
     * Kembalikan skema Kompensasi ke bentuk sebelumnya.
     */
    public function down(): void
    {
        Schema::table('skala_golongan', function (Blueprint $table): void {
            $table->integer('masa_kerja_min')->default(0);
            $table->integer('masa_kerja_maks')->default(0);
        });

        DB::statement('ALTER TABLE rekap_gaji DROP CONSTRAINT IF EXISTS chk_rekap_status_acc');

        Schema::table('rekap_gaji', function (Blueprint $table): void {
            $table->dropUnique(['periode']);
            $table->smallInteger('versi')->default(1);
            $table->date('tgl_gajian')->nullable();
            $table->date('batas_serah')->nullable()->index();
            $table->unique(['periode', 'versi']);
        });

        DB::statement("ALTER TABLE rekap_gaji ADD CONSTRAINT chk_rekap_status_acc CHECK (status_acc_rekap IN ('Draf', 'Diajukan', 'ACC', 'Revisi', 'Ditarik'))");

        Schema::table('detail_rekap_gaji', function (Blueprint $table): void {
            $table->boolean('lolos_umk')->default(true);
            $table->boolean('lolos_rasio_75')->default(true);
        });

        Schema::create('umk', function (Blueprint $table): void {
            $table->smallInteger('tahun')->primary();
            $table->string('wilayah', 50);
            $table->decimal('nominal_umk', 12, 2);
            $table->string('no_sk_gubernur', 50);
            $table->date('tgl_berlaku');
            $table->timestamps();
        });
    }
};
