<?php

namespace App\Modules\PegawaiPsdm\Http\Controllers;

use App\Modules\Governance\Models\AuditPerubahan;
use App\Modules\Governance\Services\AuditLogger;
use App\Modules\Kompensasi\Models\SkalaGolongan;
use App\Modules\Kompensasi\Models\SkJabatan;
use App\Modules\Onboarding\Models\Divisi;
use App\Modules\PegawaiPsdm\Http\Requests\UpdateEmployeeRequest;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Support\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Buku Induk Pegawai & profil detail (SCR-EMP-01/02, Dok. 6).
 *
 * Menampilkan seluruh pegawai PT ABC dengan paginasi server (25/50/100/200)
 * tanpa batas 200 baris, tanpa kolom `masa_kerja` statis (RB-05), dan tanpa
 * kolom nominal gaji (Guard U-25).
 */
class EmployeeController
{
    /**
     * SCR-EMP-01 — daftar Buku Induk dengan filter divisi, golongan, status, pencarian, & paginasi server.
     */
    public function index(Request $request): View
    {
        $role = $request->user()->roleEnum();
        $perPage = $request->integer('per_page', 50);
        $perPage = in_array($perPage, [25, 50, 100, 200], true) ? $perPage : 50;

        $filters = $this->extractFilters($request);

        $rows = $this->filteredQuery($filters)
            ->orderBy('nip')
            ->paginate($perPage)
            ->withQueryString();

        $aktifCount = BukuIndukPegawai::query()
            ->where('status_pegawai', 'Aktif')
            ->count();

        $divisiOptions = Divisi::query()->orderBy('id_divisi')->pluck('nama_divisi', 'id_divisi')->all();

        return view('pegawai.buku-induk', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isHr' => $role === Role::HrStaff,
            'rows' => $rows,
            'aktifCount' => $aktifCount,
            'perPage' => $perPage,
            'filters' => $filters,
            'filterDivisiLabel' => $filters['divisi'] !== ''
                ? ($divisiOptions[$filters['divisi']] ?? $filters['divisi'])
                : 'Semua Divisi',
            'filterStatusLabel' => $filters['status'] !== '' ? $filters['status'] : 'Semua Status',
            'filterGolonganLabel' => $filters['golongan'] !== '' ? $filters['golongan'] : 'Semua Golongan',
            'divisiOptions' => $divisiOptions,
            'golonganOptions' => SkalaGolongan::query()
                ->orderBy('kode_golongan')
                ->pluck('kode_golongan', 'kode_golongan')
                ->all(),
        ]);
    }

    /**
     * Unduh laporan PDF A4 Buku Induk terfilter tanpa kolom gaji (Dok. 6).
     */
    public function pdf(Request $request): HttpResponse
    {
        $filters = $this->extractFilters($request);

        // shortcut: batas cetak sinkron 2.000 baris pada PDF Dok. 6, pindahkan ke job bila skala melampaui batas.
        $rows = $this->filteredQuery($filters)
            ->orderBy('nip')
            ->limit(2000)
            ->get();

        $filterDivisiLabel = $filters['divisi'] !== ''
            ? (Divisi::query()->where('id_divisi', $filters['divisi'])->value('nama_divisi') ?? $filters['divisi'])
            : 'Semua Divisi';
        $filterStatusLabel = $filters['status'] !== '' ? $filters['status'] : 'Semua Status';

        $pdf = Pdf::loadView('pdf.buku-induk', [
            'rows' => $rows,
            'filters' => $filters,
            'filterDivisiLabel' => $filterDivisiLabel,
            'filterStatusLabel' => $filterStatusLabel,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('buku-induk-pegawai-'.now()->format('Ymd-His').'.pdf');
    }

    /**
     * SCR-EMP-02 — profil Buku Induk satu pegawai beserta sertifikat lulus & jejak mutasi.
     */
    public function show(Request $request, string $nip): View
    {
        $pegawai = BukuIndukPegawai::query()
            ->with([
                'divisi',
                'golongan',
                'jabatan',
                'pelamar',
                'riwayatSertifikasi' => fn ($query) => $query->with('pelatihan')->orderByDesc('tgl_sertifikat'),
            ])
            ->where('nip', $nip)
            ->firstOrFail();

        Gate::authorize('view', $pegawai);

        $role = $request->user()->roleEnum();
        $lulusSertifikat = $pegawai->riwayatSertifikasi->where('status_kelulusan', 'Lulus')->values();

        $auditEvents = AuditPerubahan::query()
            ->where('id_baris', $pegawai->nip)
            ->whereIn('tabel_terdampak', ['buku_induk_pegawai', 'pelamar_onboarding', 'riwayat_sertifikasi'])
            ->orderByDesc('waktu')
            ->limit(10)
            ->get();

        return view('pegawai.detail', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'isHr' => $role === Role::HrStaff,
            'pegawai' => $pegawai,
            'lulusSertifikat' => $lulusSertifikat,
            'auditEvents' => $auditEvents,
            'divisiOptions' => Divisi::query()->orderBy('id_divisi')->pluck('nama_divisi', 'id_divisi')->all(),
            'golonganOptions' => SkalaGolongan::query()
                ->orderBy('kode_golongan')
                ->get()
                ->mapWithKeys(fn (SkalaGolongan $g): array => [
                    $g->kode_golongan => "{$g->kode_golongan} ({$g->pendidikan_acuan})",
                ])
                ->all(),
            'jabatanOptions' => SkJabatan::query()
                ->orderBy('id_jabatan')
                ->get()
                ->mapWithKeys(fn (SkJabatan $j): array => [
                    $j->id_jabatan => "{$j->id_jabatan} — {$j->nama_jabatan}",
                ])
                ->all(),
        ]);
    }

    /**
     * Mutasi data master pegawai oleh HRD dengan pencatatan `nilai_lama` & `nilai_baru` di audit_perubahan (FR-23).
     */
    public function update(
        UpdateEmployeeRequest $request,
        string $nip,
        AuditLogger $audit,
    ): RedirectResponse {
        $pegawai = BukuIndukPegawai::query()->where('nip', $nip)->firstOrFail();
        Gate::authorize('update', $pegawai);

        $validated = $request->validated();
        $newJabatan = isset($validated['id_jabatan']) && $validated['id_jabatan'] !== '' ? $validated['id_jabatan'] : null;

        $oldValues = [
            'divisi' => $pegawai->id_divisi,
            'golongan' => $pegawai->kode_golongan,
            'jabatan' => $pegawai->id_jabatan ?? '-',
            'pendidikan' => $pegawai->pendidikan,
            'status' => $pegawai->status_pegawai,
        ];

        $newValues = [
            'divisi' => $validated['id_divisi'],
            'golongan' => $validated['kode_golongan'],
            'jabatan' => $newJabatan ?? '-',
            'pendidikan' => $validated['pendidikan'],
            'status' => $validated['status_pegawai'],
        ];

        $pegawai->forceFill([
            'id_divisi' => $validated['id_divisi'],
            'kode_golongan' => $validated['kode_golongan'],
            'id_jabatan' => $newJabatan,
            'pendidikan' => $validated['pendidikan'],
            'status_pegawai' => $validated['status_pegawai'],
        ])->save();

        $oldDiff = [];
        $newDiff = [];
        foreach ($oldValues as $key => $oldVal) {
            if ($oldVal !== $newValues[$key]) {
                $oldDiff[] = "{$key}:{$oldVal}";
                $newDiff[] = "{$key}:{$newValues[$key]}";
            }
        }

        if ($oldDiff !== []) {
            $audit->record(
                tabelTerdampak: 'buku_induk_pegawai',
                idBaris: $pegawai->nip,
                aksi: 'PEGAWAI_MUTASI',
                nilaiLama: implode('; ', $oldDiff),
                nilaiBaru: implode('; ', $newDiff),
            );
        }

        return redirect()
            ->route('pegawai.profil', ['nip' => $pegawai->nip])
            ->with('status', 'Data Buku Induk pegawai '.$pegawai->nip.' berhasil diperbarui dan dicatat pada log audit.');
    }

    /**
     * Ekstrak filter pencarian dan atribut kepegawaian dari query string.
     *
     * @return array{q: string, divisi: string, golongan: string, status: string}
     */
    private function extractFilters(Request $request): array
    {
        return [
            'q' => trim($request->string('q')->toString()),
            'divisi' => trim($request->string('divisi')->toString()),
            'golongan' => trim($request->string('golongan')->toString()),
            'status' => trim($request->string('status')->toString()),
        ];
    }

    /**
     * Bangun query terfilter pada `buku_induk_pegawai` (tanpa menyentuh tabel gaji).
     *
     * @param  array{q: string, divisi: string, golongan: string, status: string}  $filters
     * @return Builder<BukuIndukPegawai>
     */
    private function filteredQuery(array $filters): Builder
    {
        return BukuIndukPegawai::query()
            ->with(['divisi', 'golongan', 'jabatan'])
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $like = '%'.addcslashes($filters['q'], '%_').'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('nip', 'ilike', $like)
                        ->orWhere('nama_pegawai', 'ilike', $like);
                });
            })
            ->when($filters['divisi'] !== '', fn (Builder $query) => $query->where('id_divisi', $filters['divisi']))
            ->when($filters['golongan'] !== '', fn (Builder $query) => $query->where('kode_golongan', $filters['golongan']))
            ->when(in_array($filters['status'], ['Aktif', 'Non-Aktif'], true), fn (Builder $query) => $query->where('status_pegawai', $filters['status']));
    }
}
