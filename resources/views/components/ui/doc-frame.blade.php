{{--
    CMP-11 OfficialDocumentFrame — bingkai dokumen resmi A4 (DESIGN.md Bagian 6).
    Dipakai layar dokumen (Dok. 3, 4, 6, 8) dan template cetak.
    Kop menampilkan instansi + label rangkap; footer memuat pengesahan digital.
--}}
@props([
    'title',
    'kop' => 'PT ABC — BAGIAN PERSONALIA / HRD',
    'rangkap' => null,
    'metadata' => [],
    'total' => null,
    'totalLabel' => 'Total Seluruhnya',
    'disusunOleh' => 'Bagian Personalia / HRD',
    'disusunPada' => null,
    'disahkanPada' => null,
])

<article class="border border-line bg-card p-6 text-ink-primary" aria-labelledby="doc-title">
    <header class="flex flex-wrap items-start justify-between gap-2 border-b border-line pb-3">
        <p class="text-base font-semibold">{{ $kop }}</p>

        @if ($rangkap)
            <p class="font-mono text-xs font-semibold text-brand">[{{ $rangkap }}]</p>
        @endif
    </header>

    <h2 id="doc-title" class="mt-4 text-lg font-semibold uppercase">{{ $title }}</h2>

    @if ($metadata !== [])
        <p class="mt-2 font-mono text-xs text-ink-secondary">
            @foreach ($metadata as $label => $value)
                {{ $label }}: {{ $value }}@unless ($loop->last) &nbsp;•&nbsp; @endunless
            @endforeach
        </p>
    @endif

    <div class="mt-4 border border-line bg-subtle p-4">
        {{ $slot }}
    </div>

    @if ($total)
        <p class="mt-4 font-mono text-sm font-semibold">
            {{ $totalLabel }}: {{ $total }} <span class="text-xs text-ink-secondary">[CONTOH FIKTIF]</span>
        </p>
    @endif

    <footer class="mt-4 grid gap-4 border-t border-line pt-3 text-xs text-ink-secondary sm:grid-cols-2">
        <div>
            <p>Disusun Oleh,</p>
            <p class="text-ink-primary">{{ $disusunOleh }}</p>
            @if ($disusunPada)
                <p class="font-mono">{{ $disusunPada }}</p>
            @endif
        </div>

        <div>
            <p>Disahkan (Di-ACC) Oleh,</p>
            <p class="text-ink-primary">Pimpinan / Atasan PT ABC</p>
            @if ($disahkanPada)
                <p class="font-mono">[Tercatat Digital — {{ $disahkanPada }}]</p>
            @endif
        </div>
    </footer>
</article>
