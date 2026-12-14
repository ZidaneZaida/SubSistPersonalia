<?php

namespace App\Modules\Onboarding\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi unggah berkas lengkap calon pegawai (Dok. 5, FR-08).
 *
 * Sesuai RB-10: tidak mengumpulkan data anggota keluarga/KK di subsistem ini.
 */
class StoreBerkasLengkapRequest extends FormRequest
{
    /**
     * Otorisasi dikendalikan middleware `signed` pada rute.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi `no_ijazah X(50)`, `riwayat_kerja_awal`, & PDF <= 5 MB.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'no_ijazah' => ['required', 'string', 'max:50'],
            'riwayat_kerja_awal' => ['nullable', 'string', 'max:2000'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:5120'],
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
            'no_ijazah.required' => 'Nomor ijazah wajib diisi.',
            'no_ijazah.max' => 'Nomor ijazah maksimal 50 karakter.',
            'riwayat_kerja_awal.max' => 'Riwayat kerja awal maksimal 2.000 karakter.',
            'berkas.required' => 'Berkas lengkap PDF wajib diunggah.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}
