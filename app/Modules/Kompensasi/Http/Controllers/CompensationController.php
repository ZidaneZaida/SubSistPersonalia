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
 * pada tahap frontend ini seluruh aksi status dijalankan lewat sesi demo agar
 * alur bisnis end-to-end dapat diuji tanpa menunggu tabel DB domain.
 */
class CompensationController
{
    /**
     * SCR-KOM-01 — Referensi SK Jabatan (Dok. 10) & matriks skala golongan.
     */
    public function referensi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        return view('kompensasi.referensi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'skala' => DemoData::skalaGolongan(),
            'jabatan' => DemoData::referensiJabatan(),
        ]);
    }

    /**
     * SCR-KOM-02 — proses golongan & gaji pokok 3 bulan (Dok. 11).
     */
    public function gajiPokok(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $rows = DemoData::gajiPokok();
        $periode = $request->string('periode')->toString()
            ?: (string) $request->session()->get('kompensasi_demo_periode', '2026-11');

        return view('kompensasi.gaji-pokok', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rows' => $rows,
            'total' => array_sum(array_column($rows, 'gaji_pokok_3bln')),
            'periode' => $periode,
            'processed' => (bool) $request->session()->get('kompensasi_demo_processed', false),
        ]);
    }

    /**
     * Validasi permintaan proses dan simpan status demo periode di sesi.
     */
    public function proses(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
        ], [
            'periode.required' => 'Periode rekap wajib dipilih.',
            'periode.date_format' => 'Periode harus berformat tahun-bulan (YYYY-MM).',
        ]);

        $request->session()->put('kompensasi_demo_periode', $validated['periode']);
        $request->session()->put('kompensasi_demo_processed', true);

        return redirect()
            ->route('kompensasi.gaji-pokok')
            ->with('status', 'Output antara Golongan & Gaji Pokok untuk periode '.$validated['periode'].' berhasil diproses (simulasi 1,8 detik untuk 6 pegawai demo).');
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
            'totalGajiPokok' => array_sum(array_column($rows, 'gaji_pokok_3bln')),
            'totalTunjangan' => array_sum(array_column($rows, 'tunjangan_3bln')),
            'total' => array_sum(array_column($rows, 'total_3bln')),
            'statusRekap' => (string) $request->session()->get('kompensasi_demo_status', 'Draf'),
        ]);
    }

    /**
     * Ajukan Draf Rekap ke Pimpinan pada sesi demo (RB-03 → Menunggu ACC).
     */
    public function ajukanDraf(Request $request): RedirectResponse
    {
        $request->session()->put('kompensasi_demo_status', 'Menunggu ACC');

        return redirect()
            ->route('kompensasi.draf-rekap')
            ->with('status', 'Draf Rekap periode berjalan diajukan ke Pimpinan. Status kini Menunggu ACC.');
    }

    /**
     * SCR-KOM-04 — dokumen rekap untuk evaluasi dan ACC Pimpinan (RB-04).
     */
    public function acc(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $status = (string) $request->session()->get('kompensasi_demo_status', 'Di-ACC');
        $rekap = DemoData::rekap($status);

        return view('kompensasi.acc-rekap', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rekap' => $rekap,
            'rows' => DemoData::tunjangan(),
        ]);
    }

    /**
     * Sahkan (ACC) rekap pada sesi demo dan kunci dokumen (RB-04).
     */
    public function sahkanRekap(Request $request): RedirectResponse
    {
        $request->session()->put('kompensasi_demo_status', 'Di-ACC');

        return redirect()
            ->route('kompensasi.acc-rekap')
            ->with('status', 'Rekap Gaji 3 bulan telah Di-ACC Pimpinan dan terkunci permanen (RB-04).');
    }

    /**
     * Kembalikan status demo sesi ke Menunggu ACC agar pengesahan dapat diuji ulang.
     */
    public function simulasiDraf(Request $request): RedirectResponse
    {
        $request->session()->put('kompensasi_demo_status', 'Menunggu ACC');
        $request->session()->forget('kompensasi_demo_archived');

        return redirect()
            ->route('kompensasi.acc-rekap')
            ->with('status', 'Simulasi direset ke status Menunggu ACC agar alur pengesahan Pimpinan & Guard U-25 dapat diuji.');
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

        $queryStatus = $request->string('status')->toString();
        $status = match (strtolower($queryStatus)) {
            'draf', 'menunggu' => 'Menunggu ACC',
            default => (string) $request->session()->get('kompensasi_demo_status', 'Di-ACC'),
        };

        $rekap = DemoData::rekap($status);

        return view('kompensasi.distribusi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => DemoData::tahapan(),
            'rekap' => $rekap,
            'rows' => DemoData::tunjangan(),
            'guardBlocked' => ! $rekap['acc'],
            'diarsipkan' => (bool) $request->session()->get('kompensasi_demo_archived', false),
        ]);
    }

    /**
     * Tandai rekap sudah diterima dan diarsipkan pada sesi demo.
     */
    public function arsipkan(Request $request): RedirectResponse
    {
        $request->session()->put('kompensasi_demo_archived', true);

        return redirect()
            ->route('kompensasi.distribusi')
            ->with('status', 'Rekap di-ACC berhasil ditandai diterima & diarsipkan (simulasi distribusi 1/2 rangkap).');
    }
}
