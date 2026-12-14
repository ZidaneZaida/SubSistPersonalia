<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan tahapan seleksi administrasi serta penjadwalan & hasil wawancara
 * pada `pelamar_onboarding` agar pelamar harus lulus administrasi dan melewati
 * wawancara sebelum dinyatakan lulus (Event 1 Onboarding).
 */
return new class extends Migration
{
    /**
     * Tambahkan kolom tahapan administrasi dan wawancara beserta CHECK constraint.
     */
    public function up(): void
    {
        Schema::table('pelamar_onboarding', function (Blueprint $table): void {
            $table->string('status_administrasi', 15)->default('Menunggu')->after('tgl_lamar');
            $table->string('status_wawancara', 15)->default('Belum')->after('status_administrasi');
            $table->timestamp('tgl_wawancara')->nullable()->after('status_wawancara');
            $table->string('lokasi_wawancara', 150)->nullable()->after('tgl_wawancara');
            $table->text('catatan_wawancara')->nullable()->after('nilai_tes_wawancara');
        });

        DB::statement("ALTER TABLE pelamar_onboarding ADD CONSTRAINT chk_pelamar_status_administrasi CHECK (status_administrasi IN ('Menunggu', 'Lulus', 'Gagal'))");
        DB::statement("ALTER TABLE pelamar_onboarding ADD CONSTRAINT chk_pelamar_status_wawancara CHECK (status_wawancara IN ('Belum', 'Dijadwalkan', 'Lulus', 'Gagal'))");
    }

    /**
     * Hapus constraint dan kolom tahapan administrasi/wawancara saat rollback.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE pelamar_onboarding DROP CONSTRAINT IF EXISTS chk_pelamar_status_administrasi');
        DB::statement('ALTER TABLE pelamar_onboarding DROP CONSTRAINT IF EXISTS chk_pelamar_status_wawancara');

        Schema::table('pelamar_onboarding', function (Blueprint $table): void {
            $table->dropColumn([
                'status_administrasi',
                'status_wawancara',
                'tgl_wawancara',
                'lokasi_wawancara',
                'catatan_wawancara',
            ]);
        });
    }
};
