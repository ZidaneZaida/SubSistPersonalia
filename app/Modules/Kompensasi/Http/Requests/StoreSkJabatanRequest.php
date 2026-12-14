<?php

namespace App\Modules\Kompensasi\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penambahan/pembaruan SK Jabatan dan tunjangan jabatan oleh HRD (Dok. 10, FR-22).
 */
class StoreSkJabatanRequest extends FormRequest
{
    /**
     * Hanya HRD yang mengelola SK Jabatan.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Aturan validasi sesuai panjang X(n) ERD v2.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'id_jabatan' => ['required', 'string', 'max:10'],
            'id_divisi' => ['required', 'string', 'max:10', 'exists:divisi,id_divisi'],
            'no_sk_jabatan' => ['required', 'string', 'max:30'],
            'nama_jabatan' => ['required', 'string', 'max:50'],
            'nominal_tunjangan_jabatan' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'tgl_berlaku' => ['required', 'date'],
        ];
    }
}
