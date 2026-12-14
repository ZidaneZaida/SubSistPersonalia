<?php

namespace App\Modules\PegawaiPsdm\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi verifikasi sertifikat oleh HRD termasuk permintaan Unggah Ulang wajib alasan (FR-14).
 */
class VerifySertifikatRequest extends FormRequest
{
    /**
     * Hanya HRD yang berhak menetapkan status kelulusan sertifikat.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Alasan wajib diisi saat status ditetapkan `Unggah Ulang` atau `Tidak Lulus`.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'status_kelulusan' => ['required', 'string', 'in:Lulus,Tidak Lulus,Unggah Ulang'],
            'catatan_verifikasi' => ['required_if:status_kelulusan,Unggah Ulang,Tidak Lulus', 'nullable', 'string', 'max:1000'],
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
            'status_kelulusan.required' => 'Keputusan verifikasi sertifikat wajib dipilih.',
            'status_kelulusan.in' => 'Keputusan harus Lulus, Tidak Lulus, atau Unggah Ulang.',
            'catatan_verifikasi.required_if' => 'Alasan wajib diisi apabila meminta Unggah Ulang atau menyatakan Tidak Lulus.',
            'catatan_verifikasi.max' => 'Catatan verifikasi maksimal 1.000 karakter.',
        ];
    }
}
