<?php

namespace App\Modules\PegawaiPsdm\Support;

/**
 * Data contoh modul Pegawai & PSDM untuk Sprint FE-3.
 *
 * Seluruh nilai bersifat [CONTOH FIKTIF] dan hanya dirender pada lingkungan
 * non-produksi. Sumber nyata: `pegawai`, `sertifikasi`, `usulan_pelatihan`,
 * `surat_tugas`, `jabatan` pada Milestone M5–M6.
 */
final class DemoData
{
    /**
     * Baris Buku Induk beserta atribut profil yang tampil pada layar detail.
     *
     * @return list<array{nip: string, nama: string, golongan: string, jabatan: string, kode_jabatan: string, tgl_masuk: string, masa_kerja: string, status: string, no_ijazah: string, sertifikasi: int}>
     */
    public static function pegawai(): array
    {
        return [
            [
                'nip' => '9000001',
                'nama' => 'Raka Pratama — Demo',
                'golongan' => '1A',
                'jabatan' => 'Staf Administrasi',
                'kode_jabatan' => 'SK/JBT/DEMO-01',
                'tgl_masuk' => '15/07/2024',
                'masa_kerja' => '2 tahun 4 bulan',
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8912',
                'sertifikasi' => 1,
            ],
            [
                'nip' => '9000002',
                'nama' => 'Dina Lestari — Demo',
                'golongan' => '1A',
                'jabatan' => 'Staf Gudang',
                'kode_jabatan' => 'SK/JBT/DEMO-02',
                'tgl_masuk' => '02/09/2024',
                'masa_kerja' => '2 tahun 2 bulan',
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8913',
                'sertifikasi' => 0,
            ],
            [
                'nip' => '9000003',
                'nama' => 'Sari Wulandari — Demo',
                'golongan' => '1B',
                'jabatan' => 'Staf Administrasi',
                'kode_jabatan' => 'SK/JBT/DEMO-01',
                'tgl_masuk' => '01/12/2026',
                'masa_kerja' => '0 tahun 1 bulan',
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8914',
                'sertifikasi' => 0,
            ],
        ];
    }

    /**
     * Cari satu pegawai berdasarkan NIP; null bila tidak ada (dipetakan ke 404).
     *
     * @return array{nip: string, nama: string, golongan: string, jabatan: string, kode_jabatan: string, tgl_masuk: string, masa_kerja: string, status: string, no_ijazah: string, sertifikasi: int}|null
     */
    public static function pegawaiByNip(string $nip): ?array
    {
        foreach (self::pegawai() as $row) {
            if ($row['nip'] === $nip) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tab profil Buku Induk (SCR-EMP-02).
     *
     * @return list<string>
     */
    public static function profilTabs(): array
    {
        return ['Ringkasan Induk', 'Keluarga & Riwayat (PII)', 'Arsip SK', 'PSDM & Sertifikasi', 'Linimasa Audit'];
    }

    /**
     * Tahapan proses PSDM (DESIGN.md Bagian 5.2).
     *
     * @return list<string>
     */
    public static function tahapanPsdm(): array
    {
        return ['Data Buku Induk (RB-01)', 'Usulan Pelatihan', 'ACC Pimpinan', 'Surat Tugas', 'Arsip Sertifikat'];
    }

    /**
     * Usulan pelatihan yang masih menunggu ACC (SCR-PSD-01/02/03).
     *
     * @return array{id: string, program: string, tanggal: string, status: string, acc: bool, peserta: list<string>}
     */
    public static function usulanPelatihan(): array
    {
        return [
            'id' => 'PLT-901',
            'program' => 'Audit Kepatuhan Administrasi SDM',
            'tanggal' => '02/12/2026',
            'status' => 'Diusulkan',
            'acc' => false,
            'peserta' => [
                'Raka Pratama (9000001)',
                'Dina Lestari (9000002)',
                'Sari Wulandari (9000003)',
                'Budi Santoso (9000004)',
            ],
        ];
    }

    /**
     * Pilihan peserta pelatihan = pegawai aktif pada Buku Induk (RB-01).
     *
     * @return array<string, string>
     */
    public static function pesertaOptions(): array
    {
        $options = [];

        foreach (self::pegawai() as $row) {
            $options[$row['nip']] = $row['nama'].' ('.$row['nip'].')';
        }

        return $options;
    }

    /**
     * Arsip sertifikasi yang sudah tercatat di Buku Induk (SCR-PSD-04 / Dok. 9).
     *
     * @return list<array{kode: string, program: string, tanggal: string, berkas: string}>
     */
    public static function sertifikasi(string $nip = '9000001'): array
    {
        if ($nip !== '9000001') {
            return [];
        }

        return [
            ['kode' => 'SERT-DEMO-001', 'program' => 'Audit Kepatuhan Administrasi SDM', 'tanggal' => '02/12/2026', 'berkas' => 'SERT-DEMO-001.pdf'],
        ];
    }

    /**
     * Nomor Surat Tugas contoh (Dok. 8).
     */
    public static function nomorSuratTugas(): string
    {
        return '001/ST-PSDM/DEMO/2026';
    }
}
