<?php

namespace App\Modules\Governance\Support;

/**
 * Data contoh log audit untuk Sprint FE-5 (SCR-GOV-01).
 *
 * Log audit bersifat append-only & immutable (DESIGN.md Bagian 11.3):
 * tidak ada operasi ubah/hapus, dan isi PII tidak pernah ditulis mentah —
 * hanya jenis peristiwa, aktor, dan sasaran berupa ID.
 */
final class AuditDemoData
{
    /**
     * Peristiwa audit terbaru, terurut menurun berdasarkan waktu.
     *
     * @return list<array{at: string, actor: string, event: string, target: string}>
     */
    public static function events(): array
    {
        return [
            ['at' => '30/11/2026 11:30 WIB', 'actor' => 'Pimpinan', 'event' => 'ACC Rekap Gaji', 'target' => 'RKP-2026-Q4'],
            ['at' => '30/11/2026 10:15 WIB', 'actor' => 'HRD', 'event' => 'Ajukan Draf Rekap', 'target' => 'RKP-2026-Q4'],
            ['at' => '30/11/2026 09:40 WIB', 'actor' => 'HRD', 'event' => 'Proses Golongan & Gaji Pokok', 'target' => 'RKP-2026-Q4'],
            ['at' => '30/11/2026 09:12 WIB', 'actor' => 'HRD', 'event' => 'Klik Tampilkan PII', 'target' => 'Pegawai 9000001'],
            ['at' => '30/11/2026 08:05 WIB', 'actor' => 'Admin Sistem', 'event' => 'Reset MFA', 'target' => 'Akun 9000002'],
            ['at' => '29/11/2026 16:48 WIB', 'actor' => 'Pimpinan', 'event' => 'Masuk Sistem (MFA)', 'target' => 'Sesi 7f31'],
        ];
    }

    /**
     * Kolom tabel log audit; sengaja tanpa kolom nilai PII.
     *
     * @return array<string, array{label: string, mono?: bool, align?: string}>
     */
    public static function columns(): array
    {
        return [
            'at' => ['label' => 'Waktu', 'mono' => true],
            'actor' => ['label' => 'Aktor'],
            'event' => ['label' => 'Peristiwa'],
            'target' => ['label' => 'Sasaran (ID)', 'mono' => true],
        ];
    }

    /**
     * Akun internal beserta peran RBAC-nya (SCR-GOV-02).
     *
     * @return list<array{nip: string, nama: string, peran: string, mfa: string, status: string}>
     */
    public static function akun(): array
    {
        return [
            ['nip' => '9000001', 'nama' => 'Raka Pratama — Demo', 'peran' => 'Bagian Personalia (HRD)', 'mfa' => 'Aktif', 'status' => 'Aktif'],
            ['nip' => '9000002', 'nama' => 'Dina Lestari — Demo', 'peran' => 'Bagian Penggajian', 'mfa' => 'Belum', 'status' => 'Aktif'],
            ['nip' => '9000003', 'nama' => 'Sari Wulandari — Demo', 'peran' => 'Pimpinan / Atasan', 'mfa' => 'Aktif', 'status' => 'Aktif'],
            ['nip' => '9000004', 'nama' => 'Agus Setiawan — Demo', 'peran' => 'Admin Sistem', 'mfa' => 'Aktif', 'status' => 'Nonaktif'],
        ];
    }

    /**
     * Pilihan peran yang dapat diberikan Admin Sistem.
     *
     * @return array<string, string>
     */
    public static function peranOptions(): array
    {
        return [
            'hr_staff' => 'Bagian Personalia (HRD)',
            'payroll_staff' => 'Bagian Penggajian',
            'executive' => 'Pimpinan / Atasan',
            'sys_admin' => 'Admin Sistem',
            'employee' => 'Pegawai',
        ];
    }
}
