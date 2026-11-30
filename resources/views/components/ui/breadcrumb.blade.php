{{--
    CMP-15 PageHeaderBreadcrumb — jejak lokasi hierarkis di bilah atas.
    Item terakhir adalah halaman aktif dan tidak ditautkan.
--}}
@props(['items' => []])

<nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1 text-sm text-ink-secondary">
        @foreach ($items as $label)
            <li class="flex items-center gap-1">
                @if (! $loop->last)
                    <a href="{{ url('/') }}" class="hover:text-brand">{{ $label }}</a>
                    <span aria-hidden="true">/</span>
                @else
                    <span class="text-ink-primary" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
