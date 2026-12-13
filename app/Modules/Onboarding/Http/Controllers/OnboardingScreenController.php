<?php

namespace App\Modules\Onboarding\Http\Controllers;

use App\Modules\Onboarding\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Layar internal modul Onboarding (SCR-ONB-03 s.d. 08).
 *
 * Satu controller per layar: setiap method memetakan tepat satu SCR
 * sehingga penambahan aturan bisnis nanti tidak menumpuk pada satu kelas.
 */
class OnboardingScreenController
{
    /**
     * SCR-ONB-03 — Kelola Informasi Oprec / Lowongan Kerja (HRD).
     */
    public function lowongan(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('onboarding.lowongan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'lowongan' => DemoData::lowongan(),
        ]);
    }

    /**
     * SCR-ONB-04 — Daftar Pelamar & Penilaian Seleksi.
     */
    public function seleksi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('onboarding.seleksi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'pelamar' => DemoData::pelamar(),
        ]);
    }

    /**
     * SCR-ONB-05 — Laporan Hasil Seleksi & ACC (Dok. 3).
     */
    public function laporanSeleksi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('onboarding.laporan-seleksi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
        ]);
    }

    /**
     * SCR-ONB-06 — Penerbitan & Arsip SK Penerimaan 1/2 Rangkap (Dok. 4).
     * Guard U-06: SK dilarang terbit bila pelamar tidak Lulus atau belum Di-ACC.
     */
    public function skPenerimaan(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $sk = DemoData::skPenerimaan();
        $guardBlocked = $sk['status_pelamar'] !== 'Lulus' || ! $sk['acc'];

        return view('onboarding.sk-penerimaan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'sk' => $sk,
            'guardBlocked' => $guardBlocked,
        ]);
    }

    /**
     * SCR-ONB-07 — Formulir Berkas Lengkap Calon Pegawai (Dok. 5), portal publik.
     */
    public function berkasLengkap(string $token = 'DEMO-TOKEN'): View
    {
        return view('onboarding.berkas-lengkap', [
            'token' => $token,
            'berkas' => DemoData::berkasLengkap(),
            'submitUrl' => URL::temporarySignedRoute(
                'calon-pegawai.berkas.store',
                now()->addHour(),
                ['token' => $token],
            ),
        ]);
    }

    /**
     * Validasi berkas lengkap calon pegawai pada simulasi portal bertanda tangan.
     */
    public function storeBerkasLengkap(Request $request, string $token): RedirectResponse
    {
        $request->validate([
            'no_ijazah' => ['required', 'string', 'max:60'],
            'nama_keluarga' => ['required', 'string', 'max:120'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'no_ijazah.required' => 'Nomor ijazah wajib diisi.',
            'nama_keluarga.required' => 'Nama anggota keluarga wajib diisi.',
            'berkas.required' => 'Berkas lengkap PDF wajib diunggah.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        return redirect()
            ->to(URL::temporarySignedRoute('calon-pegawai.berkas', now()->addHour(), ['token' => $token]))
            ->with('status', 'Berkas lengkap calon pegawai diterima untuk verifikasi silang Arsip SK (simulasi FE).');
    }

    /**
     * SCR-ONB-08 — Verifikasi Silang Arsip SK & Pencatatan Buku Induk.
     */
    public function verifikasi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('onboarding.verifikasi-induk', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'berkas' => DemoData::berkasLengkap(),
        ]);
    }
}
