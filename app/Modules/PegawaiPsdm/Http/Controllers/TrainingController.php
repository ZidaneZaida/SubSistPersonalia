<?php

namespace App\Modules\PegawaiPsdm\Http\Controllers;

use App\Modules\PegawaiPsdm\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Alur PSDM: usulan pelatihan → ACC → Surat Tugas → arsip sertifikat
 * (SCR-PSD-01 s.d. 04).
 *
 * Seluruh aksi tulis hanya memvalidasi & memberi umpan balik; persetujuan
 * berjenjang tersimpan di `usulan_pelatihan` pada Milestone M6.
 */
class TrainingController
{
    /**
     * SCR-PSD-01 — formulir usulan rencana pelatihan (input dari Buku Induk).
     */
    public function usulan(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('psdm.usulan-pelatihan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapanPsdm(),
            'usulan' => DemoData::usulanPelatihan(),
            'pesertaOptions' => DemoData::pesertaOptions(),
        ]);
    }

    /**
     * Validasi usulan lalu kembali ke layar dengan status (belum ada persistensi).
     */
    public function storeUsulan(Request $request): RedirectResponse
    {
        $request->validate([
            'program' => ['required', 'string', 'max:150'],
            'peserta' => ['required', 'array', 'min:1', 'max:20'],
            'peserta.*' => ['string', 'in:'.implode(',', array_keys(DemoData::pesertaOptions()))],
        ], [
            'program.required' => 'Nama program pelatihan wajib diisi.',
            'peserta.required' => 'Pilih minimal satu peserta dari Buku Induk Aktif.',
            'peserta.*.in' => 'Peserta harus berasal dari Buku Induk Aktif (RB-01).',
        ]);

        return redirect()
            ->route('psdm.pelatihan')
            ->with('status', 'Usulan pelatihan tersimpan sebagai draf dan menunggu ACC Pimpinan.');
    }

    /**
     * SCR-PSD-02 — dokumen usulan pelatihan (Dok. 7) setelah di-ACC Pimpinan.
     */
    public function acc(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $usulan = DemoData::usulanPelatihan();
        $usulan['acc'] = true;
        $usulan['status'] = 'Di-ACC';

        return view('psdm.acc-pelatihan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapanPsdm(),
            'usulan' => $usulan,
        ]);
    }

    /**
     * SCR-PSD-03 — Surat Tugas Pelatihan (Dok. 8) dengan guard U-13.
     * Surat Tugas hanya boleh terbit bila usulan sudah Di-ACC Pimpinan.
     */
    public function suratTugas(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $usulan = DemoData::usulanPelatihan();

        return view('psdm.surat-tugas', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapanPsdm(),
            'usulan' => $usulan,
            'guardBlocked' => ! $usulan['acc'] && $usulan['status'] !== 'Di-ACC',
            'nomorSuratTugas' => DemoData::nomorSuratTugas(),
        ]);
    }

    /**
     * SCR-PSD-04 — bukti pelatihan & arsip sertifikat (Dok. 9).
     */
    public function arsip(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('psdm.arsip-sertifikat', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapanPsdm(),
            'nomorSuratTugas' => DemoData::nomorSuratTugas(),
            'sertifikasi' => DemoData::sertifikasi('9000001'),
        ]);
    }

    /**
     * Validasi unggahan sertifikat pelatihan lalu kembali ke layar arsip.
     */
    public function storeArsip(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_surat_tugas' => ['required', 'string', 'max:60'],
            'sertifikat' => ['required', 'file', 'mimes:pdf,jpg,jpeg', 'max:5120'],
        ], [
            'no_surat_tugas.required' => 'Nomor Surat Tugas wajib diisi.',
            'sertifikat.required' => 'Berkas bukti pelatihan atau sertifikat wajib diunggah.',
            'sertifikat.mimes' => 'Berkas sertifikat harus berformat PDF atau JPG.',
            'sertifikat.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        return redirect()
            ->route('psdm.arsip-sertifikat')
            ->with('status', 'Bukti sertifikat untuk '.$validated['no_surat_tugas'].' diterima pada simulasi FE (arsip permanen aktif di Milestone M6).');
    }
}
