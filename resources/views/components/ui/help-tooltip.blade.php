{{--
    CMP-19 HelpTooltip — aturan rules.md #4 (tooltips + validasi).
    CSS-only: muncul saat hover maupun focus keyboard, tanpa JavaScript.
    Tombol pembuka selalu punya aria-label spesifik agar terbaca pembaca layar.
--}}
@props([
    'text',
    'label' => 'Bantuan',
])

@php
    $id = 'tip-'.Illuminate\Support\Str::slug($label.'-'.md5($text));
@endphp

<span class="group relative inline-flex align-middle">
    <button
        type="button"
        aria-describedby="{{ $id }}"
        aria-label="{{ $label }}"
        class="inline-flex size-5 items-center justify-center rounded-full border border-line-strong text-[11px] font-semibold text-ink-secondary hover:border-brand hover:text-brand"
    >
        <span aria-hidden="true">i</span>
    </button>

    <span
        id="{{ $id }}"
        role="tooltip"
        class="pointer-events-none absolute top-full left-0 z-10 mt-2 hidden w-64 border border-line bg-card p-3 text-xs text-ink-secondary shadow-overlay group-hover:block group-focus-within:block"
    >
        {{ $text }}
    </span>
</span>
