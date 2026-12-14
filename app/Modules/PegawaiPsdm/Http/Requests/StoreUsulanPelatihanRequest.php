<?php

namespace App\Modules\PegawaiPsdm\Http\Requests;

use App\Support\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi usulan rencana pelatihan PSDM oleh HRD (Dok. 7, FR-10, RB-01).
 */
class StoreUsulanPelatihanRequest extends FormRequest
{
    /**
     * Hanya HRD yang berhak mengajukan usulan rencana pelatihan.
     */
    public function authorize(): bool
    {
        return $this->user()?->roleEnum() === Role::HrStaff;
    }

    /**
     * Validasi nama program `X(150)`, tanggal pelatihan, & peserta wajib berasal dari Buku Induk Aktif.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'program' => ['required', 'string', 'max:150'],
            'tgl_pelatihan' => ['required', 'date'],
            'peserta' => ['required', 'array', 'min:1', 'max:200'],
            'peserta.*' => [
                'required',
                'string',
                'max:20',
                'distinct',
                Rule::exists('buku_induk_pegawai', 'nip')->where('status_pegawai', 'Aktif'),
            ],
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
            'program.required' => 'Nama program pelatihan wajib diisi.',
            'program.max' => 'Nama program maksimal 150 karakter.',
            'tgl_pelatihan.required' => 'Tanggal pelaksanaan pelatihan wajib diisi.',
            'peserta.required' => 'Pilih minimal satu peserta dari Buku Induk Aktif.',
            'peserta.*.exists' => 'Peserta harus berasal dari Buku Induk Aktif (RB-01).',
            'peserta.*.distinct' => 'Terdapat NIP peserta duplikat pada daftar usulan.',
        ];
    }
}
