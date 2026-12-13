<?php

namespace App\Modules\Kompensasi\Support;

use App\Modules\PegawaiPsdm\Support\DemoData as PegawaiDemoData;

/**
 * Data contoh modul Kompensasi untuk Sprint FE-4 & demo alur bisnis penuh.
 *
 * Seluruh nominal bersifat [CONTOH FIKTIF] (PRD Bagian 9.4) mengikuti matriks
 * standar industri sementara sebelum KNF-02 disahkan:
 * - Gaji Pokok ditentukan oleh kombinasi Pendidikan × Lama Masa Kerja.
 * - Tunjangan Jabatan ditentukan oleh Tingkatan Jabatan pada SK Jabatan (Dok. 10).
 */
final class DemoData
{
    /**
     * Matriks skala gaji pokok berdasarkan Pendidikan × Lama Masa Kerja (16 tier).
     *
     * @return list<array{pendidikan: string, min_tahun: int, max_tahun: int|null, rentang_masa_kerja: string, kode: string, gaji_pokok: int, gaji_pokok_3bln: int, status: string}>
     */
    public static function skalaGolongan(): array
    {
        $tiers = [
            ['pendidikan' => 'SMA/SMK', 'min_tahun' => 0, 'max_tahun' => 2, 'rentang_masa_kerja' => '0–2 tahun', 'kode' => '1A', 'gaji_pokok' => 3_000_000],
            ['pendidikan' => 'SMA/SMK', 'min_tahun' => 3, 'max_tahun' => 5, 'rentang_masa_kerja' => '3–5 tahun', 'kode' => '1B', 'gaji_pokok' => 3_300_000],
            ['pendidikan' => 'SMA/SMK', 'min_tahun' => 6, 'max_tahun' => 9, 'rentang_masa_kerja' => '6–9 tahun', 'kode' => '1C', 'gaji_pokok' => 3_600_000],
            ['pendidikan' => 'SMA/SMK', 'min_tahun' => 10, 'max_tahun' => null, 'rentang_masa_kerja' => '≥ 10 tahun', 'kode' => '1D', 'gaji_pokok' => 4_000_000],

            ['pendidikan' => 'D3', 'min_tahun' => 0, 'max_tahun' => 2, 'rentang_masa_kerja' => '0–2 tahun', 'kode' => '2A', 'gaji_pokok' => 3_800_000],
            ['pendidikan' => 'D3', 'min_tahun' => 3, 'max_tahun' => 5, 'rentang_masa_kerja' => '3–5 tahun', 'kode' => '2B', 'gaji_pokok' => 4_200_000],
            ['pendidikan' => 'D3', 'min_tahun' => 6, 'max_tahun' => 9, 'rentang_masa_kerja' => '6–9 tahun', 'kode' => '2C', 'gaji_pokok' => 4_600_000],
            ['pendidikan' => 'D3', 'min_tahun' => 10, 'max_tahun' => null, 'rentang_masa_kerja' => '≥ 10 tahun', 'kode' => '2D', 'gaji_pokok' => 5_100_000],

            ['pendidikan' => 'S1', 'min_tahun' => 0, 'max_tahun' => 2, 'rentang_masa_kerja' => '0–2 tahun', 'kode' => '3A', 'gaji_pokok' => 4_800_000],
            ['pendidikan' => 'S1', 'min_tahun' => 3, 'max_tahun' => 5, 'rentang_masa_kerja' => '3–5 tahun', 'kode' => '3B', 'gaji_pokok' => 5_400_000],
            ['pendidikan' => 'S1', 'min_tahun' => 6, 'max_tahun' => 9, 'rentang_masa_kerja' => '6–9 tahun', 'kode' => '3C', 'gaji_pokok' => 6_100_000],
            ['pendidikan' => 'S1', 'min_tahun' => 10, 'max_tahun' => null, 'rentang_masa_kerja' => '≥ 10 tahun', 'kode' => '3D', 'gaji_pokok' => 6_900_000],

            ['pendidikan' => 'S2', 'min_tahun' => 0, 'max_tahun' => 2, 'rentang_masa_kerja' => '0–2 tahun', 'kode' => '4A', 'gaji_pokok' => 6_500_000],
            ['pendidikan' => 'S2', 'min_tahun' => 3, 'max_tahun' => 5, 'rentang_masa_kerja' => '3–5 tahun', 'kode' => '4B', 'gaji_pokok' => 7_300_000],
            ['pendidikan' => 'S2', 'min_tahun' => 6, 'max_tahun' => 9, 'rentang_masa_kerja' => '6–9 tahun', 'kode' => '4C', 'gaji_pokok' => 8_200_000],
            ['pendidikan' => 'S2', 'min_tahun' => 10, 'max_tahun' => null, 'rentang_masa_kerja' => '≥ 10 tahun', 'kode' => '4D', 'gaji_pokok' => 9_200_000],
        ];

        return array_map(static fn (array $tier): array => $tier + [
            'gaji_pokok_3bln' => $tier['gaji_pokok'] * 3,
            'status' => 'Aktif',
        ], $tiers);
    }

