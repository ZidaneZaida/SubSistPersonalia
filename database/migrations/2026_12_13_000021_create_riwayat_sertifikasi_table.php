<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `riwayat_sertifikasi` (Tabel_Riwayat_Sertifikasi pada ERD v2)
 * untuk mengikat peserta, Surat Tugas ber-QR, dan verifikasi sertifikat pelatihan.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `riwayat_sertifikasi`.
     */
    public function up(): void
    {
        Schema::create('riwayat_sertifikasi', function (Blueprint $table): void {
            $table->string('id_riwayat', 20)->primary();
            $table->string('id_pelatihan', 15);
            $table->string('nip', 20);
            $table->string('no_surat_tugas', 30)->nullable()->unique();
            $table->date('tgl_surat_tugas')->nullable();
            $table->string('st_qr_hash', 64)->nullable()->index();
            $table->string('no_sertifikat', 50)->nullable();
            $table->string('nama_sertifikasi', 100)->nullable();
            $table->string('file_sertifikat', 255)->nullable();
            $table->date('tgl_sertifikat')->nullable();
            $table->string('status_kelulusan', 15)->default('Menunggu')->index();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();

            $table->unique(['id_pelatihan', 'nip']);
            $table->foreign('id_pelatihan')->references('id_pelatihan')->on('program_pelatihan')->cascadeOnDelete();
            $table->foreign('nip')->references('nip')->on('buku_induk_pegawai')->restrictOnDelete();
        });

        DB::statement("ALTER TABLE riwayat_sertifikasi ADD CONSTRAINT chk_riwayat_status_kelulusan CHECK (status_kelulusan IN ('Menunggu', 'Lulus', 'Tidak Lulus', 'Unggah Ulang'))");
    }

    /**
     * Hapus tabel `riwayat_sertifikasi`.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_sertifikasi');
    }
};
