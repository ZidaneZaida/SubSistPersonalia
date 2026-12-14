{{--
    Beranda Pegawai: penugasan Surat Tugas, sertifikasi, dan tautan profil Buku Induk pribadi (anti-IDOR).
--}}

@php
    $nextTask = $metrics['employee_next_task'] ?? null;
    $employeeNip = $metrics['employee_nip'] ?? null;
    $hasProfile = (bool) ($metrics['employee_has_profile'] ?? false);
@endphp

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card
        label="Surat Tugas Aktif"
        :value="($metrics['employee_surat_tugas'] ?? 0).' Tugas'"
        meta="Menunggu sertifikat / unggah ulang"
    />
    <x-ui.summary-card
        label="Sertifikat Terverifikasi"
        :value="($metrics['employee_sertifikat_lulus'] ?? 0).' Berkas'"
        meta="Status Lulus di Buku Induk"
    />
    <x-ui.summary-card
        label="Total Pelatihan Diikuti"
        :value="($metrics['employee_pelatihan_total'] ?? 0).' Kegiatan'"
        meta="Riwayat PSDM PT ABC"
    />
</div>

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Penugasan Pelatihan Terbaru</h3>

    @if ($nextTask)
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-xs text-ink-secondary">Nomor Surat Tugas</dt>
                <dd class="font-mono font-tabular">{{ $nextTask->no_surat_tugas }}</dd>
            </div>
            <div>
                <dt class="text-xs text-ink-secondary">Program Pelatihan</dt>
                <dd>{{ $nextTask->usulan_program_pelatihan }}</dd>
            </div>
            <div>
                <dt class="text-xs text-ink-secondary">Tanggal Pelaksanaan</dt>
                <dd class="font-mono font-tabular">{{ \Carbon\Carbon::parse($nextTask->tgl_pelatihan)->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-ink-secondary">Status Sertifikat</dt>
                <dd><x-ui.status-badge :status="$nextTask->status_kelulusan" /></dd>
            </div>
        </dl>
    @else
        <p class="text-sm text-ink-secondary">
            Belum ada Surat Tugas pelatihan aktif untuk NIP Anda ({{ $employeeNip ?? '—' }}).
        </p>
    @endif

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('psdm.surat-tugas')">
            Lihat Surat Tugas
        </x-ui.action-button>

        <x-ui.action-button :href="route('psdm.arsip-sertifikat')" variant="secondary">
            Unggah Bukti &amp; Sertifikat
        </x-ui.action-button>

        @if ($hasProfile && $employeeNip)
            <x-ui.action-button :href="route('pegawai.profil', ['nip' => $employeeNip])" variant="secondary">
                Profil Buku Induk Saya
            </x-ui.action-button>
        @endif

        <x-ui.action-button :href="route('akun.keamanan')" variant="secondary">
            Keamanan Akun
        </x-ui.action-button>
    </div>
</section>