    /**
     * Referensi SK Jabatan & Tunjangan Jabatan berdasarkan Tingkatan Jabatan (Dok. 10).
     *
     * @return list<array{no_sk: string, kode: string, jabatan: string, tingkatan: string, level: int, tunjangan_bln: int, tunjangan_3bln: int, status: string}>
     */
    public static function referensiJabatan(): array
    {
        $items = [
            ['no_sk' => 'SK/JBT/2026/001', 'kode' => 'JBT-01', 'jabatan' => 'Staf Gudang', 'tingkatan' => 'Tingkat 1 — Pelaksana / Staf', 'level' => 1, 'tunjangan_bln' => 400_000],
            ['no_sk' => 'SK/JBT/2026/002', 'kode' => 'JBT-02', 'jabatan' => 'Staf Administrasi', 'tingkatan' => 'Tingkat 1 — Pelaksana / Staf', 'level' => 1, 'tunjangan_bln' => 500_000],
            ['no_sk' => 'SK/JBT/2026/003', 'kode' => 'JBT-03', 'jabatan' => 'Koordinator Operasional', 'tingkatan' => 'Tingkat 2 — Supervisor / Koordinator', 'level' => 2, 'tunjangan_bln' => 1_250_000],
            ['no_sk' => 'SK/JBT/2026/004', 'kode' => 'JBT-04', 'jabatan' => 'Kepala Bagian Keuangan', 'tingkatan' => 'Tingkat 3 — Kepala Bagian', 'level' => 3, 'tunjangan_bln' => 2_500_000],
            ['no_sk' => 'SK/JBT/2026/005', 'kode' => 'JBT-05', 'jabatan' => 'Kepala Divisi Personalia', 'tingkatan' => 'Tingkat 4 — Manajer / Kepala Divisi', 'level' => 4, 'tunjangan_bln' => 4_500_000],
        ];

        return array_map(static fn (array $item): array => $item + [
            'tunjangan_3bln' => $item['tunjangan_bln'] * 3,
            'status' => 'Aktif',
        ], $items);
    }

    /**
     * Tentukan golongan dan gaji pokok dari pendidikan + lama masa kerja (tahun).
     *
     * @return array{pendidikan: string, min_tahun: int, max_tahun: int|null, rentang_masa_kerja: string, kode: string, gaji_pokok: int, gaji_pokok_3bln: int, status: string}
     */
    public static function tentukanGolongan(string $pendidikan, int $masaKerjaTahun): array
    {
        $tahun = max(0, $masaKerjaTahun);
        $skala = self::skalaGolongan();

        foreach ($skala as $tier) {
            if ($tier['pendidikan'] !== $pendidikan) {
                continue;
            }

            $dalamBatas = $tahun >= $tier['min_tahun']
                && ($tier['max_tahun'] === null || $tahun <= $tier['max_tahun']);

            if ($dalamBatas) {
                return $tier;
            }
        }

        return $skala[0];
    }

    /**
     * Ambil referensi SK Jabatan berdasarkan nama jabatan.
     *
     * @return array{no_sk: string, kode: string, jabatan: string, tingkatan: string, level: int, tunjangan_bln: int, tunjangan_3bln: int, status: string}
     */
    public static function jabatanByNama(string $namaJabatan): array
    {
        $daftar = self::referensiJabatan();

        foreach ($daftar as $item) {
            if ($item['jabatan'] === $namaJabatan) {
                return $item;
            }
        }

        return $daftar[0];
    }

