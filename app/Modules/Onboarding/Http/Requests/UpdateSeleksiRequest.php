<?php

namespace App\Modules\Onboarding\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penilaian seleksi oleh HRD (FR-05).
 */
class UpdateSeleksiRequest extends FormRequest
{
    /**
     * Hanya HRD yang mencatat nilai dan status seleksi.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Aturan rentang nilai 0..100 dan enum status seleksi.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'nilai_tes_wawancara' => ['required', 'numeric', 'min:0', 'max:100'],
            'status_seleksi' => ['required', 'string', 'in:Proses,Lulus,Gagal'],
            'catatan_wawancara' => ['nullable', 'string', 'max:1000'],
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
            'nilai_tes_wawancara.required' => 'Nilai tes & wawancara wajib diisi.',
            'nilai_tes_wawancara.numeric' => 'Nilai harus berupa angka.',
            'nilai_tes_wawancara.min' => 'Nilai minimal 0.',
            'nilai_tes_wawancara.max' => 'Nilai maksimal 100.',
            'status_seleksi.required' => 'Status hasil seleksi wajib dipilih.',
            'status_seleksi.in' => 'Status seleksi harus Proses, Lulus, atau Gagal.',
            'catatan_wawancara.max' => 'Catatan hasil wawancara maksimal 1.000 karakter.',
        ];
    }
}
