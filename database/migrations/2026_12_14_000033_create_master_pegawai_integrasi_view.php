<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Membuat view baca-saja `v_master_pegawai_integrasi` sesuai kontrak PRD-v2 §5
 * untuk konsumsi subsistem eksternal (Absensi, BPJS, Koperasi, Pensiun, Keluarga) via NIP.
 */
return new class extends Migration
{
    /**
     * Bangun PostgreSQL view `v_master_pegawai_integrasi`.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE OR REPLACE VIEW v_master_pegawai_integrasi AS
            SELECT
                b.nip,
                b.nama_pegawai,
                b.id_divisi,
                d.nama_divisi,
                b.id_jabatan,
                j.nama_jabatan,
                b.status_pegawai,
                b.tgl_masuk_kerja,
                b.updated_at
            FROM buku_induk_pegawai b
            JOIN divisi d ON d.id_divisi = b.id_divisi
            LEFT JOIN sk_jabatan j ON j.id_jabatan = b.id_jabatan
        SQL);
    }

    /**
     * Hapus view saat rollback.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_master_pegawai_integrasi');
    }
};