    /**
     * Baris gaji pokok 3 bulan per pegawai aktif (Dok. 11), diturunkan dari
     * Pendidikan + Masa Kerja pada Buku Induk.
     *
     * @return list<array{nip: string, nama: string, pendidikan: string, masa_kerja: string, masa_kerja_tahun: int, golongan: string, jabatan: string, gaji_pokok_bln: int, gaji_pokok_3bln: int, status: string}>
     */
    public static function gajiPokok(): array
    {
        return array_map(static function (array $pegawai): array {
            $tier = self::tentukanGolongan($pegawai['pendidikan'], $pegawai['masa_kerja_tahun']);

            return [
                'nip' => $pegawai['nip'],
                'nama' => $pegawai['nama'],
                'pendidikan' => $pegawai['pendidikan'],
                'masa_kerja' => $pegawai['masa_kerja'],
                'masa_kerja_tahun' => $pegawai['masa_kerja_tahun'],
                'golongan' => $tier['kode'],
                'jabatan' => $pegawai['jabatan'],
                'gaji_pokok_bln' => $tier['gaji_pokok'],
                'gaji_pokok_3bln' => $tier['gaji_pokok_3bln'],
                'status' => $pegawai['nip'] === '9000001' ? 'Di-ACC' : 'Draf',
            ];
        }, PegawaiDemoData::pegawai());
    }

    /**
     * Tunjangan jabatan berdasarkan Tingkatan Jabatan pada SK Jabatan (Dok. 12).
     *
     * @return list<array{nip: string, nama: string, pendidikan: string, masa_kerja: string, masa_kerja_tahun: int, golongan: string, jabatan: string, tingkatan_jabatan: string, no_sk_jabatan: string, gaji_pokok_bln: int, gaji_pokok_3bln: int, tunjangan_bln: int, tunjangan_3bln: int, total_3bln: int, status: string}>
     */
    public static function tunjangan(): array
    {
        return array_map(static function (array $row): array {
            $refJabatan = self::jabatanByNama($row['jabatan']);

            return $row + [
                'tingkatan_jabatan' => $refJabatan['tingkatan'],
                'no_sk_jabatan' => $refJabatan['no_sk'],
                'tunjangan_bln' => $refJabatan['tunjangan_bln'],
                'tunjangan_3bln' => $refJabatan['tunjangan_3bln'],
                'total_3bln' => $row['gaji_pokok_3bln'] + $refJabatan['tunjangan_3bln'],
            ];
        }, self::gajiPokok());
    }

    /**
     * Tahapan Modul Kompensasi (DESIGN.md Bagian 5.3).
     *
     * @return list<string>
     */
    public static function tahapan(): array
    {
        return ['SK Jabatan & Golongan', 'Golongan & Gaji Pokok', 'Tunjangan & Draf Rekap', 'ACC Pimpinan', 'Distribusi 1/2 Rangkap'];
    }

    /**
     * Metadata rekap periode berjalan, tersinkron dengan tabel rincian.
     *
     * @return array{id: string, periode: string, status: string, acc: bool, pegawai: int, total_gaji_pokok: int, total_tunjangan: int, total: int}
     */
    public static function rekap(?string $statusOverride = null): array
    {
        $rows = self::tunjangan();
        $status = $statusOverride ?? 'Di-ACC';
        $acc = $status === 'Di-ACC';

        return [
            'id' => 'RKP-2026-Q4',
            'periode' => 'Nov 2026 – Jan 2027',
            'status' => $status,
            'acc' => $acc,
            'pegawai' => count($rows),
            'total_gaji_pokok' => array_sum(array_column($rows, 'gaji_pokok_3bln')),
            'total_tunjangan' => array_sum(array_column($rows, 'tunjangan_3bln')),
            'total' => array_sum(array_column($rows, 'total_3bln')),
        ];
    }

    /**
     * Format rupiah dengan pemisah ribuan titik.
     */
    public static function rupiah(int $value): string
    {
        return number_format($value, 0, ',', '.');
    }
}
