<?php

namespace App\Modules\Onboarding\Http\Controllers;

use App\Modules\Onboarding\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Formulir lamaran publik untuk satu lowongan (SCR-ONB-02).
 *
 * Unggahan berkas belum disimpan: penyimpanan PDF ke disk `private`
 * (5 MB, mimes:pdf) diimplementasikan pada Milestone M3.
 */
class ApplicationController
{
    /**
     * Tampilkan formulir lamaran. Kode lowongan tak dikenal → 404.
     */
    public function create(string $lowongan): View|Response
    {
        $data = DemoData::lowonganByKode($lowongan);

        abort_if($data === null, 404);

        return view('oprec.form-lamaran', [
            'lowongan' => $data,
        ]);
    }

    /**
     * Validasi isian lamaran tanpa menyimpan berkas.
     */
    public function store(Request $request, string $lowongan): RedirectResponse
    {
        abort_if(DemoData::lowonganByKode($lowongan) === null, 404);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'pendidikan' => ['required', 'string', 'in:SMA,SMK,D3,S1,S2'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap pelamar wajib diisi.',
            'pendidikan.required' => 'Pendidikan terakhir wajib dipilih.',
            'cv.required' => 'Curriculum Vitae (CV) wajib diunggah sebagai syarat lamaran.',
            'cv.mimes' => 'CV harus berformat PDF.',
            'cv.max' => 'Ukuran CV maksimal 5 MB.',
            'berkas.required' => 'Berkas lamaran wajib diunggah.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $request->session()->flash('status', 'CV dan berkas lamaran untuk lowongan '.$lowongan.' diterima sebagai draf. Pengiriman final aktif pada Milestone M3.');

        return redirect()->route('oprec.form', ['lowongan' => $lowongan]);
    }
}
