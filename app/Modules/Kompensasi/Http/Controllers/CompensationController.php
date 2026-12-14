<?php

namespace App\Modules\Kompensasi\Http\Controllers;

use App\Modules\Governance\Models\AuditPerubahan;
use App\Modules\Governance\Services\AuditLogger;
use App\Modules\Kompensasi\Http\Requests\CatatanRekapRequest;
use App\Modules\Kompensasi\Http\Requests\ProsesGajiRequest;
use App\Modules\Kompensasi\Http\Requests\StoreSkalaGolonganRequest;
use App\Modules\Kompensasi\Http\Requests\StoreSkJabatanRequest;
use App\Modules\Kompensasi\Models\DetailRekapGaji;
use App\Modules\Kompensasi\Models\RekapGaji;
use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Kompensasi\Services\PayrollCalculationService;
use App\Modules\Onboarding\Models\Divisi;
use App\Support\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller Event 3 — Kompensasi & Penggajian Bulanan (SCR-KOM-01 s.d. SCR-KOM-05).
 *
 * Seluruh perhitungan berjalan untuk periode 1 bulan kalender (`YYYY-MM`) dengan
 * kenaikan 1 tingkat golongan tiap 1 tahun masa kerja, penguncian ACC Pimpinan,
 * dan Guard U-25 bagi Bagian Penggajian.
 */
class CompensationController
{
    /**
     * Daftar 5 tahap baku Modul Kompensasi untuk bilah progres UI.
     *
     * @return list<string>
     */
    private function tahapan(): array
    {
        return ['Referensi Upah & Jabatan', 'Golongan & Gaji Pokok', 'Tunjangan & Draf Rekap', 'ACC Pimpinan', 'Distribusi Rekap PDF/CSV'];
    }

