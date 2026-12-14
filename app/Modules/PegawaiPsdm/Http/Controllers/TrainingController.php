<?php

namespace App\Modules\PegawaiPsdm\Http\Controllers;

use App\Modules\Governance\Models\AuditPerubahan;
use App\Modules\Governance\Services\AuditLogger;
use App\Modules\PegawaiPsdm\Http\Requests\StoreSertifikatRequest;
use App\Modules\PegawaiPsdm\Http\Requests\StoreUsulanPelatihanRequest;
use App\Modules\PegawaiPsdm\Http\Requests\TolakPelatihanRequest;
use App\Modules\PegawaiPsdm\Http\Requests\VerifySertifikatRequest;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Modules\PegawaiPsdm\Models\ProgramPelatihan;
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
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller Event 2 — Pengembangan SDM (PSDM):
 * Usulan Pelatihan -> ACC/Tolak Pimpinan -> Surat Tugas PDF Ber-QR -> Unggah & Verifikasi Sertifikat.
 */
class TrainingController
{
    /**
     * Daftar 5 tahap resmi proses PSDM untuk step bar UI.
     *
     * @return list<string>
     */
    private function tahapan(): array
    {
        return ['Data Buku Induk (RB-01)', 'Usulan Pelatihan', 'ACC Pimpinan', 'Surat Tugas PDF', 'Arsip Sertifikat'];
    }

