{{--
    SCR-PSD-03 — Surat Tugas Pelatihan (Dok. 8) dengan guard U-13.
    Surat Tugas hanya terbit setelah usulan Di-ACC Pimpinan; bila belum,
    tombol dinonaktifkan dan alasan blokir ditulis eksplisit.
--}}
<x-layouts.app
    title="Surat Tugas Pelatihan (Dok. 8)"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Pegawai & PSDM', 'Surat Tugas Pelatihan (Dok. 8)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.surat-tugas" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Blokir Surat Tugas (Guard U-13)"
                description="Usulan pelatihan masih berstatus Diusulkan. Surat Tugas hanya terbit setelah Di-ACC Pimpinan."
            />
        @endif

        <x-ui.step-bar :steps="$tahapan" :current="4" />

        <x-ui.doc-frame
            title="Surat Tugas Pelatihan Karyawan (Dok. 8)"
            rangkap="DOKUMEN PENUGASAN — PEGAWAI & ARSIP PSDM"
            :metadata="['No. Surat Tugas' => $nomorSuratTugas, 'ID Pelatihan' => $usulan['id'], 'Status Usulan' => $usulan['status']]"
            disusun-pada="24/11/2026 15:10 WIB"
            disahkan-pada="25/11/2026 09:30 WIB"
        >
            <dl class="grid gap-2 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-ink-secondary">Program</dt>
                    <dd>{{ $usulan['program'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Peserta</dt>
                    <dd class="font-mono">{{ implode(', ', $usulan['peserta']) }}</dd>
                </div>
            </dl>
        </x-ui.doc-frame>

        <div class="flex flex-wrap items-center gap-3">
            @if ($role === 'hr_staff')
                <x-ui.action-button :disabled="$guardBlocked" :href="$guardBlocked ? null : '#'">
                    Terbitkan Surat Tugas &amp; Arsipkan
                </x-ui.action-button>
            @endif

            <x-ui.action-button :href="route('psdm.arsip-sertifikat')" variant="secondary">
                Buka Bukti &amp; Arsip Sertifikat
            </x-ui.action-button>

            @if ($guardBlocked)
                <p class="text-xs text-danger-text">
                    Tunggu keputusan ACC Pimpinan pada layar ACC Rencana Pelatihan (Dok. 7).
                </p>
            @endif
        </div>
    </div>
</x-layouts.app>
