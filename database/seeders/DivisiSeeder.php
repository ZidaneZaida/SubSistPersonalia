<?php

namespace Database\Seeders;

use App\Modules\Onboarding\Models\Divisi;
use Illuminate\Database\Seeder;

/**
 * Mengisi 6 divisi resmi PT ABC untuk tabel `divisi`.
 */
class DivisiSeeder extends Seeder
{
    /**
     * Seed 6 divisi baku PT ABC.
     */
    public function run(): void
    {
        $rows = [
            ['id_divisi' => 'DIV-01', 'nama_divisi' => 'Sumber Daya Manusia & Umum', 'kepala_divisi' => 'Raka Pratama', 'keterangan' => 'Rekrutmen, administrasi kepegawaian, dan umum'],
            ['id_divisi' => 'DIV-02', 'nama_divisi' => 'Keuangan & Akuntansi', 'kepala_divisi' => 'Hendra Wijaya', 'keterangan' => 'Pengelolaan anggaran, kas, dan laporan keuangan'],
            ['id_divisi' => 'DIV-03', 'nama_divisi' => 'Operasional & Produksi', 'kepala_divisi' => 'Bagus Santoso', 'keterangan' => 'Pengendalian operasi harian dan mutu layanan'],
            ['id_divisi' => 'DIV-04', 'nama_divisi' => 'Pemasaran & Penjualan', 'kepala_divisi' => 'Nadia Kusuma', 'keterangan' => 'Pengembangan pasar dan hubungan klien'],
            ['id_divisi' => 'DIV-05', 'nama_divisi' => 'Teknologi Informasi', 'kepala_divisi' => 'Dimas Nugroho', 'keterangan' => 'Infrastruktur sistem, aplikasi, dan keamanan data'],
            ['id_divisi' => 'DIV-06', 'nama_divisi' => 'Pengadaan & Logistik', 'kepala_divisi' => 'Taufik Hidayat', 'keterangan' => 'Pengadaan barang dan manajemen rantai pasok'],
        ];

        foreach ($rows as $row) {
            Divisi::query()->updateOrCreate(
                ['id_divisi' => $row['id_divisi']],
                $row,
            );
        }
    }
}
