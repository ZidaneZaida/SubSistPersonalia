{{--
    CMP-18 DocumentStepBar — indikator tahapan proses (DESIGN.md Bagian 5.1).
    Status dibaca dari teks ("selesai", "aktif") sehingga tidak bergantung warna saja.
--}}
@props(['steps' => [], 'current' => 1])

<ol class="flex flex-wrap items-center gap-x-2 gap-y-1 border border-line bg-card px-4 py-3 text-sm">
    @foreach ($steps as $index => $label)
        @php
            $number = $index + 1;
            $isDone = $number < $current;
            $isCurrent = $number === $current;
        @endphp

        <li class="flex items-center gap-2">
            <span
                @if ($isCurrent) aria-current="step" @endif
                class="flex size-5 shrink-0 items-center justify-center rounded-full border text-[11px] font-semibold
                    {{ $isDone ? 'border-brand bg-brand text-on-primary' : ($isCurrent ? 'border-brand text-brand' : 'border-line-strong text-ink-secondary') }}"
            >
                {{ $isDone ? '✓' : $number }}
            </span>
            <span class="{{ $isCurrent ? 'font-semibold text-ink-primary' : ($isDone ? 'text-ink-secondary' : 'text-ink-secondary/80') }}">
                {{ $label }}
            </span>
            @if ($isDone)
                <span class="sr-only">(selesai)</span>
            @elseif ($isCurrent)
                <span class="sr-only">(tahap aktif)</span>
            @endif
        </li>

        @unless ($loop->last)
            <li aria-hidden="true" class="text-ink-secondary">→</li>
        @endunless
    @endforeach
</ol>
