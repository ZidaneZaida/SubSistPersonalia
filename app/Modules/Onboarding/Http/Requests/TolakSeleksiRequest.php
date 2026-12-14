<?php

namespace App\Modules\Onboarding\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penolakan laporan seleksi oleh Pimpinan dengan catatan wajib (FR-06).
 */
class TolakSeleksiRequest extends FormRequest
{
    /**
     * Hanya Pimpinan yang berwenang menolak / meminta revisi hasil seleksi.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::Executive;
    }

    /**
     * Alasan penolakan wajib diisi agar HRD tahu bagian yang harus diperbaiki.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'catatan_acc_seleksi' => ['required', 'string', 'max:1000'],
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
            'catatan_acc_seleksi.required' => 'Catatan alasan penolakan wajib diisi untuk dikembalikan ke HRD.',
            'catatan_acc_seleksi.max' => 'Catatan penolakan maksimal 1.000 karakter.',
        ];
    }
}
