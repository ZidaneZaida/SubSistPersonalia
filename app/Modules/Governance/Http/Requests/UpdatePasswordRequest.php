<?php

namespace App\Modules\Governance\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembaruan kata sandi pengguna pada layar Keamanan Akun (SCR-AUTH-03).
 */
class UpdatePasswordRequest extends FormRequest
{
    /**
     * Hanya pengguna terautentikasi yang mengubah kata sandinya sendiri.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan kata sandi baru minimal 12 karakter (OWASP ASVS L2).
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'max:255', 'confirmed', 'different:current_password'],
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
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ];
    }
}
