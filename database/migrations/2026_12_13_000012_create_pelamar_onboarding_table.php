<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat tabel `pelamar_onboarding` (Tabel_Pelamar_Onboarding pada ERD v2).
 *
 * Mencakup proses Event 1 dari lamaran privat, filter kualifikasi otomatis,
 * ACC Pimpinan, SK PDF digital ber-QR, unggah berkas lengkap (tanpa data keluarga),
 * hingga jadwal retensi UU PDP untuk pelamar gagal.
 */
return new class extends Migration
{
    /**
     * Buat skema tabel `pelamar_onboarding`.
     */
    public function up(): void
    {
        Schema::create('pelamar_onboarding', function (Blueprint $table): void {
            $table->string('id_pelamar', 15)->primary();
            $table->string('id_lowongan', 15);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pelamar', 100);
            $table->string('pendidikan_pelamar', 20);
            $table->string('file_cv', 255)->nullable();
            $table->string('berkas_lamaran', 255);
            $table->date('tgl_lamar');
            $table->decimal('nilai_tes_wawancara', 5, 2)->nullable();
            $table->string('status_seleksi', 10)->default('Proses');
            $table->string('status_acc_seleksi', 10)->default('Pending');
            $table->date('tgl_acc_seleksi')->nullable();
            $table->string('no_sk_penerimaan', 30)->nullable()->unique();
            $table->date('tgl_sk_penerimaan')->nullable();
            $table->string('sk_qr_hash', 64)->nullable()->index();
            $table->string('no_ijazah', 50)->nullable();
            $table->text('riwayat_kerja_awal')->nullable();
            $table->string('file_berkas_lengkap', 255)->nullable();
            $table->foreignId('disetujui_oleh_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disetujui_oleh', 100)->nullable();
            $table->text('catatan_acc_seleksi')->nullable();
            $table->timestamp('retensi_kedaluwarsa_pada')->nullable()->index();
            $table->timestamps();

            $table->foreign('id_lowongan')->references('id_lowongan')->on('lowongan_oprec')->restrictOnDelete();
            $table->index(['id_lowongan', 'status_seleksi', 'status_acc_seleksi']);
        });

        DB::statement("ALTER TABLE pelamar_onboarding ADD CONSTRAINT chk_pelamar_status_seleksi CHECK (status_seleksi IN ('Proses', 'Lulus', 'Gagal'))");
        DB::statement("ALTER TABLE pelamar_onboarding ADD CONSTRAINT chk_pelamar_status_acc CHECK (status_acc_seleksi IN ('Pending', 'ACC', 'Tolak'))");
    }

    /**
     * Hapus tabel `pelamar_onboarding`.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelamar_onboarding');
    }
};
