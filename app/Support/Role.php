<?php

namespace App\Support;

/**
 * Peran RBAC subsistem Personalia (DESIGN.md Bagian 2.1, ASM-01).
 *
 * Satu sumber kebenaran untuk label tampilan, kewajiban MFA, dan daftar peran
 * yang diizinkan pada middleware `role:`. Nilai `value` dicocokkan dengan
 * kolom `users.role` sehingga tidak ada string peran yang tersebar di kode.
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
            self::Executive => 'Pimpinan / Atasan',
            self::PayrollStaff => 'Bagian Penggajian',
            self::SysAdmin => 'Admin Sistem',
        };
    }

    /**
     * MFA wajib bagi peran berisiko tinggi (NFR-02, ASM-03).
     */
    public function requiresMfa(): bool
    {
        return match ($this) {
            self::HrStaff, self::Executive, self::PayrollStaff, self::SysAdmin => true,
            self::Employee, self::Applicant => false,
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
     * Peran yang wajib MFA sebagai daftar nilai.
     *
     * @return list<string>
     */
    public static function mfaRequiredValues(): array
    {
        return array_values(array_map(
            static fn (self $role): string => $role->value,
            array_filter(self::cases(), static fn (self $role): bool => $role->requiresMfa()),
        ));
    }

    /**
     * Ubah nilai string menjadi enum; null bila tidak dikenal.
     */
    public static function fromValue(string $value): ?self
    {
        return self::tryFrom($value);
    }
}
