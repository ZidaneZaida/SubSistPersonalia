{{--
    CMP-20 AuditTimeline — jejak peristiwa append-only (DESIGN.md Bagian 8).
    Dipakai pada layar dokumen terkunci dan (nanti) Log Audit Governance.
--}}
@props(['events' => []])

<section class="flex flex-col gap-3 border border-line bg-card p-4" aria-labelledby="audit-timeline-title">
    <h3 id="audit-timeline-title" class="text-base font-semibold">{{ $title ?? 'Linimasa Audit & Persetujuan' }}</h3>

    <ol class="flex flex-col gap-3 text-sm">
        @forelse ($events as $event)
            <li class="border-l-2 border-line pl-3">
                <p class="font-mono text-xs text-ink-secondary">
                    {{ $event['at'] }} · [{{ $event['actor'] }}]
                </p>
                <p>{{ $event['description'] }}</p>
                @if (! empty($event['locked']))
                    <x-ui.status-badge status="Terkunci" class="mt-1" />
                @endif
            </li>
        @empty
            <li class="text-ink-secondary">Belum ada peristiwa.</li>
        @endforelse
    </ol>
</section>
