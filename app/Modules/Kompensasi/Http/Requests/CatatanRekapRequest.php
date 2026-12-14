<?php

namespace App\Modules\Kompensasi\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi catatan tertulis wajib dari Pimpinan saat menolak draf rekap gaji untuk revisi.
 */
class CatatanRekapRequest extends FormRequest
{
    /**
     * Hanya Pimpinan yang dapat menolak draf rekap gaji ke status Revisi.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::Executive;
    }

    /**
     * Alasan tertulis wajib diisi.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'catatan_acc' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi Bahasa Indonesia baku.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'catatan_acc.required' => 'Alasan tertulis wajib diisi agar tercatat pada audit log.',
            'catatan_acc.max' => 'Alasan maksimal 1.000 karakter.',
        ];
    }
}