    /**
     * SCR-PSD-01 — formulir usulan rencana pelatihan (input dari Buku Induk Aktif).
     */
    public function usulan(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $usulanList = ProgramPelatihan::query()
            ->with(['riwayatSertifikasi.pegawai.divisi'])
            ->orderByDesc('created_at')
            ->get();

        $pesertaOptions = BukuIndukPegawai::query()
            ->where('status_pegawai', 'Aktif')
            ->orderBy('nip')
            ->get()
            ->mapWithKeys(fn (BukuIndukPegawai $p): array => [
                $p->nip => "{$p->nip} — {$p->nama_pegawai}",
            ])
            ->all();

        return view('psdm.usulan-pelatihan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'tahapan' => $this->tahapan(),
            'usulanList' => $usulanList,
            'pesertaOptions' => $pesertaOptions,
        ]);
    }

    /**
     * Simpan usulan pelatihan dan peserta Buku Induk Aktif dalam satu transaksi atomik (FR-10, RB-01).
     */
    public function storeUsulan(StoreUsulanPelatihanRequest $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validated();

        /** @var ProgramPelatihan $created */
        $created = DB::transaction(function () use ($validated): ProgramPelatihan {
            $year = now()->format('Y');
            $prefix = "PLT-{$year}-";
            $latest = ProgramPelatihan::query()
                ->where('id_pelatihan', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('id_pelatihan')
                ->value('id_pelatihan');

            $seq = $latest !== null ? ((int) substr((string) $latest, strlen($prefix))) + 1 : 1;
            $idPelatihan = $prefix.str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

            $pelatihan = ProgramPelatihan::query()->create([
                'id_pelatihan' => $idPelatihan,
                'usulan_program_pelatihan' => $validated['program'],
                'tgl_pelatihan' => $validated['tgl_pelatihan'],
                'status_acc_pelatihan' => 'Pending',
            ]);

            $rwtPrefix = "RWT-{$year}-";
            $latestRwt = RiwayatSertifikasi::query()
                ->where('id_riwayat', 'like', $rwtPrefix.'%')
                ->lockForUpdate()
                ->orderByDesc('id_riwayat')
                ->value('id_riwayat');
            $rwtSeq = $latestRwt !== null ? ((int) substr((string) $latestRwt, strlen($rwtPrefix))) + 1 : 1;

            foreach ($validated['peserta'] as $nip) {
                RiwayatSertifikasi::query()->create([
                    'id_riwayat' => $rwtPrefix.str_pad((string) $rwtSeq++, 4, '0', STR_PAD_LEFT),
                    'id_pelatihan' => $pelatihan->id_pelatihan,
                    'nip' => $nip,
                    'status_kelulusan' => 'Menunggu',
                ]);
            }

            return $pelatihan;
        });

        $audit->record(
            tabelTerdampak: 'program_pelatihan',
            idBaris: $created->id_pelatihan,
            aksi: 'PELATIHAN_USULAN',
            nilaiBaru: count($validated['peserta']).' peserta; program:'.$created->usulan_program_pelatihan,
        );

        return redirect()
            ->route('psdm.pelatihan')
            ->with('status', 'Usulan pelatihan '.$created->id_pelatihan.' tersimpan dan menunggu persetujuan Pimpinan.');
    }

    /**
     * SCR-PSD-02 — Laporan Usulan Rencana Pelatihan & ACC/Tolak Pimpinan (Dok. 7, FR-11).
     */
    public function acc(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $programs = ProgramPelatihan::query()
            ->with(['riwayatSertifikasi.pegawai.divisi', 'riwayatSertifikasi.pegawai.jabatan'])
            ->orderByDesc('created_at')
            ->get();

        $auditEvents = AuditPerubahan::query()
            ->where('tabel_terdampak', 'program_pelatihan')
            ->orderByDesc('waktu')
            ->limit(8)
            ->get();

        return view('psdm.acc-pelatihan', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isExecutive' => $role === Role::Executive,
            'isHr' => $role === Role::HrStaff,
            'tahapan' => $this->tahapan(),
            'programs' => $programs,
            'auditEvents' => $auditEvents,
        ]);
    }

    /**
     * Unduh PDF A4 Usulan Rencana Pelatihan & Pengesahan Pimpinan (Dok. 7).
     */
    public function downloadUsulanPdf(ProgramPelatihan $pelatihan): HttpResponse
    {
        $pelatihan->loadMissing(['riwayatSertifikasi.pegawai.divisi', 'riwayatSertifikasi.pegawai.jabatan']);

        $pdf = Pdf::loadView('pdf.usulan-pelatihan', [
            'program' => $pelatihan,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('usulan-pelatihan-'.$pelatihan->id_pelatihan.'.pdf');
    }

    /**
     * Sahkan (ACC) rencana pelatihan oleh Pimpinan (FR-11, membuka Guard U-13).
     */
    public function approvePelatihan(
        Request $request,
        ProgramPelatihan $pelatihan,
        AuditLogger $audit,
    ): RedirectResponse {
        $actor = $request->user();
        $oldStatus = $pelatihan->status_acc_pelatihan;

        $pelatihan->forceFill([
            'status_acc_pelatihan' => 'ACC',
            'tgl_acc_pelatihan' => now()->toDateString(),
            'disetujui_oleh_user_id' => $actor->id,
            'disetujui_oleh' => $actor->name,
            'catatan_acc' => null,
        ])->save();

        $audit->record(
            tabelTerdampak: 'program_pelatihan',
            idBaris: $pelatihan->id_pelatihan,
            aksi: 'PELATIHAN_ACC',
            nilaiLama: $oldStatus,
            nilaiBaru: 'ACC',
        );

        return redirect()
            ->route('psdm.acc-pelatihan')
            ->with('status', 'Usulan pelatihan '.$pelatihan->id_pelatihan.' resmi Di-ACC Pimpinan (U-12). Penerbitan Surat Tugas terbuka.');
    }

    /**
     * Tolak usulan pelatihan oleh Pimpinan dengan catatan perbaikan wajib (FR-11).
     */
    public function rejectPelatihan(
        TolakPelatihanRequest $request,
        ProgramPelatihan $pelatihan,
        AuditLogger $audit,
    ): RedirectResponse {
        if ($pelatihan->status_acc_pelatihan === 'ACC') {
            abort(422, 'Usulan pelatihan yang sudah Di-ACC tidak dapat ditolak melalui jalur ini.');
        }

        $actor = $request->user();
        $catatan = $request->validated()['catatan_acc'];

        $pelatihan->forceFill([
            'status_acc_pelatihan' => 'Tolak',
            'tgl_acc_pelatihan' => null,
            'disetujui_oleh_user_id' => $actor->id,
            'disetujui_oleh' => $actor->name,
            'catatan_acc' => $catatan,
        ])->save();

        $audit->record(
            tabelTerdampak: 'program_pelatihan',
            idBaris: $pelatihan->id_pelatihan,
            aksi: 'PELATIHAN_DITOLAK',
            nilaiBaru: $catatan,
        );

        return redirect()
            ->route('psdm.acc-pelatihan')
            ->with('status', 'Usulan pelatihan '.$pelatihan->id_pelatihan.' ditolak dan dikembalikan dengan catatan.');
    }

    /**
     * SCR-PSD-03 — Penerbitan & Unduh Surat Tugas Pelatihan PDF Digital Ber-QR (Dok. 8).
     */
    public function suratTugas(Request $request): View
    {
        $user = $request->user();
        $role = $user->roleEnum();
        $isHr = $role === Role::HrStaff;

        $programs = collect();
        $assignments = collect();
        $qrPreviews = [];

        if ($isHr) {
            $programs = ProgramPelatihan::query()
                ->with(['riwayatSertifikasi.pegawai.divisi', 'riwayatSertifikasi.pegawai.jabatan'])
                ->orderByDesc('created_at')
                ->get();

            foreach ($programs as $program) {
                foreach ($program->riwayatSertifikasi as $row) {
                    if ($row->st_qr_hash !== null) {
                        $qrPreviews[$row->id_riwayat] = QrVerification::svgDataUri(
                            route('dokumen.verifikasi', ['hash' => $row->st_qr_hash]),
                            110,
                        );
                    }
                }
            }
        } else {
            $assignments = $user->nip
                ? RiwayatSertifikasi::query()
                    ->with(['pelatihan', 'pegawai.divisi', 'pegawai.jabatan'])
                    ->where('nip', $user->nip)
                    ->whereNotNull('no_surat_tugas')
                    ->orderByDesc('tgl_surat_tugas')
                    ->get()
                : collect();

            foreach ($assignments as $row) {
                if ($row->st_qr_hash !== null) {
                    $qrPreviews[$row->id_riwayat] = QrVerification::svgDataUri(
                        route('dokumen.verifikasi', ['hash' => $row->st_qr_hash]),
                        110,
                    );
                }
            }
        }

        $guardBlocked = $isHr && ($programs->isEmpty() || $programs->contains(fn (ProgramPelatihan $p): bool => ! $p->isApproved()));

        return view('psdm.surat-tugas', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isHr' => $isHr,
            'tahapan' => $this->tahapan(),
            'programs' => $programs,
            'assignments' => $assignments,
            'qrPreviews' => $qrPreviews,
            'guardBlocked' => $guardBlocked,
        ]);
    }

    /**
     * Terbitkan nomor Surat Tugas dan hash QR atomik untuk setiap peserta pelatihan (FR-12, Guard U-13).
     */
    public function terbitkanSuratTugas(
        ProgramPelatihan $pelatihan,
        AuditLogger $audit,
    ): RedirectResponse {
        if (! $pelatihan->isApproved()) {
            abort(422, 'Guard U-13: Surat Tugas hanya boleh diterbitkan setelah usulan pelatihan Di-ACC Pimpinan.');
        }

        $issuedCount = DB::transaction(function () use ($pelatihan): int {
            /** @var ProgramPelatihan $lockedProgram */
            $lockedProgram = ProgramPelatihan::query()
                ->whereKey($pelatihan->id_pelatihan)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedProgram->isApproved()) {
                abort(422, 'Guard U-13: Surat Tugas hanya boleh diterbitkan setelah usulan pelatihan Di-ACC Pimpinan.');
            }

            $rows = RiwayatSertifikasi::query()
                ->where('id_pelatihan', $lockedProgram->id_pelatihan)
                ->lockForUpdate()
                ->orderBy('id_riwayat')
                ->get();

            $year = now()->format('Y');
            $prefix = "ST/PSDM/{$year}/";
            $latest = RiwayatSertifikasi::query()
                ->where('no_surat_tugas', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('no_surat_tugas')
                ->value('no_surat_tugas');

            $seq = $latest !== null ? ((int) substr((string) $latest, strlen($prefix))) + 1 : 1;
            $newlyIssued = 0;

            foreach ($rows as $row) {
                if ($row->no_surat_tugas !== null) {
                    continue;
                }

                $noSt = $prefix.str_pad((string) $seq++, 4, '0', STR_PAD_LEFT);
                $row->forceFill([
                    'no_surat_tugas' => $noSt,
                    'tgl_surat_tugas' => now()->toDateString(),
                    'st_qr_hash' => QrVerification::hash('SURAT_TUGAS', $noSt, $row->id_riwayat),
                ])->save();

                $newlyIssued++;
            }

            return $newlyIssued;
        });

        if ($issuedCount > 0) {
            $audit->record(
                tabelTerdampak: 'riwayat_sertifikasi',
                idBaris: $pelatihan->id_pelatihan,
                aksi: 'SURAT_TUGAS_TERBIT',
                nilaiBaru: "{$issuedCount} Surat Tugas PDF digital diterbitkan.",
            );
        }

        return redirect()
            ->route('psdm.surat-tugas')
            ->with('status', 'Surat Tugas PDF digital ber-QR untuk program '.$pelatihan->id_pelatihan.' siap diunduh.');
    }

    /**
     * Unduh PDF A4 Surat Tugas Pelatihan ber-QR (Dok. 8) dengan Policy anti-IDOR.
     */
    public function downloadSuratTugasPdf(RiwayatSertifikasi $riwayat): HttpResponse
    {
        Gate::authorize('view', $riwayat);

        abort_if($riwayat->no_surat_tugas === null || $riwayat->st_qr_hash === null, 404);

        $riwayat->loadMissing(['pelatihan', 'pegawai.divisi', 'pegawai.jabatan']);
        $verifyUrl = route('dokumen.verifikasi', ['hash' => $riwayat->st_qr_hash]);
        $qrDataUri = QrVerification::svgDataUri($verifyUrl, 130);

        $pdf = Pdf::loadView('pdf.surat-tugas', [
            'riwayat' => $riwayat,
            'verifyUrl' => $verifyUrl,
            'qrDataUri' => $qrDataUri,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('surat-tugas-'.$riwayat->id_riwayat.'.pdf');
    }

    /**
     * SCR-PSD-04 — Bukti Pelatihan & Arsip Sertifikat (Dok. 9, FR-13..14).
     */
    public function arsip(Request $request): View
    {
        $user = $request->user();
        $role = $user->roleEnum();
        $isHr = $role === Role::HrStaff;

        $query = RiwayatSertifikasi::query()
            ->with(['pelatihan', 'pegawai.divisi'])
            ->whereNotNull('no_surat_tugas')
            ->orderByDesc('updated_at');

        if (! $isHr) {
            if ($user->nip === null) {
                $records = collect();
            } else {
                $records = $query->where('nip', $user->nip)->get();
            }
        } else {
            $records = $query->get();
        }

        $uploadableOptions = $records
            ->filter(fn (RiwayatSertifikasi $row): bool => $row->canUploadCertificate())
            ->mapWithKeys(fn (RiwayatSertifikasi $row): array => [
                $row->id_riwayat => "{$row->no_surat_tugas} — {$row->pelatihan?->usulan_program_pelatihan} ({$row->nip})",
            ])
            ->all();

        return view('psdm.arsip-sertifikat', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isHr' => $isHr,
            'tahapan' => $this->tahapan(),
            'records' => $records,
            'uploadableOptions' => $uploadableOptions,
        ]);
    }

    /**
     * Simpan unggahan bukti sertifikat ke disk `private` dan reset status menuju verifikasi HRD (FR-13).
     */
    public function storeArsip(StoreSertifikatRequest $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validated();
        $riwayat = RiwayatSertifikasi::query()->findOrFail($validated['id_riwayat']);

        Gate::authorize('uploadCertificate', $riwayat);

        if ($riwayat->no_surat_tugas === null) {
            abort(422, 'Guard U-13: Surat Tugas belum diterbitkan untuk peserta ini.');
        }

        if ($riwayat->status_kelulusan === 'Lulus') {
            abort(422, 'Sertifikat yang sudah diverifikasi Lulus bersifat terkunci.');
        }

        $disk = Storage::disk('private');
        if ($riwayat->file_sertifikat && $disk->exists($riwayat->file_sertifikat)) {
            $disk->delete($riwayat->file_sertifikat);
        }

        $storedPath = $request->file('sertifikat')->store("psdm/sertifikat/{$riwayat->nip}", 'private');

        $riwayat->forceFill([
            'no_sertifikat' => $validated['no_sertifikat'],
            'nama_sertifikasi' => $validated['nama_sertifikasi'],
            'tgl_sertifikat' => $validated['tgl_sertifikat'],
            'file_sertifikat' => $storedPath,
            'status_kelulusan' => 'Menunggu',
            'catatan_verifikasi' => null,
        ])->save();

        $audit->record(
            tabelTerdampak: 'riwayat_sertifikasi',
            idBaris: $riwayat->nip,
            aksi: 'SERTIFIKAT_UNGGAH',
            nilaiBaru: "riwayat:{$riwayat->id_riwayat}; no:{$riwayat->no_sertifikat}",
        );

        return redirect()
            ->route('psdm.arsip-sertifikat')
            ->with('status', 'Bukti sertifikat '.$riwayat->no_sertifikat.' berhasil disimpan ke arsip privat untuk verifikasi HRD.');
    }

    /**
     * Stream unduhan berkas sertifikat privat dengan proteksi Policy anti-IDOR.
     */
    public function downloadSertifikat(RiwayatSertifikasi $riwayat): StreamedResponse
    {
        Gate::authorize('view', $riwayat);

        $disk = Storage::disk('private');
        if (! $riwayat->file_sertifikat || ! $disk->exists($riwayat->file_sertifikat)) {
            abort(404);
        }

        return $disk->download($riwayat->file_sertifikat);
    }

    /**
     * Verifikasi sertifikat oleh HRD (`Lulus`, `Tidak Lulus`, atau `Unggah Ulang` wajib alasan) (FR-14).
     */
    public function verifySertifikat(
        VerifySertifikatRequest $request,
        RiwayatSertifikasi $riwayat,
        AuditLogger $audit,
    ): RedirectResponse {
        if ($riwayat->file_sertifikat === null) {
            abort(422, 'Berkas sertifikat belum diunggah oleh peserta.');
        }

        $validated = $request->validated();
        $oldStatus = $riwayat->status_kelulusan;
        $nextStatus = $validated['status_kelulusan'];
        $catatan = isset($validated['catatan_verifikasi']) && trim((string) $validated['catatan_verifikasi']) !== ''
            ? trim((string) $validated['catatan_verifikasi'])
            : null;

        $riwayat->forceFill([
            'status_kelulusan' => $nextStatus,
            'catatan_verifikasi' => $catatan,
        ])->save();

        $audit->record(
            tabelTerdampak: 'riwayat_sertifikasi',
            idBaris: $riwayat->nip,
            aksi: 'SERTIFIKAT_VERIF',
            nilaiLama: $oldStatus,
            nilaiBaru: $nextStatus.($catatan !== null ? " ({$catatan})" : ''),
        );

        return redirect()
            ->route('psdm.arsip-sertifikat')
            ->with('status', 'Status verifikasi sertifikat '.$riwayat->id_riwayat.' diperbarui menjadi '.$nextStatus.'.');
    }
}
