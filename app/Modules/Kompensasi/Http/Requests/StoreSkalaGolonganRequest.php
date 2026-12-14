<?php

namespace App\Modules\Kompensasi\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penambahan/pembaruan referensi Skala Golongan oleh HRD (FR-22).
 */
class StoreSkalaGolonganRequest extends FormRequest
{
    /**
     * Hanya HRD yang mengelola data referensi kompensasi.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Aturan validasi kode golongan, pendidikan awal, dan nominal gaji pokok bulanan.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'kode_golongan' => ['required', 'string', 'max:5'],
            'pendidikan_acuan' => ['required', 'string', 'in:SMA/SMK,D3,S1,S2'],
            'gaji_pokok_golongan' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ];
    }
}
