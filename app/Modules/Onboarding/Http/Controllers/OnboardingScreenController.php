<?php

namespace App\Modules\Onboarding\Http\Controllers;

use App\Models\User;
use App\Modules\Governance\Models\AuditPerubahan;
use App\Modules\Governance\Services\AuditLogger;
use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Onboarding\Http\Requests\StoreBerkasLengkapRequest;
use App\Modules\Onboarding\Http\Requests\StoreLowonganRequest;
use App\Modules\Onboarding\Http\Requests\TerbitkanNipRequest;
use App\Modules\Onboarding\Http\Requests\TolakSeleksiRequest;
use App\Modules\Onboarding\Http\Requests\UpdateAdministrasiRequest;
use App\Modules\Onboarding\Http\Requests\UpdateSeleksiRequest;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\Onboarding\Models\LowonganOprec;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Modules\PegawaiPsdm\Models\RiwayatSertifikasi;
use App\Support\QrVerification;
use App\Support\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller operasional Modul Onboarding (SCR-ONB-03 s.d. SCR-ONB-08, QR verify, & unduhan privat).
 */
class OnboardingScreenController
{
    /**
     * Daftar 5 tahap resmi proses Onboarding untuk bilah progres UI.
     *
     * @return list<string>
     */
    private function tahapan(): array
    {
        return ['Publikasi Oprec', 'Lamaran & Seleksi', 'ACC Seleksi', 'SK PDF Digital', 'Verifikasi & Buku Induk'];
    }

