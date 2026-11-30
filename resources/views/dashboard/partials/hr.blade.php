{{--
    Beranda HRD: antrean operasional + contoh tabel golongan & gaji pokok.
    Data [CONTOH FIKTIF] sampai modul Kompensasi terhubung (M6–M8).
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card label="Pegawai Aktif (Buku Induk)" value="184 / 200" meta="Kapasitas periode berjalan (92%)" />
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
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Gol.</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Jabatan</th>
                <th scope="col" class="border-b border-line px-3 py-2 text-right font-medium">Gaji Pokok 3 Bln (Rp)</th>
                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="border-b border-line px-3 py-2 font-mono font-tabular">9000001</td>
                <td class="border-b border-line px-3 py-2">Raka Pratama — Demo</td>
                <td class="border-b border-line px-3 py-2 font-mono">1A</td>
                <td class="border-b border-line px-3 py-2">Staf Administrasi</td>
                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">9.000.000</td>
                <td class="border-b border-line px-3 py-2"><x-ui.status-badge status="Di-ACC" /></td>
            </tr>
            <tr>
                <td class="border-b border-line px-3 py-2 font-mono font-tabular">9000002</td>
                <td class="border-b border-line px-3 py-2">Dina Lestari — Demo</td>
                <td class="border-b border-line px-3 py-2 font-mono">1A</td>
                <td class="border-b border-line px-3 py-2">Staf Gudang</td>
                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">9.000.000</td>
                <td class="border-b border-line px-3 py-2"><x-ui.status-badge status="Draf" /></td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="bg-subtle font-semibold">
                <td colspan="4" class="border-b border-line px-3 py-2">Total Keseluruhan (2 Baris) — [CONTOH FIKTIF]</td>
                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">18.000.000</td>
                <td class="border-b border-line px-3 py-2"></td>
            </tr>
        </tfoot>
    </table>
</div>

<p class="text-xs text-ink-secondary">
    Menampilkan 1–2 dari 200 pegawai aktif • Halaman 1/4 (50 baris per halaman)
</p>
