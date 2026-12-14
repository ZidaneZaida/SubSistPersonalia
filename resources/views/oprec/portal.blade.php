{{--
    SCR-ONB-01 — Portal Lowongan Kerja (Oprec) Publik.
    Hanya menampilkan lowongan berstatus Buka; tanpa data pelamar maupun statistik internal.
--}}
<x-layouts.public title="Pengumuman Lowongan Kerja (Oprec)">
    <x-slot:nav>
        <a href="{{ route('oprec.index') }}" class="hover:text-brand">Lowongan Aktif</a>
        <span aria-hidden="true">•</span>
        <a href="{{ route('login') }}" class="hover:text-brand">Masuk Akun</a>
    </x-slot:nav>

    <h1 class="text-xl font-semibold">Pengumuman Lowongan Kerja (Oprec) Aktif</h1>

    <div class="mt-6 flex flex-col gap-6">
        @forelse ($lowongan as $item)
            <article class="border border-line bg-card p-6">
                <p class="font-mono text-xs text-brand">
                    {{ $item->id_lowongan }}
                    <span class="text-ink-secondary" aria-hidden="true"> • </span>
                    Periode: <span class="text-ink-primary">{{ $item->tgl_buka_oprec->format('d/m/Y') }} – {{ $item->tgl_tutup_oprec->format('d/m/Y') }}</span>
                    <span class="text-ink-secondary" aria-hidden="true"> • </span>
                    Pendidikan Min.: <span class="text-ink-primary">{{ $item->kualifikasi_pendidikan }}</span>
                </p>

                <h2 class="mt-3 text-lg font-semibold">
                    {{ $item->posisi }} — {{ $item->divisi?->nama_divisi ?? $item->id_divisi }}
                </h2>

                <p class="mt-2 max-w-3xl text-sm text-ink-secondary">{{ $item->info_oprec }}</p>

                <div class="mt-4">
                    <x-ui.action-button :href="route('oprec.form', ['lowongan' => $item->id_lowongan])">
                        Lamar Posisi
                    </x-ui.action-button>
                </div>
            </article>
        @empty
            <x-ui.state-feedback
                variant="empty"
                title="Belum ada lowongan aktif"
                description="Pengumuman Oprec berikutnya akan tampil di halaman ini."
            />
        @endforelse
    </div>
</x-layouts.public>
