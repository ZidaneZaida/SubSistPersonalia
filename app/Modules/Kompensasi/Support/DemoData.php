<?php

namespace App\Modules\Kompensasi\Support;

/**
 * Data contoh modul Kompensasi untuk Sprint FE-4.
 *
 * Seluruh nominal bersifat [CONTOH FIKTIF] (PRD Bagian 9.4) karena matriks
 * golongan (KNF-02) belum disahkan. Sumber nyata: `sk_jabatan`, `golongan`,
 * `rekap_kompensasi` pada Milestone M7–M8.
 */
final class DemoData
{
    /**
     * Skala gaji pokok per kode golongan.
     *
     * @return list<array{kode: string, gaji_pokok: int, status: string}>
     */
    public static function skalaGolongan(): array
    {
        return [
            ['kode' => '1A', 'gaji_pokok' => 3_000_000, 'status' => 'Aktif'],
            ['kode' => '1B', 'gaji_pokok' => 3_200_000, 'status' => 'Aktif'],
        ];
    }

    /**
     * Baris gaji pokok 3 bulan per pegawai aktif (Dok. 11).
     *
     * @return list<array{nip: string, nama: string, golongan: string, jabatan: string, gaji_pokok_3bln: int, status: string}>
     */
    public static function gajiPokok(): array
    {
        return [
            ['nip' => '9000001', 'nama' => 'Raka Pratama — Demo', 'golongan' => '1A', 'jabatan' => 'Staf Administrasi', 'gaji_pokok_3bln' => 9_000_000, 'status' => 'Di-ACC'],
            ['nip' => '9000002', 'nama' => 'Dina Lestari — Demo', 'golongan' => '1A', 'jabatan' => 'Staf Gudang', 'gaji_pokok_3bln' => 9_000_000, 'status' => 'Draf'],
            ['nip' => '9000003', 'nama' => 'Sari Wulandari — Demo', 'golongan' => '1B', 'jabatan' => 'Staf Administrasi', 'gaji_pokok_3bln' => 9_600_000, 'status' => 'Draf'],
        ];
    }

    /**
     * Tunjangan jabatan dari SK Jabatan (Dok. 12) per pegawai.
     *
     * @return list<array{nip: string, nama: string, golongan: string, jabatan: string, gaji_pokok_3bln: int, tunjangan_3bln: int, total_3bln: int, status: string}>
     */
    public static function tunjangan(): array
    {
        $tunjanganPerBulan = [
            'Staf Administrasi' => 300_000,
            'Staf Gudang' => 250_000,
        ];

        return array_map(static function (array $row) use ($tunjanganPerBulan): array {
            $tunjangan = ($tunjanganPerBulan[$row['jabatan']] ?? 0) * 3;

            return $row + [
                'tunjangan_3bln' => $tunjangan,
                'total_3bln' => $row['gaji_pokok_3bln'] + $tunjangan,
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
     * Metadata rekap periode berjalan.
     *
     * @return array{id: string, periode: string, status: string, acc: bool, pegawai: int}
     */
    public static function rekap(): array
    {
        return [
            'id' => 'RKP-2026-Q4',
            'periode' => 'Nov 2026 – Jan 2027',
            'status' => 'Di-ACC',
            'acc' => true,
            'pegawai' => 184,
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
