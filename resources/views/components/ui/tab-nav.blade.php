{{--
    CMP-22 TabNav — navigasi tab horizontal dengan indikator garis aktif.
    Tab non-aktif tetap <a> agar dapat di-bookmark dan dibuka di tab baru.
--}}
@props([
    'items' => [],
    'active' => null,
    'label' => 'Navigasi bagian',
])

<nav aria-label="{{ $label }}" class="border border-line bg-card">
    <ul class="flex flex-wrap">
        @foreach ($items as $key => $item)
            <li>
                @if (($item['href'] ?? '#') === '#')
                    <span
                        aria-disabled="true"
                        title="Tersedia pada sprint berikutnya."
                        class="block cursor-not-allowed border-b-2 border-transparent px-4 py-3 text-sm text-ink-secondary/60"
                    >
                        {{ $item['label'] }}
                    </span>
                @else
                    <a
                        href="{{ $item['href'] }}"
                        @if ($active === $key) aria-current="page" @endif
                        class="block border-b-2 px-4 py-3 text-sm {{ $active === $key
                            ? 'border-brand font-semibold text-ink-primary'
                            : 'border-transparent text-ink-secondary hover:bg-subtle hover:text-ink-primary' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
