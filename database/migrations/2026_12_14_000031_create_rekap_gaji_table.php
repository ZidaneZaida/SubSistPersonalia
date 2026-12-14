<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `rekap_gaji` (Tabel_Rekap_Gaji pada ERD v2) berperiode 1 bulan kalender
 * dengan penguncian ACC, tenggat serah H-5, serta mekanisme revisi berversi (v1 -> v2).
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `rekap_gaji` beserta unique `(periode, versi)` dan status check.
     */
    public function up(): void
    {
        Schema::create('rekap_gaji', function (Blueprint $table): void {
            $table->string('id_rekap', 20)->primary();
            $table->string('periode', 7)->index();
            $table->smallInteger('versi')->default(1);
            $table->date('tgl_gajian');
            $table->date('batas_serah')->index();
            $table->string('status_acc_rekap', 10)->default('Draf')->index();
            $table->date('tgl_acc_rekap')->nullable();
            $table->date('tgl_serah_penggajian')->nullable();
            $table->foreignId('disetujui_oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disetujui_oleh', 100)->nullable();
            $table->text('catatan_acc')->nullable();
            $table->timestamps();

            $table->unique(['periode', 'versi']);
        });

        DB::statement("ALTER TABLE rekap_gaji ADD CONSTRAINT chk_rekap_status_acc CHECK (status_acc_rekap IN ('Draf', 'Diajukan', 'ACC', 'Revisi', 'Ditarik'))");
    }

    /**
     * Hapus tabel `rekap_gaji`.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_gaji');
    }
};
