{{--
    Beranda HRD: antrean operasional + contoh tabel golongan & gaji pokok.
    Data [CONTOH FIKTIF] sampai modul Kompensasi terhubung (M6–M8).
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card label="Pegawai Aktif (Buku Induk)" value="6 / 200" meta="Pegawai demo siap uji alur kompensasi" />
    <x-ui.summary-card label="Berkas Menunggu Verifikasi" value="4 Berkas" meta="Event 1 — Onboarding" />
    <x-ui.summary-card label="Draf Rekap Gaji 3 Bln" value="1 Draf" meta="Menunggu ACC Pimpinan" />
</div>

<div class="overflow-x-auto border border-line bg-card">
    <table class="w-full border-collapse text-sm">
        <caption class="sr-only">Contoh golongan dan gaji pokok pegawai aktif</caption>
        <thead>
            <tr class="bg-subtle text-left">
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">NIP</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Nama Pegawai</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Pendidikan</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Gol.</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Jabatan (Tingkatan)</th>
                <th scope="col" class="border-b border-line px-3 py-2 text-right font-medium">Gaji Pokok 3 Bln (Rp)</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="border-b border-line px-3 py-2 font-mono font-tabular">9000001</td>
                <td class="border-b border-line px-3 py-2">Raka Pratama — Demo</td>
                <td class="border-b border-line px-3 py-2">SMA/SMK (2 thn)</td>
                <td class="border-b border-line px-3 py-2 font-mono">1A</td>
                <td class="border-b border-line px-3 py-2">Staf Administrasi (Tingkat 1)</td>
                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">9.000.000</td>
                <td class="border-b border-line px-3 py-2"><x-ui.status-badge status="Di-ACC" /></td>
            </tr>
            <tr>
                <td class="border-b border-line px-3 py-2 font-mono font-tabular">9000005</td>
                <td class="border-b border-line px-3 py-2">Hendra Wijaya — Demo</td>
                <td class="border-b border-line px-3 py-2">S1 (7 thn)</td>
                <td class="border-b border-line px-3 py-2 font-mono">3C</td>
                <td class="border-b border-line px-3 py-2">Kepala Bagian Keuangan (Tingkat 3)</td>
                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">18.300.000</td>
                <td class="border-b border-line px-3 py-2"><x-ui.status-badge status="Draf" /></td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="bg-subtle font-semibold">
                <td colspan="5" class="border-b border-line px-3 py-2">Total Keseluruhan (2 Baris Contoh) — [CONTOH FIKTIF]</td>
                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">27.300.000</td>
                <td class="border-b border-line px-3 py-2"></td>
            </tr>
        </tfoot>
    </table>
</div>

<div class="flex flex-wrap gap-3">
    <x-ui.action-button :href="route('kompensasi.referensi')">
        Lihat Matriks Gaji &amp; SK Jabatan
    </x-ui.action-button>

    <x-ui.action-button :href="route('pegawai.buku-induk')" variant="secondary">
        Buka Buku Induk Pegawai
    </x-ui.action-button>
</div>

<p class="text-xs text-ink-secondary">
    Menampilkan ringkasan 2 dari 6 pegawai demo (kapasitas s/d 200 pegawai aktif)
</p>