    /**
     * SCR-ONB-03 — Kelola Informasi Oprec / Lowongan Kerja (HRD).
     */
    public function lowongan(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $lowongan = LowonganOprec::query()
            ->with('divisi')
            ->withCount('pelamar')
            ->orderByDesc('tgl_buka_oprec')
            ->get();

        $divisiOptions = Divisi::query()
            ->orderBy('id_divisi')
            ->pluck('nama_divisi', 'id_divisi')
            ->all();

        return view('onboarding.lowongan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'lowongan' => $lowongan,
            'divisiOptions' => $divisiOptions,
        ]);
    }

    /**
     * Tambah lowongan Oprec baru (FR-01).
     */
    public function storeLowongan(StoreLowonganRequest $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validated();

        /** @var LowonganOprec $created */
        $created = DB::transaction(function () use ($validated): LowonganOprec {
            $prefix = 'LWK-'.now()->format('Y').'-';
            $latest = LowonganOprec::query()
                ->where('id_lowongan', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('id_lowongan')
                ->value('id_lowongan');

            $seq = $latest !== null ? ((int) substr((string) $latest, strlen($prefix))) + 1 : 1;
            $idLowongan = $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

            return LowonganOprec::query()->create([
                'id_lowongan' => $idLowongan,
                'id_divisi' => $validated['id_divisi'],
                'posisi' => $validated['posisi'],
                'info_oprec' => $validated['info_oprec'],
                'kualifikasi_pendidikan' => $validated['kualifikasi_pendidikan'],
                'tgl_buka_oprec' => $validated['tgl_buka_oprec'],
                'tgl_tutup_oprec' => $validated['tgl_tutup_oprec'],
                'status_lowongan' => 'Buka',
            ]);
        });

        $audit->record(
            tabelTerdampak: 'lowongan_oprec',
            idBaris: $created->id_lowongan,
            aksi: 'LOWONGAN_CREATED',
            nilaiBaru: "posisi:{$created->posisi}; status:Buka",
        );

        return redirect()
            ->route('onboarding.lowongan')
            ->with('status', 'Lowongan '.$created->id_lowongan.' ('.$created->posisi.') berhasil dipublikasikan.');
    }

    /**
     * Perbarui rincian lowongan Oprec (FR-01).
     */
    public function updateLowongan(
        StoreLowonganRequest $request,
        LowonganOprec $lowongan,
        AuditLogger $audit,
    ): RedirectResponse {
        $oldPos = $lowongan->posisi;
        $lowongan->update($request->validated());

        $audit->record(
            tabelTerdampak: 'lowongan_oprec',
            idBaris: $lowongan->id_lowongan,
            aksi: 'LOWONGAN_UPDATED',
            nilaiLama: $oldPos,
            nilaiBaru: $lowongan->posisi,
        );

        return redirect()
            ->route('onboarding.lowongan')
            ->with('status', 'Perubahan lowongan '.$lowongan->id_lowongan.' disimpan.');
    }

    /**
     * Buka atau tutup status lowongan pada portal Oprec publik.
     */
    public function toggleLowonganStatus(LowonganOprec $lowongan, AuditLogger $audit): RedirectResponse
    {
        $oldStatus = $lowongan->status_lowongan;
        $nextStatus = $oldStatus === 'Buka' ? 'Tutup' : 'Buka';

        $lowongan->forceFill(['status_lowongan' => $nextStatus])->save();

        $audit->record(
            tabelTerdampak: 'lowongan_oprec',
            idBaris: $lowongan->id_lowongan,
            aksi: 'LOWONGAN_STATUS',
            nilaiLama: $oldStatus,
            nilaiBaru: $nextStatus,
        );

        return redirect()
            ->route('onboarding.lowongan')
            ->with('status', 'Status lowongan '.$lowongan->id_lowongan.' diubah menjadi '.$nextStatus.'.');
    }

    /**
     * SCR-ONB-04 — Daftar Pelamar & Penilaian Seleksi (HRD).
     */
    public function seleksi(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $filterLowongan = trim($request->string('lowongan')->toString());

        $pelamar = PelamarOnboarding::query()
            ->with('lowongan.divisi')
            ->when($filterLowongan !== '', fn ($query) => $query->where('id_lowongan', $filterLowongan))
            ->orderByDesc('created_at')
            ->get();

        $lowonganOptions = LowonganOprec::query()
            ->orderByDesc('tgl_buka_oprec')
            ->get()
            ->mapWithKeys(fn (LowonganOprec $l): array => [$l->id_lowongan => $l->id_lowongan.' — '.$l->posisi])
            ->all();

        return view('onboarding.seleksi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'pelamar' => $pelamar,
            'lowonganOptions' => $lowonganOptions,
            'filterLowongan' => $filterLowongan,
        ]);
    }

    /**
     * Tahap 1: Simpan keputusan seleksi administrasi & penjadwalan wawancara (HRD).
     */
    public function updateAdministrasi(
        UpdateAdministrasiRequest $request,
        PelamarOnboarding $pelamar,
        AuditLogger $audit,
    ): RedirectResponse {
        if ($pelamar->status_acc_seleksi === 'ACC') {
            abort(403, 'Guard U-04: Data seleksi terkunci setelah di-ACC Pimpinan.');
        }

        $validated = $request->validated();
        $oldAdmin = $pelamar->status_administrasi;
        $nextAdmin = $validated['status_administrasi'];

        if ($nextAdmin === 'Lulus') {
            $pelamar->forceFill([
                'status_administrasi' => 'Lulus',
                'status_wawancara' => 'Dijadwalkan',
                'tgl_wawancara' => $validated['tgl_wawancara'],
                'lokasi_wawancara' => trim((string) $validated['lokasi_wawancara']),
                'catatan_wawancara' => $validated['catatan_administrasi'] ?? $pelamar->catatan_wawancara,
                'status_seleksi' => 'Proses',
                'retensi_kedaluwarsa_pada' => null,
            ])->save();

            $audit->record(
                tabelTerdampak: 'pelamar_onboarding',
                idBaris: $pelamar->id_pelamar,
                aksi: 'SELEKSI_ADMIN_LULUS',
                nilaiLama: $oldAdmin,
                nilaiBaru: 'Lulus; jadwal:'.$pelamar->tgl_wawancara?->format('Y-m-d H:i'),
            );

            return redirect()
                ->route('onboarding.seleksi')
                ->with('status', 'Pelamar '.$pelamar->id_pelamar.' lolos administrasi dan dijadwalkan wawancara.');
        }

        $pelamar->forceFill([
            'status_administrasi' => 'Gagal',
            'status_wawancara' => 'Belum',
            'tgl_wawancara' => null,
            'lokasi_wawancara' => null,
            'catatan_wawancara' => $validated['catatan_administrasi'] ?? 'Tidak lolos seleksi administrasi.',
            'status_seleksi' => 'Gagal',
            'retensi_kedaluwarsa_pada' => now()->addDays(90),
        ])->save();

        $audit->record(
            tabelTerdampak: 'pelamar_onboarding',
            idBaris: $pelamar->id_pelamar,
            aksi: 'SELEKSI_ADMIN_GAGAL',
            nilaiLama: $oldAdmin,
            nilaiBaru: 'Gagal administrasi',
        );

        return redirect()
            ->route('onboarding.seleksi')
            ->with('status', 'Pelamar '.$pelamar->id_pelamar.' dinyatakan Tidak Lolos Seleksi Administrasi.');
    }

    /**
     * Tahap 2: Simpan nilai wawancara, catatan, & kelulusan setelah lulus administrasi dan wawancara (FR-05).
     */
    public function updateSeleksi(
        UpdateSeleksiRequest $request,
        PelamarOnboarding $pelamar,
        AuditLogger $audit,
    ): RedirectResponse {
        // Guard U-04: nilai seleksi terkunci setelah disahkan Pimpinan.
        if ($pelamar->status_acc_seleksi === 'ACC') {
            abort(403, 'Guard U-04: Nilai seleksi terkunci setelah di-ACC Pimpinan.');
        }

        $validated = $request->validated();
        $oldSummary = ($pelamar->nilai_tes_wawancara ?? 'kosong').' / '.$pelamar->status_seleksi;
        $nextStatus = $validated['status_seleksi'];

        // Guard wajib bertahap: tidak boleh Lulus sebelum lolos administrasi dan dijadwalkan wawancara.
        if ($nextStatus === 'Lulus' && ! $pelamar->canBeEvaluatedForInterview()) {
            abort(422, 'Pelamar wajib lulus seleksi administrasi dan mengikuti wawancara terlebih dahulu sebelum dinyatakan Lulus.');
        }

        $nextInterviewStatus = match ($nextStatus) {
            'Lulus' => 'Lulus',
            'Gagal' => 'Gagal',
            default => $pelamar->tgl_wawancara !== null ? 'Dijadwalkan' : $pelamar->status_wawancara,
        };

        $pelamar->forceFill([
            'nilai_tes_wawancara' => $validated['nilai_tes_wawancara'],
            'catatan_wawancara' => $validated['catatan_wawancara'] ?? $pelamar->catatan_wawancara,
            'status_wawancara' => $nextInterviewStatus,
            'status_seleksi' => $nextStatus,
            // Kembalikan ke antrean ACC bila sebelumnya ditolak agar Pimpinan dapat meninjau ulang.
            'status_acc_seleksi' => $pelamar->status_acc_seleksi === 'Tolak' ? 'Pending' : $pelamar->status_acc_seleksi,
            // shortcut: default retensi 90 hari sampai kebijakan retensi UU PDP resmi ditetapkan.
            'retensi_kedaluwarsa_pada' => $nextStatus === 'Gagal' ? now()->addDays(90) : null,
        ])->save();

        $audit->record(
            tabelTerdampak: 'pelamar_onboarding',
            idBaris: $pelamar->id_pelamar,
            aksi: 'SELEKSI_DINILAI',
            nilaiLama: $oldSummary,
            nilaiBaru: $validated['nilai_tes_wawancara'].' / '.$nextStatus,
        );

        return redirect()
            ->route('onboarding.seleksi')
            ->with('status', 'Penilaian wawancara & kelulusan untuk '.$pelamar->id_pelamar.' berhasil disimpan.');
    }

    /**
     * SCR-ONB-05 — Laporan Hasil Seleksi & Persetujuan ACC Pimpinan (Dok. 3).
     */
    public function laporanSeleksi(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $filterLowongan = trim($request->string('lowongan')->toString());

        $pelamar = PelamarOnboarding::query()
            ->with('lowongan.divisi')
            ->where(function ($query): void {
                $query->where('status_seleksi', 'Lulus')
                    ->orWhereIn('status_acc_seleksi', ['ACC', 'Tolak']);
            })
            ->when($filterLowongan !== '', fn ($query) => $query->where('id_lowongan', $filterLowongan))
            ->orderByDesc('created_at')
            ->get();

        $auditEvents = AuditPerubahan::query()
            ->where('tabel_terdampak', 'pelamar_onboarding')
            ->orderByDesc('waktu')
            ->limit(8)
            ->get();

        $groupedLowongan = $pelamar
            ->groupBy('id_lowongan')
            ->map(function ($rows) {
                $first = $rows->first();

                return [
                    'lowongan' => $first?->lowongan,
                    'rows' => $rows->sortBy('id_pelamar')->values(),
                ];
            })
            ->values();

        return view('onboarding.laporan-seleksi', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isExecutive' => $role === Role::Executive,
            'tahapan' => $this->tahapan(),
            'pelamar' => $pelamar,
            'groupedLowongan' => $groupedLowongan,
            'auditEvents' => $auditEvents,
        ]);
    }

    /**
     * Unduh PDF A4 Laporan Hasil Seleksi per lowongan (Dok. 3).
     */
    public function downloadLaporanSeleksiPdf(LowonganOprec $lowongan): HttpResponse
    {
        $lowongan->loadMissing('divisi');

        $rows = PelamarOnboarding::query()
            ->where('id_lowongan', $lowongan->id_lowongan)
            ->orderBy('id_pelamar')
            ->get();

        $dinilaiCount = $rows->filter(fn (PelamarOnboarding $p): bool => $p->nilai_tes_wawancara !== null || $p->status_seleksi !== 'Proses')->count();
        $lulusCount = $rows->where('status_seleksi', 'Lulus')->count();
        $gagalCount = $rows->where('status_seleksi', 'Gagal')->count();
        $approvedRow = $rows->where('status_acc_seleksi', 'ACC')->sortByDesc('tgl_acc_seleksi')->first();
        $rejectedRow = $rows->where('status_acc_seleksi', 'Tolak')->sortByDesc('updated_at')->first();

        $statusAcc = $approvedRow !== null
            ? 'ACC'
            : ($rejectedRow !== null ? 'Tolak' : ($lulusCount > 0 ? 'Pending' : 'Proses'));

        $pdf = Pdf::loadView('pdf.laporan-seleksi', [
            'lowongan' => $lowongan,
            'rows' => $rows,
            'dinilaiCount' => $dinilaiCount,
            'lulusCount' => $lulusCount,
            'gagalCount' => $gagalCount,
            'statusAcc' => $statusAcc,
            'tglAcc' => $approvedRow?->tgl_acc_seleksi?->format('d/m/Y') ?? '—',
            'disetujuiOleh' => $approvedRow->disetujui_oleh ?? 'Pimpinan',
            'catatanPimpinan' => $rejectedRow->catatan_acc_seleksi ?? $approvedRow?->catatan_acc_seleksi,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-seleksi-'.$lowongan->id_lowongan.'.pdf');
    }

    /**
     * Sahkan (ACC) hasil seleksi pelamar oleh Pimpinan dan kunci nilai (FR-06, Guard U-04).
     */
    public function accSeleksi(
        Request $request,
        PelamarOnboarding $pelamar,
        AuditLogger $audit,
    ): RedirectResponse {
        if ($pelamar->status_seleksi !== 'Lulus') {
            abort(422, 'Pelamar harus berstatus Lulus sebelum di-ACC Pimpinan.');
        }

        $actor = $request->user();
        $oldAcc = $pelamar->status_acc_seleksi;

        $pelamar->forceFill([
            'status_acc_seleksi' => 'ACC',
            'tgl_acc_seleksi' => now()->toDateString(),
            'disetujui_oleh_user_id' => $actor->id,
            'disetujui_oleh' => $actor->name,
            'catatan_acc_seleksi' => null,
        ])->save();

        $audit->record(
            tabelTerdampak: 'pelamar_onboarding',
            idBaris: $pelamar->id_pelamar,
            aksi: 'SELEKSI_ACC',
            nilaiLama: $oldAcc,
            nilaiBaru: 'ACC',
        );

        return redirect()
            ->route('onboarding.laporan-seleksi')
            ->with('status', 'Laporan seleksi '.$pelamar->id_pelamar.' resmi Di-ACC Pimpinan dan nilai terkunci.');
    }

    /**
     * Tolak hasil seleksi oleh Pimpinan disertai catatan perbaikan ke HRD (FR-06).
     */
    public function tolakSeleksi(
        TolakSeleksiRequest $request,
        PelamarOnboarding $pelamar,
        AuditLogger $audit,
    ): RedirectResponse {
        $actor = $request->user();
        $catatan = $request->validated()['catatan_acc_seleksi'];

        $pelamar->forceFill([
            'status_acc_seleksi' => 'Tolak',
            'status_seleksi' => 'Proses',
            'tgl_acc_seleksi' => null,
            'disetujui_oleh_user_id' => $actor->id,
            'disetujui_oleh' => $actor->name,
            'catatan_acc_seleksi' => $catatan,
        ])->save();

        $audit->record(
            tabelTerdampak: 'pelamar_onboarding',
            idBaris: $pelamar->id_pelamar,
            aksi: 'SELEKSI_DITOLAK',
            nilaiBaru: 'Dikembalikan ke HRD: '.$catatan,
        );

        return redirect()
            ->route('onboarding.laporan-seleksi')
            ->with('status', 'Laporan seleksi '.$pelamar->id_pelamar.' ditolak dan dikembalikan ke HRD.');
    }

    /**
     * SCR-ONB-06 — Penerbitan SK Penerimaan PDF Digital Ber-QR (Dok. 4).
     */
    public function skPenerimaan(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $candidates = PelamarOnboarding::query()
            ->with('lowongan.divisi')
            ->where(function ($query): void {
                $query->where('status_seleksi', '!=', 'Gagal')
                    ->orWhereNotNull('no_sk_penerimaan');
            })
            ->orderByDesc('created_at')
            ->get();

        $qrPreviews = [];
        $signedUploadUrls = [];
        foreach ($candidates as $candidate) {
            if ($candidate->sk_qr_hash !== null) {
                $qrPreviews[$candidate->id_pelamar] = QrVerification::svgDataUri(
                    route('dokumen.verifikasi', ['hash' => $candidate->sk_qr_hash]),
                    120,
                );
                $signedUploadUrls[$candidate->id_pelamar] = URL::temporarySignedRoute(
                    'calon-pegawai.berkas',
                    now()->addDays(7),
                    ['token' => $candidate->id_pelamar],
                );
            }
        }

        $hasBlocked = $candidates->isEmpty() || $candidates->contains(fn (PelamarOnboarding $p): bool => ! $p->canIssueSk());

        return view('onboarding.sk-penerimaan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'candidates' => $candidates,
            'qrPreviews' => $qrPreviews,
            'signedUploadUrls' => $signedUploadUrls,
            'guardBlocked' => $hasBlocked,
        ]);
    }

    /**
     * Terbitkan nomor SK dan hash QR secara atomik & idempoten setelah lolos Guard U-06 (FR-07).
     */
    public function terbitkanSk(PelamarOnboarding $pelamar, AuditLogger $audit): RedirectResponse
    {
        if (! $pelamar->canIssueSk()) {
            abort(422, 'Guard U-06: SK hanya boleh diterbitkan bila pelamar Lulus dan sudah di-ACC Pimpinan.');
        }

        $newlyIssued = false;

        /** @var PelamarOnboarding $updated */
        $updated = DB::transaction(function () use ($pelamar, &$newlyIssued): PelamarOnboarding {
            /** @var PelamarOnboarding $locked */
            $locked = PelamarOnboarding::query()
                ->whereKey($pelamar->id_pelamar)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->canIssueSk()) {
                abort(422, 'Guard U-06: SK hanya boleh diterbitkan bila pelamar Lulus dan sudah di-ACC Pimpinan.');
            }

            if ($locked->no_sk_penerimaan !== null) {
                return $locked;
            }

            $year = now()->format('Y');
            $prefix = "SK/ONB/{$year}/";
            $latest = PelamarOnboarding::query()
                ->where('no_sk_penerimaan', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('no_sk_penerimaan')
                ->value('no_sk_penerimaan');

            $seq = $latest !== null ? ((int) substr((string) $latest, strlen($prefix))) + 1 : 1;
            $noSk = $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $qrHash = QrVerification::hash('SK_PENERIMAAN', $noSk, $locked->id_pelamar);

            $locked->forceFill([
                'no_sk_penerimaan' => $noSk,
                'tgl_sk_penerimaan' => now()->toDateString(),
                'sk_qr_hash' => $qrHash,
            ])->save();

            $newlyIssued = true;

            return $locked;
        });

        if ($newlyIssued) {
            $audit->record(
                tabelTerdampak: 'pelamar_onboarding',
                idBaris: $updated->id_pelamar,
                aksi: 'SK_DITERBITKAN',
                nilaiBaru: (string) $updated->no_sk_penerimaan,
            );
        }

        return redirect()
            ->route('onboarding.sk-penerimaan')
            ->with('status', 'SK Penerimaan PDF Digital ('.$updated->no_sk_penerimaan.') siap diunduh dan diverifikasi QR.');
    }

    /**
     * Unduh berkas PDF SK Penerimaan A4 ber-QR (Dok. 4).
     */
    public function downloadSkPdf(PelamarOnboarding $pelamar): HttpResponse
    {
        abort_if($pelamar->no_sk_penerimaan === null || $pelamar->sk_qr_hash === null, 404);

        $pelamar->loadMissing('lowongan.divisi');
        $verifyUrl = route('dokumen.verifikasi', ['hash' => $pelamar->sk_qr_hash]);
        $qrDataUri = QrVerification::svgDataUri($verifyUrl, 130);

        $pdf = Pdf::loadView('pdf.sk-penerimaan', [
            'pelamar' => $pelamar,
            'verifyUrl' => $verifyUrl,
            'qrDataUri' => $qrDataUri,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('sk-penerimaan-'.$pelamar->id_pelamar.'.pdf');
    }

    /**
     * Endpoint publik verifikasi keaslian SK Penerimaan atau Surat Tugas Pelatihan melalui QR hash tanpa membocorkan PII.
     */
    public function verifyDocument(string $hash): View
    {
        $pelamar = PelamarOnboarding::query()
            ->with('lowongan.divisi')
            ->where('sk_qr_hash', $hash)
            ->first();

        if ($pelamar !== null) {
            return view('onboarding.verifikasi-dokumen', [
                'valid' => true,
                'documentType' => 'SK Penerimaan Pegawai',
                'documentNumber' => (string) $pelamar->no_sk_penerimaan,
                'issuedAt' => $pelamar->tgl_sk_penerimaan?->format('d/m/Y') ?? '—',
                'detailLabel' => 'Posisi Penempatan',
                'detailValue' => $pelamar->lowongan->posisi ?? '—',
                'unitLabel' => 'Divisi',
                'unitValue' => $pelamar->lowongan->divisi->nama_divisi ?? '—',
                'hash' => $hash,
            ]);
        }

        $riwayat = RiwayatSertifikasi::query()
            ->with(['pelatihan', 'pegawai.divisi'])
            ->where('st_qr_hash', $hash)
            ->first();

        if ($riwayat !== null) {
            return view('onboarding.verifikasi-dokumen', [
                'valid' => true,
                'documentType' => 'Surat Tugas Pelatihan (PSDM)',
                'documentNumber' => (string) $riwayat->no_surat_tugas,
                'issuedAt' => $riwayat->tgl_surat_tugas?->format('d/m/Y') ?? '—',
                'detailLabel' => 'Program Pelatihan',
                'detailValue' => $riwayat->pelatihan->usulan_program_pelatihan ?? '—',
                'unitLabel' => 'Divisi Peserta',
                'unitValue' => $riwayat->pegawai->divisi->nama_divisi ?? '—',
                'hash' => $hash,
            ]);
        }

        return view('onboarding.verifikasi-dokumen', [
            'valid' => false,
            'documentType' => null,
            'documentNumber' => null,
            'issuedAt' => null,
            'detailLabel' => null,
            'detailValue' => null,
            'unitLabel' => null,
            'unitValue' => null,
            'hash' => $hash,
        ]);
    }

    /**
     * SCR-ONB-07 — Formulir Berkas Lengkap Calon Pegawai via tautan bertanda tangan (Dok. 5).
     */
    public function berkasLengkap(string $token): View
    {
        $pelamar = PelamarOnboarding::query()
            ->with('lowongan.divisi')
            ->where('id_pelamar', $token)
            ->firstOrFail();

        abort_if($pelamar->no_sk_penerimaan === null, 403, 'SK Penerimaan belum diterbitkan.');

        return view('onboarding.berkas-lengkap', [
            'pelamar' => $pelamar,
            'submitUrl' => URL::temporarySignedRoute(
                'calon-pegawai.berkas.store',
                now()->addHour(),
                ['token' => $pelamar->id_pelamar],
            ),
        ]);
    }

    /**
     * Simpan berkas lengkap calon pegawai (tanpa data keluarga) ke disk `private` (FR-08).
     */
    public function storeBerkasLengkap(
        StoreBerkasLengkapRequest $request,
        string $token,
        AuditLogger $audit,
    ): RedirectResponse {
        $pelamar = PelamarOnboarding::query()
            ->where('id_pelamar', $token)
            ->firstOrFail();

        abort_if($pelamar->no_sk_penerimaan === null, 403, 'SK Penerimaan belum diterbitkan.');

        $validated = $request->validated();
        $path = $request->file('berkas')->store("onboarding/berkas-lengkap/{$pelamar->id_pelamar}", 'private');

        $pelamar->forceFill([
            'no_ijazah' => $validated['no_ijazah'],
            'riwayat_kerja_awal' => $validated['riwayat_kerja_awal'] ?? null,
            'file_berkas_lengkap' => $path,
        ])->save();

        $audit->record(
            tabelTerdampak: 'pelamar_onboarding',
            idBaris: $pelamar->id_pelamar,
            aksi: 'BERKAS_LENGKAP',
            nilaiBaru: 'Berkas lengkap PDF diunggah via signed URL.',
            actorLabel: 'Calon Pegawai (Signed URL)',
        );

        return redirect()
            ->to(URL::temporarySignedRoute('calon-pegawai.berkas', now()->addHour(), ['token' => $pelamar->id_pelamar]))
            ->with('status', 'Berkas lengkap berhasil disimpan ke penyimpanan privat untuk verifikasi HRD.');
    }

    /**
     * Stream berkas PDF privat dengan pemeriksaan Policy anti-IDOR (403 untuk selain pemilik/HRD/Pimpinan).
     */
    public function downloadBerkas(PelamarOnboarding $pelamar, string $jenis): StreamedResponse
    {
        Gate::authorize('viewFiles', $pelamar);

        $path = match ($jenis) {
            'cv' => $pelamar->file_cv,
            'lamaran' => $pelamar->berkas_lamaran,
            'lengkap' => $pelamar->file_berkas_lengkap,
            default => null,
        };

        $disk = Storage::disk('private');

        if ($path === null || $path === '[DIHAPUS-RETENSI]' || ! $disk->exists($path)) {
            abort(404);
        }

        return $disk->download($path);
    }

    /**
     * SCR-ONB-08 — Verifikasi Silang Arsip SK & Penerbitan NIP ke Buku Induk (Dok. 6).
     */
    public function verifikasi(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $candidates = PelamarOnboarding::query()
            ->with(['lowongan.divisi', 'bukuInduk'])
            ->whereNotNull('no_sk_penerimaan')
            ->orderByDesc('tgl_sk_penerimaan')
            ->get();

        $golonganOptions = SkalaGolongan::query()
            ->orderBy('kode_golongan')
            ->get()
            ->mapWithKeys(fn (SkalaGolongan $g): array => [
                $g->kode_golongan => "{$g->kode_golongan} — Acuan {$g->pendidikan_acuan}",
            ])
            ->all();

        $jabatanOptions = SkJabatan::query()
            ->orderBy('id_jabatan')
            ->get()
            ->mapWithKeys(fn (SkJabatan $j): array => [
                $j->id_jabatan => "{$j->id_jabatan} — {$j->nama_jabatan}",
            ])
            ->all();

        $yearPrefix = now()->format('Y');
        $latestNip = BukuIndukPegawai::query()
            ->where('nip', 'like', $yearPrefix.'%')
            ->orderByDesc('nip')
            ->value('nip');
        $seq = $latestNip !== null ? ((int) substr((string) $latestNip, strlen($yearPrefix))) + 1 : 2;
        $suggestedNip = $yearPrefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

        return view('onboarding.verifikasi-induk', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'candidates' => $candidates,
            'golonganOptions' => $golonganOptions,
            'jabatanOptions' => $jabatanOptions,
            'suggestedNip' => $suggestedNip,
        ]);
    }

    /**
     * Verifikasi berkas, terbitkan NIP atomik ke `buku_induk_pegawai`, dan transisikan akun pelamar -> `employee` (FR-09).
     */
    public function terbitkanNip(
        TerbitkanNipRequest $request,
        PelamarOnboarding $pelamar,
        AuditLogger $audit,
    ): RedirectResponse {
        $validated = $request->validated();

        /** @var BukuIndukPegawai $pegawai */
        $pegawai = DB::transaction(function () use ($pelamar, $validated): BukuIndukPegawai {
            /** @var PelamarOnboarding $locked */
            $locked = PelamarOnboarding::query()
                ->with('lowongan')
                ->whereKey($pelamar->id_pelamar)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->no_sk_penerimaan === null || $locked->file_berkas_lengkap === null) {
                abort(422, 'SK Penerimaan dan berkas lengkap PDF harus tersedia sebelum menerbitkan NIP.');
            }

            if (BukuIndukPegawai::query()->where('id_pelamar', $locked->id_pelamar)->exists()) {
                abort(422, 'NIP untuk pelamar ini sudah pernah diterbitkan ke Buku Induk Pegawai.');
            }

            $created = BukuIndukPegawai::query()->create([
                'nip' => $validated['nip'],
                'id_pelamar' => $locked->id_pelamar,
                'kode_golongan' => $validated['kode_golongan'],
                'id_jabatan' => $validated['id_jabatan'] ?: null,
                'id_divisi' => $locked->lowongan->id_divisi,
                'nama_pegawai' => $locked->nama_pelamar,
                'pendidikan' => $locked->pendidikan_pelamar,
                'tgl_masuk_kerja' => $validated['tgl_masuk_kerja'],
                'status_pegawai' => 'Aktif',
            ]);

            if ($locked->user_id !== null) {
                $user = User::query()->find($locked->user_id);
                if ($user !== null) {
                    $user->forceFill([
                        'role' => Role::Employee->value,
                        'nip' => $validated['nip'],
                    ])->save();
                }
            }

            return $created;
        });

        $audit->record(
            tabelTerdampak: 'buku_induk_pegawai',
            idBaris: $pegawai->nip,
            aksi: 'NIP_ISSUED',
            nilaiBaru: "pelamar:{$pelamar->id_pelamar}; divisi:{$pegawai->id_divisi}",
        );

        return redirect()
            ->route('onboarding.verifikasi')
            ->with('status', 'NIP '.$pegawai->nip.' resmi diterbitkan dan dicatat pada Buku Induk Pegawai.');
    }
}
