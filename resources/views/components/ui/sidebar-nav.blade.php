{{--
    CMP-15 AppSidebarNav — DESIGN.md Bagian 8.
    Menu sudah difilter per peran di server (Navigation::for).
    Item yang layarnya belum dibangun tampil sebagai teks non-aktif dengan tooltip,
    bukan tautan mati; otomatis menjadi tautan begitu rutenya terdaftar.

    Latar sidebar mengikuti relung 96px pada ekspor: zona atas & bawah pakai
    `surface.subtle`, daftar menu tetap `surface.card` agar teks 14px kontras tinggi.
--}}
@props(['role', 'active' => null])

@php
    $sections = \App\Modules\Governance\Support\Navigation::for($role);
    $itemClass = 'block border-l-[3px] px-4 py-2 text-sm transition-colors duration-150 motion-reduce:transition-none';
    $currentRole = request()->route('role') ?? $role;
@endphp

<ul class="flex flex-col bg-subtle">
    @foreach ($sections as $section)
        @if ($section['label'])
            <li class="px-4 pt-4 pb-1 text-xs font-medium tracking-wide text-ink-secondary uppercase">
                {{ $section['label'] }}
            </li>
        @endif

        @foreach ($section['items'] as $item)
            <li class="bg-card">
                @if (Route::has($item['route']))
                    <a
                        href="{{ \App\Modules\Governance\Support\Navigation::url($item['route'], $currentRole) }}"
                        @if ($active === $item['route']) aria-current="page" @endif
                        class="{{ $itemClass }} {{ $active === $item['route']
                            ? 'border-brand bg-brand-subtle font-semibold text-ink-primary'
                            : 'border-transparent text-ink-secondary hover:bg-subtle hover:text-ink-primary' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @else
                    <span
                        aria-disabled="true"
                        title="Layar {{ $item['screen'] }} tersedia pada sprint berikutnya."
                        class="{{ $itemClass }} cursor-not-allowed border-transparent text-ink-secondary/60"
                    >
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    @endforeach
</ul>

<div class="h-24 border-t border-line bg-subtle"></div>

