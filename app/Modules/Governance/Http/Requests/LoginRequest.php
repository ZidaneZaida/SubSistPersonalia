<?php

namespace App\Modules\Governance\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi kredensial masuk melalui Email atau NIP (SCR-AUTH-01).
 *
 * Pesan sengaja tidak menyebut field mana yang salah agar tidak
 * membocorkan keberadaan akun (OWASP ASVS 5.0 L2, prinsip P-06).
 */
class LoginRequest extends FormRequest
{
    /**
     * Layar masuk bersifat publik bagi tamu.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi kredensial.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'identity' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:12', 'max:255'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Pesan Bahasa Indonesia baku yang tidak mengungkap detail akun.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identity.required' => 'Email atau NIP wajib diisi.',
            'identity.max' => 'Email atau NIP maksimal 100 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 12 karakter (OWASP ASVS L2).',
        ];
    }
}
