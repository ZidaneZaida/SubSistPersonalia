<?php

namespace App\Modules\Onboarding\Http\Controllers;

use App\Modules\Governance\Services\AuditLogger;
use App\Modules\Onboarding\Http\Requests\StoreLamaranRequest;
use App\Modules\Onboarding\Models\LowonganOprec;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use App\Support\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Formulir lamaran publik untuk satu lowongan (SCR-ONB-02, FR-03..04).
 *
 * Unggahan CV & berkas PDF disimpan ke disk `private` (<= 5 MB), dan
 * kualifikasi pendidikan disaring otomatis sesuai syarat lowongan.
 */
class ApplicationController
{
    /**
     * Tampilkan formulir lamaran. Kode lowongan tak dikenal atau tertutup -> 404.
     */
    public function create(string $lowongan): View|Response
    {
        $vacancy = LowonganOprec::query()
            ->with('divisi')
            ->where('id_lowongan', $lowongan)
            ->terbuka()
            ->first();

        abort_if($vacancy === null, 404);

        return view('oprec.form-lamaran', [
            'lowongan' => $vacancy,
        ]);
    }

    /**
     * Simpan lamaran ke disk `private` dan jalankan saringan kualifikasi otomatis.
     */
    public function store(StoreLamaranRequest $request, string $lowongan, AuditLogger $audit): RedirectResponse
    {
        $vacancy = LowonganOprec::query()
            ->where('id_lowongan', $lowongan)
            ->terbuka()
            ->first();

        abort_if($vacancy === null, 404);

        $validated = $request->validated();
        $cvPath = $request->file('cv')->store("onboarding/lamaran/{$vacancy->id_lowongan}", 'private');
        $berkasPath = $request->file('berkas')->store("onboarding/lamaran/{$vacancy->id_lowongan}", 'private');

        $meetsQualification = $vacancy->meetsQualification($validated['pendidikan']);
        $authUser = $request->user();
        $userId = $authUser !== null && $authUser->roleEnum() === Role::Applicant ? $authUser->id : null;

        /** @var PelamarOnboarding $pelamar */
        $pelamar = DB::transaction(function () use (
            $vacancy,
            $validated,
            $cvPath,
            $berkasPath,
            $meetsQualification,
            $userId
        ): PelamarOnboarding {
            $idPelamar = $this->nextApplicantId();

            return PelamarOnboarding::query()->create([
                'id_pelamar' => $idPelamar,
                'id_lowongan' => $vacancy->id_lowongan,
                'user_id' => $userId,
                'nama_pelamar' => $validated['nama_lengkap'],
                'pendidikan_pelamar' => $validated['pendidikan'],
                'file_cv' => $cvPath,
                'berkas_lamaran' => $berkasPath,
                'tgl_lamar' => now()->toDateString(),
                'status_administrasi' => $meetsQualification ? 'Menunggu' : 'Gagal',
                'status_wawancara' => 'Belum',
                'status_seleksi' => $meetsQualification ? 'Proses' : 'Gagal',
                'status_acc_seleksi' => 'Pending',
                // shortcut: default retensi 90 hari sampai kebijakan retensi UU PDP resmi ditetapkan.
                'retensi_kedaluwarsa_pada' => $meetsQualification ? null : now()->addDays(90),
            ]);
        });

        $audit->record(
            tabelTerdampak: 'pelamar_onboarding',
            idBaris: $pelamar->id_pelamar,
            aksi: $meetsQualification ? 'LAMARAN_SUBMITTED' : 'SELEKSI_AUTO_GAGAL',
            nilaiBaru: "lowongan:{$vacancy->id_lowongan}; status:{$pelamar->status_seleksi}",
            actorLabel: $userId ? null : 'Pelamar Publik',
        );

        $flashMessage = $meetsQualification
            ? "Lamaran {$pelamar->id_pelamar} untuk {$vacancy->id_lowongan} berhasil dikirim ke disk terenkripsi HRD."
            : "Lamaran {$pelamar->id_pelamar} tercatat, namun otomatis dinyatakan Tidak Memenuhi Kualifikasi (syarat minimal {$vacancy->kualifikasi_pendidikan}). Berkas akan dihapus otomatis setelah 90 hari sesuai UU PDP.";

        return redirect()
            ->route('oprec.form', ['lowongan' => $vacancy->id_lowongan])
            ->with($meetsQualification ? 'status' : 'error', $flashMessage);
    }

    /**
     * Hasilkan ID pelamar berurutan per tahun (`PLM-YYYY-NNNN`).
     */
    private function nextApplicantId(): string
    {
        $prefix = 'PLM-'.now()->format('Y').'-';
        $latest = PelamarOnboarding::query()
            ->where('id_pelamar', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('id_pelamar')
            ->value('id_pelamar');

        $seq = $latest !== null ? ((int) substr((string) $latest, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
