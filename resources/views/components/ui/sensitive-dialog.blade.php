{{--
    CMP-10 SensitiveActionDialog — DESIGN.md Bagian 8.
    Wajib untuk aksi ireversibel: ACC seleksi/pelatihan/rekap, terbit SK, reset MFA,
    nonaktifkan akun. Tombol konfirmasi memakai label spesifik (bukan "OK"/"Submit").
    Varian destructive-confirm menaruh fokus awal pada tombol Batal.
--}}
@props([
    'id',
    'title',
    'confirmLabel',
    'description' => null,
    'variant' => 'approval-confirm',
    'triggerLabel' => null,
    'triggerVariant' => 'primary',
    'action' => null,
    'method' => 'POST',
])
@php
    $confirmVariant = $variant === 'destructive-confirm' ? 'danger' : 'primary';
@endphp

@if ($triggerLabel)
    <x-ui.action-button :variant="$triggerVariant" data-dialog-open="{{ $id }}">
        {{ $triggerLabel }}
    </x-ui.action-button>
@endif

<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    @if ($description) aria-describedby="{{ $id }}-description" @endif
    class="m-auto w-[min(32rem,calc(100vw-2rem))] border border-line bg-card p-0 text-ink-primary shadow-overlay"
>
    <div class="flex flex-col gap-4 p-6">
        <h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ $title }}</h2>

        @if ($description)
            <p id="{{ $id }}-description" class="text-sm text-ink-secondary">{{ $description }}</p>
        @endif

        {{ $slot }}

        <div class="flex flex-wrap justify-end gap-2 border-t border-line pt-4">
            {{-- Fokus awal pada Batal untuk aksi destruktif (DESIGN.md CMP-10) --}}
            <x-ui.action-button variant="secondary" data-dialog-close :autofocus="$variant === 'destructive-confirm'">
                Batal
            </x-ui.action-button>

            @if ($action)
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @if (strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    <x-ui.action-button type="submit" :variant="$confirmVariant">
                        {{ $confirmLabel }}
                    </x-ui.action-button>
                </form>
            @else
                <x-ui.action-button :variant="$confirmVariant" data-dialog-close>
                    {{ $confirmLabel }}
                </x-ui.action-button>
            @endif
        </div>
    </div>
</dialog>
