<?php

namespace App\Modules\Governance\Support;

use App\Support\Role;

/**
 * Sumber tunggal struktur navigasi sidebar per peran (DESIGN.md Bagian 4.2).
 *
 * Menu disusun di server agar peran tidak pernah menerima tautan di luar haknya
 * (prinsip P-01 least privilege UI). Peran diambil dari enum `Role` sehingga
 * tidak ada string peran yang tersebar di kode tampilan.
 */
final class Navigation
{
    /**
     * Susunan menu lengkap beserta peran yang diizinkan.
     *
     * @return array<int, array{label: string|null, items: array<int, array{label: string, route: string, screen: string, roles: list<string>}>}>
     */
    public static function definition(): array
    {
        $all = Role::values();

        return [
            [
                'label' => null,
                'items' => [
                    ['label' => 'Beranda Operasional', 'route' => 'beranda', 'screen' => 'SCR-CORE-01', 'roles' => $all],
                ],
            ],
            [
                'label' => 'Modul 1: Onboarding',
                'items' => [
                    ['label' => 'Kelola Lowongan (Oprec)', 'route' => 'onboarding.lowongan', 'screen' => 'SCR-ONB-03', 'roles' => [Role::HrStaff->value]],
                    ['label' => 'Pelamar & Penilaian Seleksi', 'route' => 'onboarding.seleksi', 'screen' => 'SCR-ONB-04', 'roles' => [Role::HrStaff->value]],
                    ['label' => 'Laporan & ACC Seleksi', 'route' => 'onboarding.laporan-seleksi', 'screen' => 'SCR-ONB-05', 'roles' => [Role::HrStaff->value, Role::Executive->value]],
                    ['label' => 'SK Penerimaan (1/2 Rangkap)', 'route' => 'onboarding.sk-penerimaan', 'screen' => 'SCR-ONB-06', 'roles' => [Role::HrStaff->value]],
                    ['label' => 'Verifikasi Berkas → Induk', 'route' => 'onboarding.verifikasi', 'screen' => 'SCR-ONB-08', 'roles' => [Role::HrStaff->value]],
                ],
            ],
            [
                'label' => 'Modul 2: Pegawai & PSDM',
                'items' => [
                    ['label' => 'Buku Induk (s/d 200)', 'route' => 'pegawai.buku-induk', 'screen' => 'SCR-EMP-01', 'roles' => [Role::HrStaff->value, Role::Executive->value]],
                    ['label' => 'Usulan Pelatihan (PSDM)', 'route' => 'psdm.pelatihan', 'screen' => 'SCR-PSD-01', 'roles' => [Role::HrStaff->value]],
                    ['label' => 'Usulan & ACC Pelatihan', 'route' => 'psdm.acc-pelatihan', 'screen' => 'SCR-PSD-02', 'roles' => [Role::Executive->value]],
                    ['label' => 'Surat Tugas Pelatihan', 'route' => 'psdm.surat-tugas', 'screen' => 'SCR-PSD-03', 'roles' => [Role::HrStaff->value, Role::Employee->value]],
                    ['label' => 'Bukti & Arsip Sertifikat', 'route' => 'psdm.arsip-sertifikat', 'screen' => 'SCR-PSD-04', 'roles' => [Role::HrStaff->value, Role::Employee->value]],
                ],
            ],
            [
                'label' => 'Modul 3: Kompensasi',
                'items' => [
                    ['label' => 'SK Jabatan & Golongan', 'route' => 'kompensasi.referensi', 'screen' => 'SCR-KOM-01', 'roles' => [Role::HrStaff->value, Role::Executive->value]],
                    ['label' => 'Proses Golongan & Gaji Pokok', 'route' => 'kompensasi.gaji-pokok', 'screen' => 'SCR-KOM-02', 'roles' => [Role::HrStaff->value]],
                    ['label' => 'Tunjangan & Draf Rekap', 'route' => 'kompensasi.draf-rekap', 'screen' => 'SCR-KOM-03', 'roles' => [Role::HrStaff->value]],
                    ['label' => 'Persetujuan (ACC) Rekap', 'route' => 'kompensasi.acc-rekap', 'screen' => 'SCR-KOM-04', 'roles' => [Role::Executive->value]],
                    ['label' => 'Distribusi Rekap di-ACC', 'route' => 'kompensasi.distribusi', 'screen' => 'SCR-KOM-05', 'roles' => [Role::HrStaff->value, Role::PayrollStaff->value]],
                ],
            ],
            [
                'label' => 'Modul 4: Governance',
                'items' => [
                    ['label' => 'Log Audit & Akses Sensitif', 'route' => 'governance.audit-log', 'screen' => 'SCR-GOV-01', 'roles' => [Role::SysAdmin->value, Role::Executive->value]],
                    ['label' => 'Manajemen Akun & Peran', 'route' => 'governance.pengguna', 'screen' => 'SCR-GOV-02', 'roles' => [Role::SysAdmin->value]],
                ],
            ],
            [
                'label' => 'Akun',
                'items' => [
                    ['label' => 'Keamanan Akun & MFA', 'route' => 'akun.keamanan', 'screen' => 'SCR-AUTH-03', 'roles' => $all],
                ],
            ],
        ];
    }

    /**
     * Ambil menu yang boleh dilihat satu peran, tanpa bagian yang kosong.
     *
     * @return array<int, array{label: string|null, items: array<int, array{label: string, route: string, screen: string}>}>
     */
    public static function for(Role|string $role): array
    {
        $roleValue = $role instanceof Role ? $role->value : $role;
        $sections = [];

        foreach (self::definition() as $section) {
            $items = array_values(array_filter(
                $section['items'],
                static fn (array $item): bool => in_array($roleValue, $item['roles'], true),
            ));

            if ($items === []) {
                continue;
            }

            $sections[] = [
                'label' => $section['label'],
                'items' => array_map(
                    static fn (array $item): array => [
                        'label' => $item['label'],
                        'route' => $item['route'],
                        'screen' => $item['screen'],
                    ],
                    $items,
                ),
            ];
        }

        return $sections;
    }
}
