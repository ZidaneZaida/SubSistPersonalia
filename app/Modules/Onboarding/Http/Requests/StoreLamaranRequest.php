<?php

namespace App\Modules\Onboarding\Http\Requests;

use App\Modules\Onboarding\Models\LowonganOprec;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pengiriman lamaran publik (Dok. 2, FR-03) dengan CV & berkas PDF <= 5 MB.
 */
class StoreLamaranRequest extends FormRequest
{
    /**
     * Formulir lamaran publik terbuka bagi tamu maupun calon pegawai.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Tolak lowongan yang tidak dikenal atau sudah ditutup dengan 404 sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $code = (string) $this->route('lowongan');

        abort_if(
            ! LowonganOprec::query()->where('id_lowongan', $code)->terbuka()->exists(),
            404,
        );
    }

    /**
     * Aturan validasi sesuai ERD v2 (`nama_pelamar X(100)`, PDF <= 5 MB).
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'pendidikan' => ['required', 'string', 'in:SMA,SMK,D3,S1,S2'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:5120'],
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
            'nama_lengkap.required' => 'Nama lengkap pelamar wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
            'pendidikan.required' => 'Pendidikan terakhir wajib dipilih.',
            'cv.required' => 'Curriculum Vitae (CV) wajib diunggah sebagai syarat lamaran.',
            'cv.mimes' => 'CV harus berformat PDF.',
            'cv.max' => 'Ukuran CV maksimal 5 MB.',
            'berkas.required' => 'Berkas lamaran wajib diunggah.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}
