<?php

namespace App\Modules\Onboarding\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembuatan atau pembaruan lowongan Oprec oleh HRD (Dok. 1, FR-01).
 */
class StoreLowonganRequest extends FormRequest
{
    /**
     * Hanya HRD yang berhak mengelola lowongan Oprec.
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
            'id_divisi' => ['required', 'string', 'max:10', 'exists:divisi,id_divisi'],
            'posisi' => ['required', 'string', 'max:50'],
            'kualifikasi_pendidikan' => ['required', 'string', 'in:SMA/SMK,SMA,SMK,D3,S1,S2'],
            'tgl_buka_oprec' => ['required', 'date'],
            'tgl_tutup_oprec' => ['required', 'date', 'after_or_equal:tgl_buka_oprec'],
            'info_oprec' => ['required', 'string', 'max:3000'],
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
            'id_divisi.required' => 'Divisi penempatan wajib dipilih.',
            'id_divisi.exists' => 'Divisi yang dipilih tidak ditemukan.',
            'posisi.required' => 'Nama posisi jabatan wajib diisi.',
            'posisi.max' => 'Nama posisi maksimal 50 karakter.',
            'kualifikasi_pendidikan.required' => 'Kualifikasi pendidikan minimal wajib dipilih.',
            'tgl_buka_oprec.required' => 'Tanggal buka lowongan wajib diisi.',
            'tgl_tutup_oprec.required' => 'Tanggal tutup lowongan wajib diisi.',
            'tgl_tutup_oprec.after_or_equal' => 'Tanggal tutup tidak boleh sebelum tanggal buka.',
            'info_oprec.required' => 'Deskripsi singkat pekerjaan dan persyaratan wajib diisi.',
        ];
    }
}
