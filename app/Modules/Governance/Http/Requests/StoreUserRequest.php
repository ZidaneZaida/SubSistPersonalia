<?php

namespace App\Modules\Governance\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembuatan akun internal dan penetapan peran RBAC oleh Admin Sistem (SCR-GOV-02).
 */
class StoreUserRequest extends FormRequest
{
    /**
     * Hanya Admin Sistem yang boleh membuat akun RBAC.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::SysAdmin;
    }

    /**
     * Aturan validasi selaras batas panjang X(n) ERD dan OWASP ASVS L2.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-]+$/', 'unique:users,nip'],
            'role' => ['required', 'string', 'in:'.implode(',', Role::values())],
            'password' => ['required', 'string', 'min:12', 'max:255'],
        ];
    }

    /**
     * Pesan validasi Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap pengguna wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email perusahaan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah terdaftar pada akun lain.',
            'nip.max' => 'NIP maksimal 20 karakter.',
            'nip.regex' => 'NIP hanya boleh berisi huruf, angka, atau tanda hubung.',
            'nip.unique' => 'NIP sudah tertaut pada akun lain.',
            'role.required' => 'Peran RBAC wajib dipilih.',
            'role.in' => 'Peran RBAC yang dipilih tidak dikenal sistem.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min' => 'Kata sandi awal minimal 12 karakter (OWASP ASVS L2).',
        ];
    }
}
