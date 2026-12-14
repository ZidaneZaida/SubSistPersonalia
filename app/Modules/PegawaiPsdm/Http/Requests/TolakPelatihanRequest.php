<?php

namespace App\Modules\PegawaiPsdm\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penolakan usulan rencana pelatihan oleh Pimpinan dengan catatan wajib (FR-11).
 */
class TolakPelatihanRequest extends FormRequest
{
    /**
     * Hanya Pimpinan yang berhak menolak atau mengembalikan usulan pelatihan.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::Executive;
    }

    /**
     * Catatan penolakan wajib diisi agar HRD dapat merevisi rencana pelatihan.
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
            'catatan_acc.required' => 'Catatan alasan penolakan wajib diisi untuk dikembalikan ke HRD.',
            'catatan_acc.max' => 'Catatan penolakan maksimal 1.000 karakter.',
        ];
    }
}
