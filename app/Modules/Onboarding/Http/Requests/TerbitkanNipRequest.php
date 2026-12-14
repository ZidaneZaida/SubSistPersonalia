<?php

namespace App\Modules\Onboarding\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi penetapan NIP dan pencatatan Buku Induk Pegawai oleh HRD (Dok. 6, FR-09).
 */
class TerbitkanNipRequest extends FormRequest
{
    /**
     * Hanya HRD yang berhak menerbitkan NIP ke Buku Induk Pegawai.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Aturan validasi `nip X(20)` unik dan referensi golongan/jabatan valid.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'nip' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-]+$/', 'unique:buku_induk_pegawai,nip'],
            'kode_golongan' => ['required', 'string', 'max:5', 'exists:skala_golongan,kode_golongan'],
            'id_jabatan' => ['nullable', 'string', 'max:10', 'exists:sk_jabatan,id_jabatan'],
            'tgl_masuk_kerja' => ['required', 'date'],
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
            'nip.required' => 'NIP baru wajib diisi.',
            'nip.max' => 'NIP maksimal 20 karakter.',
            'nip.regex' => 'NIP hanya boleh berisi huruf, angka, atau tanda hubung.',
            'nip.unique' => 'NIP tersebut sudah digunakan oleh pegawai lain.',
            'kode_golongan.required' => 'Kode golongan awal wajib dipilih.',
            'kode_golongan.exists' => 'Kode golongan tidak terdaftar.',
            'id_jabatan.exists' => 'SK jabatan yang dipilih tidak terdaftar.',
            'tgl_masuk_kerja.required' => 'Tanggal masuk kerja wajib diisi.',
        ];
    }
}
