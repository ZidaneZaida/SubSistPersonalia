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
     * Mencakup seluruh jenjang pendidikan (SMA/SMK, D3, S1, S2), variasi
     * masa kerja, dan seluruh 4 tingkatan jabatan untuk demo kompensasi.
     *
     * @return list<array{nip: string, nama: string, pendidikan: string, golongan: string, jabatan: string, tingkatan_jabatan: string, kode_jabatan: string, tgl_masuk: string, masa_kerja: string, masa_kerja_tahun: int, status: string, no_ijazah: string, sertifikasi: int}>
     */
    public static function pegawai(): array
    {
        return [
            [
                'nip' => '9000001',
                'nama' => 'Raka Pratama — Demo',
                'pendidikan' => 'SMA/SMK',
                'golongan' => '1A',
                'jabatan' => 'Staf Administrasi',
                'tingkatan_jabatan' => 'Tingkat 1 — Pelaksana / Staf',
                'kode_jabatan' => 'SK/JBT/2026/002',
                'tgl_masuk' => '15/07/2024',
                'masa_kerja' => '2 tahun 4 bulan',
                'masa_kerja_tahun' => 2,
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8912',
                'sertifikasi' => 1,
            ],
            [
                'nip' => '9000002',
                'nama' => 'Dina Lestari — Demo',
                'pendidikan' => 'SMA/SMK',
                'golongan' => '1A',
                'jabatan' => 'Staf Gudang',
                'tingkatan_jabatan' => 'Tingkat 1 — Pelaksana / Staf',
                'kode_jabatan' => 'SK/JBT/2026/001',
                'tgl_masuk' => '02/09/2024',
                'masa_kerja' => '2 tahun 2 bulan',
                'masa_kerja_tahun' => 2,
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8913',
                'sertifikasi' => 0,
            ],
            [
                'nip' => '9000003',
                'nama' => 'Sari Wulandari — Demo',
                'pendidikan' => 'SMA/SMK',
                'golongan' => '1B',
                'jabatan' => 'Staf Administrasi',
                'tingkatan_jabatan' => 'Tingkat 1 — Pelaksana / Staf',
                'kode_jabatan' => 'SK/JBT/2026/002',
                'tgl_masuk' => '10/06/2022',
                'masa_kerja' => '4 tahun 5 bulan',
                'masa_kerja_tahun' => 4,
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8914',
                'sertifikasi' => 0,
            ],
            [
                'nip' => '9000004',
                'nama' => 'Budi Santoso — Demo',
                'pendidikan' => 'D3',
                'golongan' => '2B',
                'jabatan' => 'Koordinator Operasional',
                'tingkatan_jabatan' => 'Tingkat 2 — Supervisor / Koordinator',
                'kode_jabatan' => 'SK/JBT/2026/003',
                'tgl_masuk' => '03/03/2021',
                'masa_kerja' => '5 tahun 8 bulan',
                'masa_kerja_tahun' => 5,
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8915',
                'sertifikasi' => 1,
            ],
            [
                'nip' => '9000005',
                'nama' => 'Hendra Wijaya — Demo',
                'pendidikan' => 'S1',
                'golongan' => '3C',
                'jabatan' => 'Kepala Bagian Keuangan',
                'tingkatan_jabatan' => 'Tingkat 3 — Kepala Bagian',
                'kode_jabatan' => 'SK/JBT/2026/004',
                'tgl_masuk' => '12/01/2019',
                'masa_kerja' => '7 tahun 10 bulan',
                'masa_kerja_tahun' => 7,
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8916',
                'sertifikasi' => 2,
            ],
            [
                'nip' => '9000006',
                'nama' => 'Ratna Kusuma — Demo',
                'pendidikan' => 'S2',
                'golongan' => '4D',
                'jabatan' => 'Kepala Divisi Personalia',
                'tingkatan_jabatan' => 'Tingkat 4 — Manajer / Kepala Divisi',
                'kode_jabatan' => 'SK/JBT/2026/005',
                'tgl_masuk' => '01/04/2015',
                'masa_kerja' => '11 tahun 7 bulan',
                'masa_kerja_tahun' => 11,
                'status' => 'Aktif',
                'no_ijazah' => 'IJZ-DEMO-8917',
                'sertifikasi' => 2,
            ],
        ];
    }

    /**
     * Cari satu pegawai berdasarkan NIP; null bila tidak ada (dipetakan ke 404).
     *
     * @return array{nip: string, nama: string, pendidikan: string, golongan: string, jabatan: string, tingkatan_jabatan: string, kode_jabatan: string, tgl_masuk: string, masa_kerja: string, masa_kerja_tahun: int, status: string, no_ijazah: string, sertifikasi: int}|null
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
        return match ($nip) {
            '9000001' => [
                ['kode' => 'SERT-DEMO-001', 'program' => 'Audit Kepatuhan Administrasi SDM', 'tanggal' => '02/12/2026', 'berkas' => 'SERT-DEMO-001.pdf'],
            ],
            '9000004' => [
                ['kode' => 'SERT-DEMO-002', 'program' => 'Manajemen Gudang & Logistik Terpadu', 'tanggal' => '14/09/2025', 'berkas' => 'SERT-DEMO-002.pdf'],
            ],
            '9000005' => [
                ['kode' => 'SERT-DEMO-003', 'program' => 'Pelaporan Penggajian & Rekonsiliasi', 'tanggal' => '19/05/2025', 'berkas' => 'SERT-DEMO-003.pdf'],
                ['kode' => 'SERT-DEMO-004', 'program' => 'Pengendalian Internal Keuangan Perusahaan', 'tanggal' => '11/10/2026', 'berkas' => 'SERT-DEMO-004.pdf'],
            ],
            '9000006' => [
                ['kode' => 'SERT-DEMO-005', 'program' => 'Kepemimpinan Strategis & Tata Kelola SDM', 'tanggal' => '21/03/2025', 'berkas' => 'SERT-DEMO-005.pdf'],
                ['kode' => 'SERT-DEMO-006', 'program' => 'Kepatuhan UU PDP No. 27 Tahun 2022', 'tanggal' => '08/08/2026', 'berkas' => 'SERT-DEMO-006.pdf'],
            ],
            default => [],
        };
    }

    /**
     * Nomor Surat Tugas contoh (Dok. 8).
     */
    public static function nomorSuratTugas(): string
    {
        return '001/ST-PSDM/DEMO/2026';
    }
}
