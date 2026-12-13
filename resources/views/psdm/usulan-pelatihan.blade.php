{{--
    SCR-PSD-01 — Usulan Rencana Pelatihan (input dari Data Pegawai Buku Induk).
    Peserta wajib berasal dari Buku Induk Aktif (RB-01); divalidasi di server.
--}}
<x-layouts.app
    title="Usulan Pelatihan"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Pegawai & PSDM', 'Usulan Pelatihan (PSDM)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.pelatihan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="2" />

        <h2 class="text-xl font-semibold">Usulan Rencana Pelatihan (Input: Data Pegawai Buku Induk)</h2>

        @if (session('status'))
            <x-ui.toast variant="success" :message="session('status')" />
        @endif

        <form method="POST" action="{{ route('psdm.pelatihan.store') }}" class="flex max-w-2xl flex-col gap-4" novalidate>
            @csrf

            <x-ui.text-input
                name="program"
                label="Nama Program Pelatihan"
                :value="old('program', $usulan['program'])"
                :error="$errors->first('program')"
                hint="Contoh: Audit Kepatuhan Administrasi SDM."
                tooltip="Nama program akan tercetak pada Dok. 7 dan Dok. 8."
                required
            />

            <x-ui.select-field
                name="peserta[]"
                label="Pilih Peserta (Buku Induk Aktif)"
                :options="$pesertaOptions"
                :selected="old('peserta.0')"
                :error="$errors->first('peserta') ?: $errors->first('peserta.0')"
                tooltip="Hanya pegawai berstatus Aktif pada Buku Induk yang dapat diusulkan."
                placeholder="— Pilih pegawai —"
                required
            />

            <p class="text-xs text-ink-secondary">
                Usulan saat ini: <span class="font-mono">{{ $usulan['id'] }}</span> •
                {{ count($usulan['peserta']) }} peserta • status
                <x-ui.status-badge :status="$usulan['status']" class="ml-1" />
            </p>

            <div class="flex flex-wrap gap-3">
                <x-ui.action-button type="submit">Ajukan Usulan ke Pimpinan</x-ui.action-button>

                <x-ui.action-button :href="route('psdm.acc-pelatihan')" variant="secondary">
                    Lihat Dokumen ACC Pelatihan (Dok. 7)
                </x-ui.action-button>
            </div>
        </form>
    </div>
</x-layouts.app>
