<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Modules\Onboarding\Models\LowonganOprec;
use App\Modules\Onboarding\Models\PelamarOnboarding;
use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Support\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Alat bantu pengembangan: indeks layar & masuk cepat per peran.
 *
 * Seluruh method hanya boleh diakses pada lingkungan lokal/pengujian
 * (ditegakkan pada pendaftaran rute); tidak pernah terdaftar di produksi.
 */
class DevController extends Controller
{
    /**
     * Indeks seluruh layar yang sudah dibangun beserta status guard-nya.
     */
    public function screens(): View
    {
        $sampleLowongan = Schema::hasTable('lowongan_oprec')
            ? LowonganOprec::query()->terbuka()->orderBy('id_lowongan')->value('id_lowongan')
            : null;

        $sampleNip = Schema::hasTable('buku_induk_pegawai')
            ? BukuIndukPegawai::query()->orderBy('nip')->value('nip')
            : null;

        $sampleSkPelamar = Schema::hasTable('pelamar_onboarding')
            ? PelamarOnboarding::query()->whereNotNull('no_sk_penerimaan')->orderByDesc('tgl_sk_penerimaan')->value('id_pelamar')
            : null;

        $signedDossier = is_string($sampleSkPelamar) && $sampleSkPelamar !== ''
            ? URL::temporarySignedRoute('calon-pegawai.berkas', now()->addDay(), ['token' => $sampleSkPelamar])
            : null;

        return view('dev.screens', [
            'roles' => Role::cases(),
            'screens' => $this->screenIndex(),
            'sampleLowongan' => $sampleLowongan,
            'sampleNip' => $sampleNip,
            'signedDossier' => $signedDossier,
        ]);
    }

    /**
     * Masuk sebagai akun demo peran tertentu tanpa mengetik kata sandi.
     */
    public function loginAs(Request $request, Role $role): RedirectResponse
    {
        $user = User::query()->where('role', $role)->first();

        if ($user === null) {
            return redirect()->route('dev.screens')
                ->withErrors(['role' => 'Akun untuk peran '.$role->label().' belum di-seed. Jalankan: php artisan db:seed']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda');
    }

    /**
     * Daftar layar beserta peran yang diizinkan (sumber: DESIGN.md Bagian 6).
     *
     * @return list<array{screen: string, name: string, route: string, roles: string, guard: string}>
     */
    private function screenIndex(): array
    {
        return [
            ['screen' => 'SCR-AUTH-01', 'name' => 'Masuk (Login)', 'route' => 'login', 'roles' => 'Publik', 'guard' => 'guest + throttle'],
            ['screen' => 'SCR-AUTH-03', 'name' => 'Keamanan Akun', 'route' => 'akun.keamanan', 'roles' => 'Semua peran', 'guard' => 'auth'],
            ['screen' => 'SCR-CORE-01', 'name' => 'Beranda Operasional', 'route' => 'beranda', 'roles' => 'Semua peran', 'guard' => 'auth'],
            ['screen' => 'SCR-ONB-01', 'name' => 'Portal Oprec Publik', 'route' => 'oprec.index', 'roles' => 'Publik', 'guard' => '—'],
            ['screen' => 'SCR-ONB-02', 'name' => 'Formulir Lamaran', 'route' => 'oprec.form', 'roles' => 'Publik', 'guard' => 'throttle'],
            ['screen' => 'SCR-ONB-03', 'name' => 'Kelola Lowongan', 'route' => 'onboarding.lowongan', 'roles' => 'HRD', 'guard' => 'role:hr_staff'],
            ['screen' => 'SCR-ONB-04', 'name' => 'Penilaian Seleksi', 'route' => 'onboarding.seleksi', 'roles' => 'HRD', 'guard' => 'role:hr_staff'],
            ['screen' => 'SCR-ONB-05', 'name' => 'Laporan & ACC Seleksi', 'route' => 'onboarding.laporan-seleksi', 'roles' => 'HRD, Pimpinan', 'guard' => 'role:hr_staff,executive'],
            ['screen' => 'SCR-ONB-06', 'name' => 'SK Penerimaan', 'route' => 'onboarding.sk-penerimaan', 'roles' => 'HRD', 'guard' => 'role:hr_staff + U-06'],
            ['screen' => 'SCR-ONB-08', 'name' => 'Verifikasi → Buku Induk', 'route' => 'onboarding.verifikasi', 'roles' => 'HRD', 'guard' => 'role:hr_staff'],
            ['screen' => 'SCR-EMP-01', 'name' => 'Buku Induk Pegawai', 'route' => 'pegawai.buku-induk', 'roles' => 'HRD, Pimpinan', 'guard' => 'role:hr_staff,executive'],
            ['screen' => 'SCR-EMP-02', 'name' => 'Profil Detail Pegawai', 'route' => 'pegawai.profil', 'roles' => 'HRD, Pimpinan, Pegawai (NIP sendiri)', 'guard' => 'Policy + masking PII'],
            ['screen' => 'SCR-PSD-01', 'name' => 'Usulan Pelatihan', 'route' => 'psdm.pelatihan', 'roles' => 'HRD', 'guard' => 'role:hr_staff + RB-01'],
            ['screen' => 'SCR-PSD-02', 'name' => 'ACC Rencana Pelatihan', 'route' => 'psdm.acc-pelatihan', 'roles' => 'HRD, Pimpinan', 'guard' => 'role:hr_staff,executive'],
            ['screen' => 'SCR-PSD-03', 'name' => 'Surat Tugas', 'route' => 'psdm.surat-tugas', 'roles' => 'HRD, Pegawai', 'guard' => 'role:hr_staff,employee + U-13'],
            ['screen' => 'SCR-PSD-04', 'name' => 'Arsip Sertifikat', 'route' => 'psdm.arsip-sertifikat', 'roles' => 'HRD, Pegawai', 'guard' => 'role:hr_staff,employee'],
            ['screen' => 'SCR-KOM-01', 'name' => 'SK Jabatan & Golongan', 'route' => 'kompensasi.referensi', 'roles' => 'HRD, Pimpinan', 'guard' => 'role:hr_staff,executive'],
            ['screen' => 'SCR-KOM-02', 'name' => 'Proses Gaji Pokok', 'route' => 'kompensasi.gaji-pokok', 'roles' => 'HRD', 'guard' => 'role:hr_staff'],
            ['screen' => 'SCR-KOM-03', 'name' => 'Tunjangan & Draf Rekap', 'route' => 'kompensasi.draf-rekap', 'roles' => 'HRD', 'guard' => 'role:hr_staff + U-25'],
            ['screen' => 'SCR-KOM-04', 'name' => 'ACC Rekap', 'route' => 'kompensasi.acc-rekap', 'roles' => 'Pimpinan', 'guard' => 'role:executive + RB-04'],
            ['screen' => 'SCR-KOM-05', 'name' => 'Distribusi Rekap', 'route' => 'kompensasi.distribusi', 'roles' => 'HRD, Penggajian', 'guard' => 'role + U-25'],
            ['screen' => 'SCR-GOV-01', 'name' => 'Log Audit', 'route' => 'governance.audit-log', 'roles' => 'Admin, Pimpinan', 'guard' => 'role:sys_admin,executive'],
            ['screen' => 'SCR-GOV-02', 'name' => 'Manajemen Akun RBAC', 'route' => 'governance.pengguna', 'roles' => 'Admin', 'guard' => 'role:sys_admin'],
        ];
    }
}
