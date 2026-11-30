{{--
    CMP-21 PaginationBar — navigasi halaman tabel berukuran besar (sampai 200 baris).
    Ukuran halaman mengikuti opsi baku 25/50/100/200; tautan mempertahankan
    parameter filter yang sedang aktif.
--}}
@props([
    'current' => 1,
    'lastPage' => 1,
    'total' => 0,
    'perPage' => 50,
    'options' => [25, 50, 100, 200],
])

<nav aria-label="Navigasi halaman tabel" class="flex flex-wrap items-center justify-between gap-3 border border-t-0 border-line bg-card px-3 py-2 text-xs text-ink-secondary">
    <p>
        Menampilkan {{ $total === 0 ? 0 : (($current - 1) * $perPage) + 1 }}–{{ min($current * $perPage, $total) }}
        dari {{ $total }} baris
    </p>

    <div class="flex flex-wrap items-center gap-2">
        <span class="font-mono">Halaman {{ $current }}/{{ max($lastPage, 1) }}</span>

        <form method="GET" class="flex items-center gap-2">
            @foreach (request()->except('per_page', 'page') as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach

            <label for="per-page" class="sr-only">Baris per halaman</label>
            <select
                id="per-page"
                name="per_page"
                class="min-h-11 border border-line-strong bg-card px-2 font-mono"
                onchange="this.form.submit()"
            >
                @foreach ($options as $option)
                    <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }} / halaman</option>
                @endforeach
            </select>

            <noscript>
                <button type="submit" class="min-h-11 border border-line-strong px-2">Terapkan</button>
            </noscript>
        </form>
    </div>
</nav>
