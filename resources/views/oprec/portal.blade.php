{{--
    SCR-ONB-01 — Portal Lowongan Kerja (Oprec) Publik.
    Hanya menampilkan lowongan aktif; tanpa data pelamar maupun statistik internal.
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
                    {{ $item['kode'] }}
                    <span class="text-ink-secondary" aria-hidden="true"> • </span>
                    Dibuka: <span class="text-ink-primary">{{ $item['dibuka'] }}</span>
                    <span class="text-ink-secondary" aria-hidden="true"> • </span>
                    Pendidikan: <span class="text-ink-primary">{{ $item['pendidikan'] }}</span>
                </p>

                <h2 class="mt-3 text-lg font-semibold">
                    {{ $item['judul'] }} — {{ $item['divisi'] }}
                </h2>

                <p class="mt-2 max-w-3xl text-sm text-ink-secondary">{{ $item['deskripsi'] }}</p>

                <div class="mt-4">
                    <x-ui.action-button :href="route('oprec.form', ['lowongan' => $item['kode']])">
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
