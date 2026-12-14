<?php

namespace App\Modules\PegawaiPsdm\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi unggahan bukti pelatihan & sertifikat ke disk `private` (Dok. 9, FR-13).
 */
class StoreSertifikatRequest extends FormRequest
{
    /**
     * Otorisasi per baris dicek lebih ketat di Policy controller (`uploadCertificate`).
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi `no_sertifikat X(50)`, `nama_sertifikasi X(100)`, & file PDF/JPG/PNG <= 5 MB.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'id_riwayat' => ['required', 'string', 'max:20', 'exists:riwayat_sertifikasi,id_riwayat'],
            'no_sertifikat' => ['required', 'string', 'max:50'],
            'nama_sertifikasi' => ['required', 'string', 'max:100'],
            'tgl_sertifikat' => ['required', 'date'],
            'sertifikat' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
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
            'id_riwayat.required' => 'Surat Tugas terkait wajib dipilih.',
            'id_riwayat.exists' => 'Data Surat Tugas tidak ditemukan.',
            'no_sertifikat.required' => 'Nomor sertifikat wajib diisi.',
            'no_sertifikat.max' => 'Nomor sertifikat maksimal 50 karakter.',
            'nama_sertifikasi.required' => 'Nama sertifikasi / kualifikasi wajib diisi.',
            'nama_sertifikasi.max' => 'Nama sertifikasi maksimal 100 karakter.',
            'tgl_sertifikat.required' => 'Tanggal terbit sertifikat wajib diisi.',
            'sertifikat.required' => 'Berkas bukti pelatihan atau sertifikat wajib diunggah.',
            'sertifikat.mimes' => 'Berkas sertifikat harus berformat PDF, JPG, atau PNG.',
            'sertifikat.max' => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}
