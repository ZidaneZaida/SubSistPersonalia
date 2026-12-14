<?php

namespace App\Modules\Kompensasi\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi eksekusi perhitungan gaji bulanan 1 bulan kalender (FR-15..18, RB-06).
 */
class ProsesGajiRequest extends FormRequest
{
    /**
     * Hanya HRD yang menjalankan proses kalkulasi gaji pokok & tunjangan jabatan.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Periode `YYYY-MM` wajib diisi.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'periode' => ['required', 'date_format:Y-m'],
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
            'periode.required' => 'Periode rekap wajib diisi.',
            'periode.date_format' => 'Periode harus berformat tahun-bulan (YYYY-MM).',
        ];
    }
}
