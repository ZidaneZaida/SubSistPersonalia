{{--
    CMP-01 ActionButton — DESIGN.md Bagian 8.
    Label wajib [Kata Kerja + Objek]; dilarang "Submit"/"OK".
    Tinggi minimum 44px (md) atau 36px dengan area klik 44px (sm).
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'loading' => false,
    'disabled' => false,
    'autofocus' => false,
])

@php
    $base = 'relative inline-flex items-center justify-center gap-2 rounded-xs border font-medium transition-colors duration-150 motion-reduce:transition-none';

    $sizes = [
        'md' => 'min-h-11 px-4 text-sm',
        'sm' => 'min-h-9 px-3 text-sm after:absolute after:inset-x-0 after:-inset-y-1 after:content-[\'\']',
    ];

    $variants = [
        'primary' => 'border-brand bg-brand text-on-primary hover:bg-brand-hover',
        'secondary' => 'border-line-strong bg-card text-ink-primary hover:bg-subtle',
        'danger' => 'border-danger-text bg-danger-text text-on-primary hover:opacity-90',
        'ghost' => 'border-transparent bg-transparent text-brand hover:bg-brand-subtle',
    ];

    $inert = $disabled || $loading;
    $classes = trim($base.' '.$sizes[$size].' '.$variants[$variant].' '.($inert ? 'cursor-not-allowed opacity-50' : ''));
    $tag = $href && ! $inert ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if ($tag === 'a')
        href="{{ $href }}"
    @else
        type="{{ $type }}" @disabled($inert)
    @endif
    @if ($loading) aria-busy="true" @endif
    @if ($autofocus) autofocus @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    @if ($loading)
        <span class="size-3 animate-spin rounded-full border-2 border-current border-t-transparent motion-reduce:animate-none" aria-hidden="true"></span>
    @endif

    {{ $slot }}
</{{ $tag }}>
