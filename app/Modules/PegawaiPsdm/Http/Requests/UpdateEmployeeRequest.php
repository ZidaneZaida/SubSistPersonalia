<?php

namespace App\Modules\PegawaiPsdm\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi mutasi data master pegawai pada Buku Induk oleh HRD (FR-09, FR-23).
 */
class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Hanya HRD yang berhak memperbarui data mutasi Buku Induk.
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
            'kode_golongan' => ['required', 'string', 'max:5', 'exists:skala_golongan,kode_golongan'],
            'id_jabatan' => ['nullable', 'string', 'max:10', 'exists:sk_jabatan,id_jabatan'],
            'pendidikan' => ['required', 'string', 'in:SMA,SMK,SMA/SMK,D3,S1,S2'],
            'status_pegawai' => ['required', 'string', 'in:Aktif,Non-Aktif'],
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
            'kode_golongan.required' => 'Golongan wajib dipilih.',
            'kode_golongan.exists' => 'Kode golongan tidak terdaftar.',
            'id_jabatan.exists' => 'SK jabatan tidak terdaftar.',
            'pendidikan.required' => 'Pendidikan terakhir wajib dipilih.',
            'status_pegawai.required' => 'Status pegawai wajib dipilih.',
            'status_pegawai.in' => 'Status pegawai hanya Aktif atau Non-Aktif.',
        ];
    }
}
