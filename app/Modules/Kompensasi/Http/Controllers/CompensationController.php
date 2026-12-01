<?php

namespace App\Modules\Kompensasi\Http\Controllers;

use App\Modules\Kompensasi\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Layar Modul Kompensasi (SCR-KOM-01 s.d. 05).
 *
 * Perhitungan golongan & gaji pokok wajib < 5 detik untuk 200 pegawai (NFR-01);
 * pada sprint ini durasi ditampilkan sebagai data contoh, bukan hasil kalkulasi.
 */
class CompensationController
{
    /**
     * SCR-KOM-01 — Referensi SK Jabatan (Dok. 10) & skala golongan.
     */
    public function referensi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('kompensasi.referensi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'skala' => DemoData::skalaGolongan(),
        ]);
    }

    /**
     * SCR-KOM-02 — proses golongan & gaji pokok 3 bulan (Dok. 11).
     */
    public function gajiPokok(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $rows = DemoData::gajiPokok();

        return view('kompensasi.gaji-pokok', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rows' => $rows,
            'total' => array_sum(array_column($rows, 'gaji_pokok_3bln')),
            'periode' => $request->string('periode')->toString() ?: '2026-11',
        ]);
    }

    /**
     * Validasi permintaan proses; kalkulasi nyata dijalankan pada Milestone M7.
     */
    public function proses(Request $request): RedirectResponse
    {
        $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
        ], [
            'periode.required' => 'Periode rekap wajib dipilih.',
            'periode.date_format' => 'Periode harus berformat tahun-bulan (YYYY-MM).',
        ]);

        return redirect()
            ->route('kompensasi.gaji-pokok')
            ->with('status', 'Permintaan proses golongan & gaji pokok diterima. Kalkulasi aktif pada Milestone M7.');
    }

    /**
     * SCR-KOM-03 — tunjangan jabatan & draf rekap 3 bulan (Dok. 12).
     */
    public function drafRekap(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $rows = DemoData::tunjangan();

        return view('kompensasi.draf-rekap', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rows' => $rows,
            'total' => array_sum(array_column($rows, 'total_3bln')),
        ]);
    }

    /**
     * SCR-KOM-04 — dokumen rekap yang sudah di-ACC Pimpinan (terkunci, RB-04).
     */
    public function acc(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('kompensasi.acc-rekap', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rekap' => DemoData::rekap(),
        ]);
    }

    /**
     * SCR-KOM-05 — distribusi & arsip rekap di-ACC (guard U-25).
     *
     * Draf rekap tidak pernah dikirim ke Bagian Penggajian sebelum ACC Pimpinan;
     * layar ini menolak menampilkan dokumen bila status rekap bukan Di-ACC.
     */
    public function distribusi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $rekap = DemoData::rekap();

        return view('kompensasi.distribusi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rekap' => $rekap,
            'guardBlocked' => ! $rekap['acc'],
        ]);
    }
}
