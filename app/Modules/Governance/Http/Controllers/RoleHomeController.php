<?php

namespace App\Modules\Governance\Http\Controllers;

use App\Models\User;
use App\Modules\Governance\Models\AuditPerubahan;
use App\Support\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Beranda operasional adaptif peran (SCR-CORE-01).
 *
 * Membaca metrik nyata tabel `users`, `audit_perubahan`, dan (bila sudah bermigrasi)
 * tabel Onboarding. Metrik modul Pegawai/Kompensasi tetap aman bernilai 0 hingga Sprint 3–4.
 */
class RoleHomeController
{
    /**
     * Render beranda sesuai peran pengguna yang sedang masuk.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $role = $user->roleEnum();

        return view('dashboard.beranda', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'userName' => $user->name,
            'metrics' => $this->resolveMetrics($user),
        ]);
    }

    /**
     * Kumpulkan ringkasan metrik aman per tabel yang sudah tersedia.
     *
     * @return array<string, mixed>
     */
    private function resolveMetrics(User $user): array
    {
        $hasLowongan = Schema::hasTable('lowongan_oprec');
        $hasPelamar = Schema::hasTable('pelamar_onboarding');
        $hasBukuInduk = Schema::hasTable('buku_induk_pegawai');
        $hasPelatihan = Schema::hasTable('program_pelatihan');
        $hasRiwayat = Schema::hasTable('riwayat_sertifikasi');
        $hasRekapGaji = Schema::hasTable('rekap_gaji');

        $akunAktif = User::query()
            ->where('is_active', true)
            ->count();

        $loginGagal24j = AuditPerubahan::query()
            ->where('aksi', 'LOGIN_FAILED')
            ->where('waktu', '>=', now()->subDay())
            ->count();

        $auditHariIni = AuditPerubahan::query()
            ->whereDate('waktu', now()->toDateString())
            ->count();

        $lowonganAktif = $hasLowongan
            ? DB::table('lowongan_oprec')
                ->where('status_lowongan', 'Buka')
                ->whereDate('tgl_tutup_oprec', '>=', now()->toDateString())
                ->count()
            : 0;

        $pelamarMenunggu = $hasPelamar
            ? DB::table('pelamar_onboarding')
                ->where('status_seleksi', 'Proses')
                ->count()
            : 0;

        $seleksiMenungguAcc = $hasPelamar
            ? DB::table('pelamar_onboarding')
                ->where('status_seleksi', 'Lulus')
                ->where('status_acc_seleksi', 'Pending')
                ->count()
            : 0;

        $pegawaiAktif = $hasBukuInduk
            ? DB::table('buku_induk_pegawai')
                ->where('status_pegawai', 'Aktif')
                ->count()
            : 0;

        $pelatihanMenungguAcc = $hasPelatihan
            ? DB::table('program_pelatihan')
                ->where('status_acc_pelatihan', 'Pending')
                ->count()
            : 0;

        $rekapMenungguAcc = $hasRekapGaji
            ? DB::table('rekap_gaji')
                ->where('status_acc_rekap', 'Diajukan')
                ->count()
            : 0;

        $rekapAccCount = $hasRekapGaji
            ? DB::table('rekap_gaji')
                ->where('status_acc_rekap', 'ACC')
                ->count()
            : 0;

        $employeeSuratTugas = 0;
        $employeeSertifikatLulus = 0;
        $employeePelatihanTotal = 0;
        $employeeNextTask = null;
        $employeeHasProfile = false;

        if ($user->roleEnum() === Role::Employee && $user->nip !== null && $hasBukuInduk) {
            $employeeHasProfile = DB::table('buku_induk_pegawai')
                ->where('nip', $user->nip)
                ->exists();

            if ($hasRiwayat && $hasPelatihan) {
                $employeePelatihanTotal = DB::table('riwayat_sertifikasi')
                    ->where('nip', $user->nip)
                    ->count();

                $employeeSuratTugas = DB::table('riwayat_sertifikasi')
                    ->where('nip', $user->nip)
                    ->whereNotNull('no_surat_tugas')
                    ->whereIn('status_kelulusan', ['Menunggu', 'Unggah Ulang'])
                    ->count();

                $employeeSertifikatLulus = DB::table('riwayat_sertifikasi')
                    ->where('nip', $user->nip)
                    ->where('status_kelulusan', 'Lulus')
                    ->count();

                $employeeNextTask = DB::table('riwayat_sertifikasi')
                    ->join('program_pelatihan', 'program_pelatihan.id_pelatihan', '=', 'riwayat_sertifikasi.id_pelatihan')
                    ->where('riwayat_sertifikasi.nip', $user->nip)
                    ->whereNotNull('riwayat_sertifikasi.no_surat_tugas')
                    ->orderByDesc('riwayat_sertifikasi.tgl_surat_tugas')
                    ->select([
                        'riwayat_sertifikasi.no_surat_tugas',
                        'riwayat_sertifikasi.tgl_surat_tugas',
                        'riwayat_sertifikasi.status_kelulusan',
                        'program_pelatihan.usulan_program_pelatihan',
                        'program_pelatihan.tgl_pelatihan',
                    ])
                    ->first();
            }
        }

        $applicantLatest = null;
        $applicantUploadUrl = null;
        if ($user->roleEnum() === Role::Applicant && $hasPelamar) {
            $applicantLatest = DB::table('pelamar_onboarding')
                ->join('lowongan_oprec', 'lowongan_oprec.id_lowongan', '=', 'pelamar_onboarding.id_lowongan')
                ->where('pelamar_onboarding.user_id', $user->id)
                ->orderByDesc('pelamar_onboarding.created_at')
                ->select([
                    'pelamar_onboarding.id_pelamar',
                    'pelamar_onboarding.id_lowongan',
                    'pelamar_onboarding.status_administrasi',
                    'pelamar_onboarding.status_wawancara',
                    'pelamar_onboarding.tgl_wawancara',
                    'pelamar_onboarding.lokasi_wawancara',
                    'pelamar_onboarding.status_seleksi',
                    'pelamar_onboarding.status_acc_seleksi',
                    'pelamar_onboarding.no_sk_penerimaan',
                    'pelamar_onboarding.file_berkas_lengkap',
                    'lowongan_oprec.posisi',
                ])
                ->first();

            if ($applicantLatest !== null && $applicantLatest->no_sk_penerimaan !== null) {
                $applicantUploadUrl = URL::temporarySignedRoute(
                    'calon-pegawai.berkas',
                    now()->addDays(7),
                    ['token' => $applicantLatest->id_pelamar],
                );
            }
        }

        return [
            'akun_aktif' => $akunAktif,
            'login_gagal_24j' => $loginGagal24j,
            'audit_hari_ini' => $auditHariIni,
            'lowongan_aktif' => $lowonganAktif,
            'pelamar_menunggu' => $pelamarMenunggu,
            'seleksi_menunggu_acc' => $seleksiMenungguAcc,
            'pegawai_aktif' => $pegawaiAktif,
            'pelatihan_menunggu_acc' => $pelatihanMenungguAcc,
            'rekap_menunggu_acc' => $rekapMenungguAcc,
            'rekap_acc_count' => $rekapAccCount,
            'employee_has_profile' => $employeeHasProfile,
            'employee_surat_tugas' => $employeeSuratTugas,
            'employee_sertifikat_lulus' => $employeeSertifikatLulus,
            'employee_pelatihan_total' => $employeePelatihanTotal,
            'employee_next_task' => $employeeNextTask,
            'employee_nip' => $user->nip,
            'applicant_latest' => $applicantLatest,
            'applicant_upload_url' => $applicantUploadUrl,
        ];
    }
}
