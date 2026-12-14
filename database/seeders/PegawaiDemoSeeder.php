<?php

namespace Database\Seeders;

use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use Illuminate\Database\Seeder;

/**
 * Mengisi data contoh awal `buku_induk_pegawai` [CONTOH FIKTIF] pada lingkungan lokal
 * agar fitur Buku Induk & usulan pelatihan PSDM langsung dapat diuji.
 */
class PegawaiDemoSeeder extends Seeder
{
    /**
     * Isi pegawai demo (termasuk NIP `2026001` yang tertaut ke akun `pegawai@pt-abc.test`).
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $rows = [
            [
                'nip' => '2026001',
                'id_pelamar' => null,
                'kode_golongan' => '3A',
                'id_jabatan' => 'JAB-01',
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Raka Pratama — Demo',
                'pendidikan' => 'S1',
                'tgl_masuk_kerja' => now()->subYears(2)->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
            [
                'nip' => '2026002',
                'id_pelamar' => null,
                'kode_golongan' => '2A',
                'id_jabatan' => null,
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Dina Lestari — Demo',
                'pendidikan' => 'D3',
                'tgl_masuk_kerja' => now()->subYear()->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
            [
                'nip' => '2026003',
                'id_pelamar' => null,
                'kode_golongan' => '3A',
                'id_jabatan' => 'JAB-02',
                'id_divisi' => 'DIV-02',
                'nama_pegawai' => 'Hendra Wijaya — Demo',
                'pendidikan' => 'S1',
                'tgl_masuk_kerja' => now()->subYears(4)->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
            [
                'nip' => '2026004',
                'id_pelamar' => null,
                'kode_golongan' => '1A',
                'id_jabatan' => null,
                'id_divisi' => 'DIV-03',
                'nama_pegawai' => 'Budi Santoso — Non-Aktif Demo',
                'pendidikan' => 'SMA',
                'tgl_masuk_kerja' => now()->subYears(3)->toDateString(),
                'status_pegawai' => 'Non-Aktif',
            ],
            [
                'nip' => '2026005',
                'id_pelamar' => 'PLM-2026-0001',
                'kode_golongan' => '3A',
                'id_jabatan' => 'JAB-01',
                'id_divisi' => 'DIV-01',
                'nama_pegawai' => 'Ayu Rahmawati — Demo',
                'pendidikan' => 'S1',
                'tgl_masuk_kerja' => now()->subMonths(6)->startOfMonth()->toDateString(),
                'status_pegawai' => 'Aktif',
            ],
        ];

        foreach ($rows as $row) {
            BukuIndukPegawai::query()->updateOrCreate(
                ['nip' => $row['nip']],
                $row,
            );
        }
    }
}
