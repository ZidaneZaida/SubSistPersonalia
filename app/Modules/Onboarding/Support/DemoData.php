<?php

namespace App\Modules\Onboarding\Support;

/**
 * Data contoh modul Onboarding untuk Sprint FE-2.
 *
 * Seluruh nilai bersifat [CONTOH FIKTIF] (PRD Bagian 9.4) dan hanya dirender
 * pada lingkungan non-produksi. Sumber data nyata adalah tabel `lowongan_kerja`,
 * `pelamar`, `seleksi`, `sk_penerimaan`, `berkas_lengkap` pada Milestone M3–M5.
 */
final class DemoData
{
    /**
     * Daftar lowongan aktif pada portal Oprec publik (SCR-ONB-01).
     *
     * @return list<array{kode: string, judul: string, divisi: string, dibuka: string, pendidikan: string, deskripsi: string}>
     */
    public static function lowongan(): array
    {
        return [
            [
                'kode' => 'LWK-901',
                'judul' => 'Staf Administrasi',
                'divisi' => 'Bagian Umum PT ABC',
                'dibuka' => '15/11/2026',
                'pendidikan' => 'S1',
                'deskripsi' => 'Mengelola dokumentasi administrasi perkantoran, pengarsipan surat, dan pelaporan operasional. Unggah lamaran dalam format PDF.',
            ],
            [
                'kode' => 'LWK-902',
                'judul' => 'Staf Gudang',
                'divisi' => 'Divisi Logistik PT ABC',
                'dibuka' => '18/11/2026',
                'pendidikan' => 'SMA / SMK',
                'deskripsi' => 'Pencatatan keluar-masuk barang dan inventaris gudang. Unggah lamaran dalam format PDF.',
            ],
        ];
    }

    /**
     * Cari satu lowongan berdasarkan kode; null bila tidak ada (dipetakan ke 404).
     *
     * @return array{kode: string, judul: string, divisi: string, dibuka: string, pendidikan: string, deskripsi: string}|null
     */
    public static function lowonganByKode(string $kode): ?array
    {
        foreach (self::lowongan() as $lowongan) {
            if ($lowongan['kode'] === $kode) {
                return $lowongan;
            }
        }

        return null;
    }

    /**
     * Pelamar peserta seleksi untuk satu lowongan (SCR-ONB-04).
     *
     * @return list<array{nama: string, pendidikan: string, berkas: string, status: string, nilai: int|null}>
     */
    public static function pelamar(string $lowonganKode = 'LWK-901'): array
    {
        return [
            ['nama' => 'Sari Wulandari — Demo', 'pendidikan' => 'S1 — Sarjana', 'berkas' => 'Terverifikasi', 'status' => 'Lulus', 'nilai' => 88],
            ['nama' => 'Budi Santoso — Demo', 'pendidikan' => 'S1 — Sarjana', 'berkas' => 'Terverifikasi', 'status' => 'Lulus', 'nilai' => 81],
            ['nama' => 'Rina Kartika — Demo', 'pendidikan' => 'D3 — Diploma', 'berkas' => 'Terverifikasi', 'status' => 'Tidak Lulus', 'nilai' => 54],
            ['nama' => 'Agus Setiawan — Demo', 'pendidikan' => 'SMA', 'berkas' => 'Menunggu', 'status' => 'Menunggu', 'nilai' => null],
        ];
    }

    /**
     * Dokumen SK Penerimaan contoh (SCR-ONB-06) beserta prasyarat guard U-06.
     *
     * @return array{nomor: string, pelamar: string, status_pelamar: string, acc: bool}
     */
    public static function skPenerimaan(): array
    {
        return [
            'nomor' => '001/SK-PEN/DEMO/2026',
            'pelamar' => 'Sari Wulandari — Demo',
            'status_pelamar' => 'Lulus',
            'acc' => false,
        ];
    }

    /**
     * Berkas lengkap pelamar yang menunggu verifikasi → Buku Induk (SCR-ONB-08).
     *
     * @return array{no_ijazah: string, nip_baru: string, sk: string, pelamar: string, jabatan: string, lowongan: string}
     */
    public static function berkasLengkap(): array
    {
        return [
            'no_ijazah' => 'IJZ-DEMO-8912',
            'nip_baru' => '9000003',
            'sk' => '001/SK-PEN/DEMO/2026',
            'pelamar' => 'Sari Wulandari — Demo',
            'jabatan' => 'Staf Administrasi',
            'lowongan' => 'LWK-901',
        ];
    }

    /**
     * Tahapan proses Onboarding sesuai DESIGN.md Bagian 5.1.
     *
     * @return list<string>
     */
    public static function tahapan(): array
    {
        return [
            'Publikasi Oprec',
            'Lamaran & Seleksi',
            'ACC Seleksi',
            'SK 1/2 Rangkap',
            'Verifikasi & Buku Induk',
        ];
    }
}
