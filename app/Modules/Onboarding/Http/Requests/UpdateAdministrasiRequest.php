<?php

namespace App\Modules\Onboarding\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi keputusan seleksi administrasi dan penjadwalan wawancara oleh HRD.
 */
class UpdateAdministrasiRequest extends FormRequest
{
    /**
     * Hanya HRD yang berwenang menetapkan kelulusan administrasi dan jadwal wawancara.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Jika lulus administrasi, tanggal dan lokasi/tautan wawancara wajib diisi.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'status_administrasi' => ['required', 'string', 'in:Lulus,Gagal'],
            'tgl_wawancara' => ['required_if:status_administrasi,Lulus', 'nullable', 'date'],
            'lokasi_wawancara' => ['required_if:status_administrasi,Lulus', 'nullable', 'string', 'max:150'],
            'catatan_administrasi' => ['nullable', 'string', 'max:500'],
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
            'status_administrasi.required' => 'Keputusan seleksi administrasi wajib dipilih.',
            'status_administrasi.in' => 'Status administrasi harus Lulus atau Gagal.',
            'tgl_wawancara.required_if' => 'Jadwal tanggal & waktu wawancara wajib diisi jika pelamar lulus administrasi.',
            'tgl_wawancara.date' => 'Format tanggal & waktu wawancara tidak valid.',
            'lokasi_wawancara.required_if' => 'Lokasi ruang atau tautan wawancara wajib diisi jika pelamar lulus administrasi.',
            'lokasi_wawancara.max' => 'Lokasi atau tautan wawancara maksimal 150 karakter.',
        ];
    }
}
