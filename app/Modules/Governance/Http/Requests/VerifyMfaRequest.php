<?php

namespace App\Modules\Governance\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi tantangan MFA TOTP 6 digit (SCR-AUTH-02).
 */
class VerifyMfaRequest extends FormRequest
{
    /**
     * Tantangan MFA hanya dapat diakses pemegang sesi pra-MFA.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Kode wajib tepat 6 digit angka.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'digits:6'],
        ];
    }

    /**
     * Pesan kesalahan yang terhubung ke field kode.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode verifikasi wajib diisi.',
            'code.digits' => 'Kode verifikasi harus tepat 6 digit angka.',
        ];
    }
}
