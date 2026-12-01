<?php

namespace App\Modules\PegawaiPsdm\Http\Controllers;

use App\Modules\PegawaiPsdm\Support\DemoData;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Buku Induk Pegawai & profil detail (SCR-EMP-01/02).
 *
 * Daftar dibatasi 200 baris per periode rekapitulasi (PRD Bagian 1.1);
 * filter golongan/jabatan berasal dari tabel referensi (RB-01/B-13).
 */
class EmployeeController
{
    /**
     * SCR-EMP-01 — daftar Buku Induk dengan filter dan paginasi 25/50/100/200.
     */
    public function index(Request $request): View
    {
        $role = $request->user()->roleEnum();

        $perPage = $request->integer('per_page', 50);
        $perPage = in_array($perPage, [25, 50, 100, 200], true) ? $perPage : 50;

        $all = DemoData::pegawai();
        $golongan = $request->string('golongan')->toString();
        $jabatan = $request->string('jabatan')->toString();

        $rows = array_values(array_filter($all, static function (array $row) use ($golongan, $jabatan): bool {
            return ($golongan === '' || $row['golongan'] === $golongan)
                && ($jabatan === '' || $row['jabatan'] === $jabatan);
        }));

        return view('pegawai.buku-induk', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'rows' => $rows,
            'aktif' => count(array_filter($all, static fn (array $row): bool => $row['status'] === 'Aktif')),
            'perPage' => $perPage,
            'golongan' => $golongan,
            'jabatan' => $jabatan,
            'golonganOptions' => self::uniqueValues($all, 'golongan'),
            'jabatanOptions' => self::uniqueValues($all, 'jabatan'),
        ]);
    }

    /**
     * SCR-EMP-02 — profil Buku Induk satu pegawai. NIP tak dikenal → 404.
     */
    public function show(Request $request, string $nip): View|Response
    {
        $pegawai = DemoData::pegawaiByNip($nip);

        abort_if($pegawai === null, 404);

        $role = $request->user()->roleEnum();

        return view('pegawai.detail', [
            'role' => $role->value,
            'roleLabel' => $role->label(),
            'pegawai' => $pegawai,
            'sertifikasi' => DemoData::sertifikasi($nip),
            'tabs' => self::tabs($nip, $role->value),
        ]);
    }

    /**
     * Daftar tab profil; hanya tab "Ringkasan Induk" yang sudah dibangun,
     * tab lain dirender non-aktif supaya tidak menjadi tautan mati.
     *
     * @return array<int|string, array{label: string, href: string}>
     */
    private static function tabs(string $nip, string $role): array
    {
        $tabs = [];

        foreach (DemoData::profilTabs() as $index => $label) {
            $tabs[(string) ($index + 1)] = [
                'label' => $label,
                'href' => $index === 0 ? route('pegawai.profil', ['nip' => $nip, 'role' => $role]) : '#',
            ];
        }

        return $tabs;
    }

    /**
     * Nilai unik satu kolom, dipakai sebagai pilihan filter.
     *
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, string>
     */
    private static function uniqueValues(array $rows, string $key): array
    {
        $values = array_values(array_unique(array_column($rows, $key)));
        sort($values);

        return array_combine($values, $values);
    }
}
