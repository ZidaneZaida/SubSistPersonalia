<?php

namespace Database\Seeders;

use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use Illuminate\Database\Seeder;

/**
 * Mengisi matriks lengkap 16 skala golongan berurut naik (1A s.d. 4D)
 * serta contoh SK Jabatan PT ABC untuk pengujian perhitungan gaji bulanan.
 */
class SkalaGolonganSeeder extends Seeder
{
    /**
     * Isi 16 baris `skala_golongan` dengan gaji pokok naik monoton dan 4 baris contoh `sk_jabatan`.
     */
    public function run(): void
    {
        $golongan = [
            ['kode_golongan' => '1A', 'pendidikan_acuan' => 'SMA/SMK', 'gaji_pokok_golongan' => 3000000],
            ['kode_golongan' => '1B', 'pendidikan_acuan' => 'SMA/SMK', 'gaji_pokok_golongan' => 3200000],
            ['kode_golongan' => '1C', 'pendidikan_acuan' => 'SMA/SMK', 'gaji_pokok_golongan' => 3400000],
            ['kode_golongan' => '1D', 'pendidikan_acuan' => 'SMA/SMK', 'gaji_pokok_golongan' => 3600000],

            ['kode_golongan' => '2A', 'pendidikan_acuan' => 'D3', 'gaji_pokok_golongan' => 3800000],
            ['kode_golongan' => '2B', 'pendidikan_acuan' => 'D3', 'gaji_pokok_golongan' => 4050000],
            ['kode_golongan' => '2C', 'pendidikan_acuan' => 'D3', 'gaji_pokok_golongan' => 4300000],
            ['kode_golongan' => '2D', 'pendidikan_acuan' => 'D3', 'gaji_pokok_golongan' => 4550000],

            ['kode_golongan' => '3A', 'pendidikan_acuan' => 'S1', 'gaji_pokok_golongan' => 4850000],
            ['kode_golongan' => '3B', 'pendidikan_acuan' => 'S1', 'gaji_pokok_golongan' => 5150000],
            ['kode_golongan' => '3C', 'pendidikan_acuan' => 'S1', 'gaji_pokok_golongan' => 5450000],
            ['kode_golongan' => '3D', 'pendidikan_acuan' => 'S1', 'gaji_pokok_golongan' => 5800000],

            ['kode_golongan' => '4A', 'pendidikan_acuan' => 'S2', 'gaji_pokok_golongan' => 6200000],
            ['kode_golongan' => '4B', 'pendidikan_acuan' => 'S2', 'gaji_pokok_golongan' => 6600000],
            ['kode_golongan' => '4C', 'pendidikan_acuan' => 'S2', 'gaji_pokok_golongan' => 7050000],
            ['kode_golongan' => '4D', 'pendidikan_acuan' => 'S2', 'gaji_pokok_golongan' => 7500000],
        ];

        foreach ($golongan as $row) {
            SkalaGolongan::query()->updateOrCreate(
                ['kode_golongan' => $row['kode_golongan']],
                $row,
            );
        }

        $jabatan = [
            ['id_jabatan' => 'JAB-01', 'id_divisi' => 'DIV-01', 'no_sk_jabatan' => 'SK-JAB/2026/001', 'nama_jabatan' => 'Staf Administrasi Personalia', 'nominal_tunjangan_jabatan' => 750000, 'tgl_berlaku' => '2026-01-01'],
            ['id_jabatan' => 'JAB-02', 'id_divisi' => 'DIV-02', 'no_sk_jabatan' => 'SK-JAB/2026/002', 'nama_jabatan' => 'Analis Keuangan', 'nominal_tunjangan_jabatan' => 950000, 'tgl_berlaku' => '2026-01-01'],
            ['id_jabatan' => 'JAB-03', 'id_divisi' => 'DIV-03', 'no_sk_jabatan' => 'SK-JAB/2026/003', 'nama_jabatan' => 'Koordinator Produksi', 'nominal_tunjangan_jabatan' => 1250000, 'tgl_berlaku' => '2026-01-01'],
            ['id_jabatan' => 'JAB-04', 'id_divisi' => 'DIV-01', 'no_sk_jabatan' => 'SK-JAB/2026/004', 'nama_jabatan' => 'Kepala Bagian Personalia', 'nominal_tunjangan_jabatan' => 1800000, 'tgl_berlaku' => '2026-01-01'],
        ];

        foreach ($jabatan as $row) {
            SkJabatan::query()->updateOrCreate(
                ['id_jabatan' => $row['id_jabatan']],
                $row,
            );
        }
    }
}
