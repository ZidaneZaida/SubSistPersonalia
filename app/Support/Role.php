<?php

namespace App\Support;

/**
 * Peran RBAC subsistem Personalia (DESIGN.md Bagian 2.1, ASM-01).
 *
 * Satu sumber kebenaran untuk label tampilan dan daftar peran yang diizinkan
 * pada middleware `role:`. Nilai `value` dicocokkan dengan kolom `users.role`
 * sehingga tidak ada string peran yang tersebar di kode.
 */
enum Role: string
{
    case Applicant = 'applicant';
    case Employee = 'employee';
    case HrStaff = 'hr_staff';
    case Executive = 'executive';
    case PayrollStaff = 'payroll_staff';
    case SysAdmin = 'sys_admin';

    /**
     * Label Bahasa Indonesia baku untuk bilah atas & dokumen.
     */
    public function label(): string
    {
        return match ($this) {
            self::Applicant => 'Calon Pegawai',
            self::Employee => 'Pegawai',
            self::HrStaff => 'Bagian Personalia (HRD)',
            self::Executive => 'Pimpinan',
            self::PayrollStaff => 'Bagian Penggajian',
            self::SysAdmin => 'Admin Sistem',
        };
    }

    /**
     * Peran yang memakai shell aplikasi internal (sidebar 248px).
     */
    public function usesInternalShell(): bool
    {
        return $this !== self::Applicant;
    }

    /**
     * Daftar seluruh nilai peran, dipakai `whereIn` pada routing & validasi.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }

    /**
     * Ubah nilai string menjadi enum; null bila tidak dikenal.
     */
    public static function fromValue(string $value): ?self
    {
        return self::tryFrom($value);
    }
}
