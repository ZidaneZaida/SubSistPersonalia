<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `program_pelatihan` (Tabel_Program_Pelatihan pada ERD v2)
 * untuk menampung usulan rencana pelatihan dan pengesahan Pimpinan.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `program_pelatihan`.
     */
    public function up(): void
    {
        Schema::create('program_pelatihan', function (Blueprint $table): void {
            $table->string('id_pelatihan', 15)->primary();
            $table->string('usulan_program_pelatihan', 150);
            $table->date('tgl_pelatihan');
            $table->string('status_acc_pelatihan', 10)->default('Pending')->index();
            $table->date('tgl_acc_pelatihan')->nullable();
            $table->foreignId('disetujui_oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disetujui_oleh', 100)->nullable();
            $table->text('catatan_acc')->nullable();
            $table->timestamps();
        });

        DB::statement("ALTER TABLE program_pelatihan ADD CONSTRAINT chk_pelatihan_status_acc CHECK (status_acc_pelatihan IN ('Pending', 'ACC', 'Tolak'))");
    }

    /**
     * Hapus tabel `program_pelatihan`.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_pelatihan');
    }
};