    /**
     * SCR-KOM-01 — Referensi SK Jabatan (Dok. 10) & Skala Golongan.
     */
    public function referensi(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $skala = SkalaGolongan::query()->orderBy('kode_golongan')->get();
        $jabatan = SkJabatan::query()->with('divisi')->orderBy('id_jabatan')->get();
        $divisiOptions = Divisi::query()->orderBy('id_divisi')->pluck('nama_divisi', 'id_divisi')->all();

        return view('kompensasi.referensi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isHr' => $role === Role::HrStaff,
            'tahapan' => $this->tahapan(),
            'skala' => $skala,
            'jabatan' => $jabatan,
            'divisiOptions' => $divisiOptions,
        ]);
    }

    /**
     * Simpan atau perbarui satu baris Skala Golongan dan catat selisihnya ke audit_perubahan (FR-22).
     */
    public function storeGolongan(StoreSkalaGolonganRequest $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validated();
        $existing = SkalaGolongan::query()->find($validated['kode_golongan']);
        $oldNominal = $existing?->gaji_pokok_golongan;

        $saved = SkalaGolongan::query()->updateOrCreate(
            ['kode_golongan' => $validated['kode_golongan']],
            $validated,
        );

        $audit->record(
            tabelTerdampak: 'skala_golongan',
            idBaris: $saved->kode_golongan,
            aksi: 'REF_GOLONGAN',
            nilaiLama: $oldNominal !== null ? (string) $oldNominal : null,
            nilaiBaru: (string) $saved->gaji_pokok_golongan,
        );

        return redirect()
            ->route('kompensasi.referensi')
            ->with('status', 'Skala golongan '.$saved->kode_golongan.' berhasil disimpan dan dicatat ke log audit.');
    }

    /**
     * Simpan atau perbarui satu SK Jabatan dan catat ke audit_perubahan (Dok. 10, FR-22).
     */
    public function storeJabatan(StoreSkJabatanRequest $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validated();
        $existing = SkJabatan::query()->find($validated['id_jabatan']);
        $oldTunj = $existing?->nominal_tunjangan_jabatan;

        $saved = SkJabatan::query()->updateOrCreate(
            ['id_jabatan' => $validated['id_jabatan']],
            $validated,
        );

        $audit->record(
            tabelTerdampak: 'sk_jabatan',
            idBaris: $saved->id_jabatan,
            aksi: 'REF_JABATAN',
            nilaiLama: $oldTunj !== null ? (string) $oldTunj : null,
            nilaiBaru: $saved->nama_jabatan.' ('.$saved->nominal_tunjangan_jabatan.')',
        );

        return redirect()
            ->route('kompensasi.referensi')
            ->with('status', 'SK Jabatan '.$saved->id_jabatan.' ('.$saved->nama_jabatan.') berhasil disimpan.');
    }

    /**
     * SCR-KOM-02 — Output Antara: Data Golongan & Gaji Pokok 1 Bulan (Dok. 11).
     */
    public function gajiPokok(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $requestedPeriode = trim($request->string('periode')->toString());
        $defaultPeriode = now()->format('Y-m');

        $rekap = $requestedPeriode !== ''
            ? RekapGaji::query()->where('periode', $requestedPeriode)->first()
            : RekapGaji::query()->orderByDesc('periode')->first();

        $periode = $requestedPeriode !== '' ? $requestedPeriode : ($rekap->periode ?? $defaultPeriode);
        $periodEnd = Carbon::createFromFormat('Y-m', $rekap !== null ? $rekap->periode : $periode)->endOfMonth();

        $details = $rekap !== null
            ? $rekap->details()->with(['pegawai.divisi', 'jabatan'])->orderBy('nip')->get()
            : collect();

        $totalGajiPokok = (float) $details->sum(fn (DetailRekapGaji $d): float => (float) $d->gaji_pokok);

        return view('kompensasi.gaji-pokok', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'rekap' => $rekap,
            'details' => $details,
            'periode' => $periode,
            'periodEnd' => $periodEnd,
            'totalGajiPokok' => $totalGajiPokok,
        ]);
    }

    /**
     * Unduh PDF A4 Data Golongan & Gaji Pokok 1 Bulan (Dok. 11).
     */
    public function downloadGajiPokokPdf(Request $request): HttpResponse
    {
        $requestedPeriode = trim($request->string('periode')->toString());

        $rekap = $requestedPeriode !== ''
            ? RekapGaji::query()->where('periode', $requestedPeriode)->first()
            : RekapGaji::query()->orderByDesc('periode')->first();

        abort_if($rekap === null, 404, 'Belum ada data perhitungan gaji pokok untuk periode yang diminta.');

        $periodEnd = Carbon::createFromFormat('Y-m', $rekap->periode)->endOfMonth();
        $details = $rekap->details()->with(['pegawai.divisi', 'jabatan'])->orderBy('nip')->get();
        $totalGajiPokok = (float) $details->sum(fn (DetailRekapGaji $d): float => (float) $d->gaji_pokok);

        $pdf = Pdf::loadView('pdf.gaji-pokok', [
            'rekap' => $rekap,
            'details' => $details,
            'periodEnd' => $periodEnd,
            'totalGajiPokok' => $totalGajiPokok,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("data-gaji-pokok-{$rekap->periode}.pdf");
    }

    /**
     * Eksekusi perhitungan gaji 1 bulan atomik & idempoten ke `rekap_gaji` + `detail_rekap_gaji`.
     */
    public function proses(
        ProsesGajiRequest $request,
        PayrollCalculationService $calculator,
        AuditLogger $audit,
    ): RedirectResponse {
        $periode = $request->validated()['periode'];

        $started = microtime(true);
        $rekap = $calculator->generateMonthlyRecap($periode);
        $elapsedMs = (int) round((microtime(true) - $started) * 1000);
        $rowCount = $rekap->details()->count();

        $audit->record(
            tabelTerdampak: 'rekap_gaji',
            idBaris: $rekap->id_rekap,
            aksi: 'REKAP_DIPROSES',
            nilaiBaru: "periode:{$rekap->periode}; {$rowCount} pegawai; {$elapsedMs}ms",
        );

        return redirect()
            ->route('kompensasi.gaji-pokok', ['periode' => $periode])
            ->with('status', "Rekap 1 bulan {$rekap->id_rekap} ({$rowCount} pegawai) selesai dihitung dalam {$elapsedMs} ms.");
    }

    /**
     * SCR-KOM-03 — Tunjangan Jabatan & Draf Rekap 1 Bulan (Dok. 12).
     */
    public function drafRekap(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $requestedPeriode = trim($request->string('periode')->toString());

        $rekap = $requestedPeriode !== ''
            ? RekapGaji::query()->where('periode', $requestedPeriode)->first()
            : RekapGaji::query()->orderByDesc('periode')->first();

        $details = $rekap !== null
            ? $rekap->details()->with(['pegawai.divisi', 'jabatan'])->orderBy('nip')->get()
            : collect();

        $totalPokok = (float) $details->sum(fn (DetailRekapGaji $d): float => (float) $d->gaji_pokok);
        $totalTunjangan = (float) $details->sum(fn (DetailRekapGaji $d): float => (float) $d->tunjangan_jabatan);
        $totalAll = (float) $details->sum(fn (DetailRekapGaji $d): float => (float) $d->total_gaji_dan_tunjangan);

        return view('kompensasi.draf-rekap', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'rekap' => $rekap,
            'details' => $details,
            'totalGajiPokok' => $totalPokok,
            'totalTunjangan' => $totalTunjangan,
            'totalAll' => $totalAll,
            'canSubmit' => $rekap !== null && $rekap->isEditable() && $details->isNotEmpty(),
        ]);
    }

    /**
     * Ajukan Draf Rekap ke Pimpinan.
     */
    public function ajukanDraf(RekapGaji $rekap, AuditLogger $audit): RedirectResponse
    {
        if (! $rekap->isEditable()) {
            abort(422, 'Hanya rekap berstatus Draf atau Revisi yang dapat diajukan ke Pimpinan.');
        }

        if ($rekap->details()->count() === 0) {
            abort(422, 'Rekap belum memiliki rincian pegawai aktif.');
        }

        $oldStatus = $rekap->status_acc_rekap;
        $rekap->forceFill([
            'status_acc_rekap' => 'Diajukan',
        ])->save();

        $audit->record(
            tabelTerdampak: 'rekap_gaji',
            idBaris: $rekap->id_rekap,
            aksi: 'REKAP_DIAJUKAN',
            nilaiLama: $oldStatus,
            nilaiBaru: 'Diajukan',
        );

        return redirect()
            ->route('kompensasi.draf-rekap', ['periode' => $rekap->periode])
            ->with('status', 'Draf Rekap '.$rekap->id_rekap.' diajukan ke Pimpinan untuk pengesahan (ACC).');
    }

    /**
     * SCR-KOM-04 — Evaluasi, ACC, & Penolakan Rekap Gaji oleh Pimpinan (RB-08).
     */
    public function acc(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $recaps = RekapGaji::query()
            ->with(['details.pegawai.divisi', 'details.jabatan'])
            ->orderByDesc('periode')
            ->get();

        $auditEvents = AuditPerubahan::query()
            ->where('tabel_terdampak', 'rekap_gaji')
            ->orderByDesc('waktu')
            ->limit(10)
            ->get();

        return view('kompensasi.acc-rekap', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'recaps' => $recaps,
            'auditEvents' => $auditEvents,
        ]);
    }

    /**
     * Sahkan (ACC) Rekap Gaji bulanan oleh Pimpinan dan kunci snapshot (RB-08).
     */
    public function sahkanRekap(Request $request, RekapGaji $rekap, AuditLogger $audit): RedirectResponse
    {
        if ($rekap->status_acc_rekap !== 'Diajukan') {
            abort(422, 'Rekap harus berstatus Diajukan sebelum dapat di-ACC Pimpinan.');
        }

        $actor = $request->user();

        $rekap->forceFill([
            'status_acc_rekap' => 'ACC',
            'tgl_acc_rekap' => now()->toDateString(),
            'disetujui_oleh_user_id' => $actor->id,
            'disetujui_oleh' => $actor->name,
            'catatan_acc' => null,
        ])->save();

        $audit->record(
            tabelTerdampak: 'rekap_gaji',
            idBaris: $rekap->id_rekap,
            aksi: 'REKAP_ACC',
            nilaiLama: 'Diajukan',
            nilaiBaru: 'ACC',
        );

        return redirect()
            ->route('kompensasi.acc-rekap')
            ->with('status', 'Rekap Gaji '.$rekap->id_rekap.' resmi Di-ACC Pimpinan dan terkunci.');
    }

    /**
     * Tolak Draf Rekap oleh Pimpinan disertai catatan perbaikan ke HRD (`Diajukan` -> `Revisi`).
     */
    public function tolakRekap(
        CatatanRekapRequest $request,
        RekapGaji $rekap,
        AuditLogger $audit,
    ): RedirectResponse {
        if ($rekap->status_acc_rekap !== 'Diajukan') {
            abort(422, 'Hanya rekap berstatus Diajukan yang dapat ditolak ke Revisi.');
        }

        $actor = $request->user();
        $catatan = $request->validated()['catatan_acc'];

        $rekap->forceFill([
            'status_acc_rekap' => 'Revisi',
            'disetujui_oleh_user_id' => $actor->id,
            'disetujui_oleh' => $actor->name,
            'catatan_acc' => $catatan,
        ])->save();

        $audit->record(
            tabelTerdampak: 'rekap_gaji',
            idBaris: $rekap->id_rekap,
            aksi: 'REKAP_TOLAK',
            nilaiLama: 'Diajukan',
            nilaiBaru: $catatan,
        );

        return redirect()
            ->route('kompensasi.acc-rekap')
            ->with('status', 'Rekap '.$rekap->id_rekap.' dikembalikan ke HRD untuk revisi.');
    }

    /**
     * SCR-KOM-05 — Distribusi Rekap Resmi Di-ACC untuk Bagian Penggajian & HRD (Guard U-25).
     */
    public function distribusi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $approvedRecaps = RekapGaji::query()
            ->with(['details.pegawai.divisi', 'details.jabatan'])
            ->where('status_acc_rekap', 'ACC')
            ->orderByDesc('periode')
            ->get();

        return view('kompensasi.distribusi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'approvedRecaps' => $approvedRecaps,
            'guardBlocked' => $approvedRecaps->isEmpty(),
        ]);
    }

    /**
     * Unduh Rekap Gaji resmi berstatus ACC dalam format PDF A4 lanskap (Guard U-25, FR-20).
     */
    public function downloadPdf(RekapGaji $rekap): HttpResponse
    {
        Gate::authorize('downloadApproved', $rekap);

        $rekap->loadMissing(['details.pegawai.divisi', 'details.jabatan']);
        $accDate = $rekap->tgl_acc_rekap?->format('Ymd') ?? now()->format('Ymd');
        $filename = "rekap-gaji-{$rekap->periode}-acc-{$accDate}.pdf";

        $pdf = Pdf::loadView('pdf.rekap-gaji', [
            'rekap' => $rekap,
            'details' => $rekap->details->sortBy('nip')->values(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    /**
     * Unduh lembar kerja Rekap Gaji berstatus ACC dalam format CSV (Guard U-25, FR-20).
     */
    public function downloadCsv(RekapGaji $rekap): StreamedResponse
    {
        Gate::authorize('downloadApproved', $rekap);

        $rekap->loadMissing(['details.pegawai.divisi', 'details.jabatan']);
        $accDate = $rekap->tgl_acc_rekap?->format('Ymd') ?? now()->format('Ymd');
        $filename = "rekap-gaji-{$rekap->periode}-acc-{$accDate}.csv";
        $details = $rekap->details->sortBy('nip')->values();

        return response()->streamDownload(function () use ($rekap, $details): void {
            $stream = fopen('php://output', 'wb');
            if ($stream === false) {
                return;
            }

            fputcsv($stream, [
                'ID Rekap', 'Periode', 'NIP', 'Nama Pegawai', 'Divisi',
                'Kode Golongan', 'Jabatan', 'Gaji Pokok (Rp)', 'Tunjangan Jabatan (Rp)', 'Total (Rp)',
            ]);

            foreach ($details as $row) {
                fputcsv($stream, [
                    $rekap->id_rekap,
                    $rekap->periode,
                    $row->nip,
                    $row->pegawai->nama_pegawai ?? '',
                    $row->pegawai->divisi->nama_divisi ?? '',
                    $row->kode_golongan,
                    $row->jabatan->nama_jabatan ?? 'Non-Struktural',
                    $row->gaji_pokok,
                    $row->tunjangan_jabatan,
                    $row->total_gaji_dan_tunjangan,
                ]);
            }

            fclose($stream);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Tandai rekap ACC resmi telah diterima/diserahkan kepada Bagian Penggajian.
     */
    public function arsipkan(RekapGaji $rekap, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('downloadApproved', $rekap);

        if ($rekap->tgl_serah_penggajian === null) {
            $rekap->forceFill([
                'tgl_serah_penggajian' => now()->toDateString(),
            ])->save();

            $audit->record(
                tabelTerdampak: 'rekap_gaji',
                idBaris: $rekap->id_rekap,
                aksi: 'REKAP_DISERAHKAN',
                nilaiBaru: 'Diserahkan ke Bagian Penggajian',
            );
        }

        return redirect()
            ->route('kompensasi.distribusi')
            ->with('status', 'Rekap '.$rekap->id_rekap.' ditandai sudah diterima & diarsipkan oleh Bagian Penggajian.');
    }
}
