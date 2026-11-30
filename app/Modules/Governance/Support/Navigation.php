<?php

namespace App\Modules\Governance\Support;

/**
 * Sumber tunggal struktur navigasi sidebar per peran (DESIGN.md Bagian 4.2).
 *
 * Menu disusun di server agar peran tidak pernah menerima tautan di luar haknya
 * (prinsip P-01 least privilege UI). Setiap item membawa ID layar DESIGN.md
 * sehingga sprint berikutnya cukup mengganti rute preview dengan rute nyata.
 */
final class Navigation
{
    /**
     * Peran RBAC yang dikenal sistem (ASM-01).
     *
     * @var list<string>
     */
    public const ROLES = ['hr_staff', 'executive', 'payroll_staff', 'sys_admin', 'employee'];

    /**
     * Susunan menu lengkap beserta peran yang diizinkan.
     *
     * @return array<int, array{label: string|null, items: array<int, array{label: string, route: string, screen: string, roles: list<string>}>}>
     */
    public static function definition(): array
    {
        return [
            [
                'label' => null,
                'items' => [
                    ['label' => 'Beranda Operasional', 'route' => 'beranda', 'screen' => 'SCR-CORE-01', 'roles' => self::ROLES],
                ],
            ],
            [
                'label' => 'Modul 1: Onboarding',
                'items' => [
                    ['label' => 'Kelola Lowongan (Oprec)', 'route' => 'onboarding.lowongan', 'screen' => 'SCR-ONB-03', 'roles' => ['hr_staff']],
                    ['label' => 'Pelamar & Penilaian Seleksi', 'route' => 'onboarding.seleksi', 'screen' => 'SCR-ONB-04', 'roles' => ['hr_staff']],
                    ['label' => 'Laporan & ACC Seleksi', 'route' => 'onboarding.laporan-seleksi', 'screen' => 'SCR-ONB-05', 'roles' => ['hr_staff', 'executive']],
                    ['label' => 'SK Penerimaan (1/2 Rangkap)', 'route' => 'onboarding.sk-penerimaan', 'screen' => 'SCR-ONB-06', 'roles' => ['hr_staff']],
                    ['label' => 'Verifikasi Berkas → Induk', 'route' => 'onboarding.verifikasi', 'screen' => 'SCR-ONB-08', 'roles' => ['hr_staff']],
                ],
            ],
            [
                'label' => 'Modul 2: Pegawai & PSDM',
                'items' => [
                    ['label' => 'Buku Induk (s/d 200)', 'route' => 'pegawai.buku-induk', 'screen' => 'SCR-EMP-01', 'roles' => ['hr_staff', 'executive']],
                    ['label' => 'Usulan & ACC Pelatihan', 'route' => 'psdm.pelatihan', 'screen' => 'SCR-PSD-01', 'roles' => ['hr_staff', 'executive']],
                    ['label' => 'Surat Tugas & Sertifikat', 'route' => 'psdm.surat-tugas', 'screen' => 'SCR-PSD-03', 'roles' => ['hr_staff', 'employee']],
                ],
            ],
            [
                'label' => 'Modul 3: Kompensasi',
                'items' => [
                    ['label' => 'SK Jabatan & Golongan', 'route' => 'kompensasi.referensi', 'screen' => 'SCR-KOM-01', 'roles' => ['hr_staff', 'executive']],
                    ['label' => 'Proses Golongan & Gaji Pokok', 'route' => 'kompensasi.gaji-pokok', 'screen' => 'SCR-KOM-02', 'roles' => ['hr_staff']],
                    ['label' => 'Tunjangan & Draf Rekap', 'route' => 'kompensasi.draf-rekap', 'screen' => 'SCR-KOM-03', 'roles' => ['hr_staff']],
                    ['label' => 'Distribusi Rekap di-ACC', 'route' => 'kompensasi.distribusi', 'screen' => 'SCR-KOM-05', 'roles' => ['hr_staff', 'payroll_staff']],
                ],
            ],
            [
                'label' => 'Modul 4: Governance',
                'items' => [
                    ['label' => 'Log Audit & Akses Sensitif', 'route' => 'governance.audit-log', 'screen' => 'SCR-GOV-01', 'roles' => ['sys_admin', 'executive']],
                    ['label' => 'Manajemen Akun & Peran', 'route' => 'governance.pengguna', 'screen' => 'SCR-GOV-02', 'roles' => ['sys_admin']],
                ],
            ],
            [
                'label' => 'Akun',
                'items' => [
                    ['label' => 'Keamanan Akun & MFA', 'route' => 'akun.keamanan', 'screen' => 'SCR-AUTH-03', 'roles' => self::ROLES],
                ],
            ],
        ];
    }

    /**
     * Label peran yang tampil di bilah atas (DESIGN.md Bagian 2.1).
     */
    public static function label(string $role): string
    {
        return match ($role) {
            'hr_staff' => 'Bagian Personalia (HRD)',
            'executive' => 'Pimpinan / Atasan',
            'payroll_staff' => 'Bagian Penggajian',
            'sys_admin' => 'Admin Sistem',
            'employee' => 'Pegawai',
            default => 'Tidak Dikenal',
        };
    }

    /**
     * URL rute internal, diteruskan ke peran pada sesi sekarang bila rute berparameter.
     */
    public static function url(string $routeName, string $role = 'hr_staff'): string
    {
        return route($routeName, ['role' => $role]);
    }

    /**
     * Ambil menu yang boleh dilihat satu peran, tanpa bagian yang kosong.
     *
     * @return array<int, array{label: string|null, items: array<int, array{label: string, route: string, screen: string}>}>
     */
    public static function for(string $role): array
    {
        $sections = [];

        foreach (self::definition() as $section) {
            $items = array_values(array_filter(
                $section['items'],
                static fn (array $item): bool => in_array($role, $item['roles'], true),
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
