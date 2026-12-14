{{--
    SCR-PSD-01 — Usulan Rencana Pelatihan (Dok. 7, HRD).
    Peserta wajib berasal dari Buku Induk Pegawai berstatus Aktif (RB-01).
--}}
<x-layouts.app
    title="Usulan Pelatihan"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Pegawai & PSDM', 'Usulan Pelatihan (PSDM)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.pelatihan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="2" />

        <h2 class="text-xl font-semibold">Usulan Rencana Pelatihan (Input: Data Pegawai Buku Induk Aktif)</h2>

        @if (session('status'))
            <x-ui.toast variant="success" :message="session('status')" />
        @endif

        <section class="border border-line bg-card p-4">
            <h3 class="text-base font-semibold">Buat Usulan Pelatihan Baru (Dok. 7)</h3>

            <form method="POST" action="{{ route('psdm.pelatihan.store') }}" class="mt-4 flex max-w-3xl flex-col gap-4" novalidate>
                @csrf

                <div class="grid gap-4 md:grid-cols-2">
                    <x-ui.text-input
                        name="program"
                        label="Nama Program Pelatihan"
                        maxlength="150"
                        :value="old('program')"
                        :error="$errors->first('program')"
                        hint="Maksimal 150 karakter (X(150))."
                        tooltip="Nama program akan tercetak pada Dok. 7 (Usulan ACC) dan Dok. 8 (Surat Tugas)."
                        required
                    />

                    <x-ui.text-input
                        name="tgl_pelatihan"
                        label="Tanggal Pelaksanaan"
                        type="date"
                        :value="old('tgl_pelatihan', now()->addDays(14)->toDateString())"
                        :error="$errors->first('tgl_pelatihan')"
                        required
                    />
                </div>

                <fieldset class="flex flex-col gap-2 border border-line bg-subtle p-3">
                    <legend class="px-1 text-sm font-medium text-ink-primary">
                        Pilih Peserta dari Buku Induk Aktif (RB-01) <span class="text-danger-text">*</span>
                    </legend>

                    @if ($pesertaOptions !== [])
                        <div class="grid max-h-56 gap-2 overflow-y-auto sm:grid-cols-2">
                            @foreach ($pesertaOptions as $nip => $label)
                                <label class="flex items-center gap-2 text-sm text-ink-primary">
                                    <input
                                        type="checkbox"
                                        name="peserta[]"
                                        value="{{ $nip }}"
                                        @checked(in_array((string) $nip, (array) old('peserta', []), true))
                                        class="size-4 border-line-strong"
                                    >
                                    <span class="font-mono text-xs">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-danger-text">Belum ada pegawai berstatus Aktif di Buku Induk.</p>
                    @endif

                    @if ($errors->first('peserta') || $errors->first('peserta.0'))
                        <p role="alert" class="text-xs text-danger-text">
                            {{ $errors->first('peserta') ?: $errors->first('peserta.0') }}
                        </p>
                    @endif
                </fieldset>

                <div class="flex flex-wrap gap-3">
                    <x-ui.action-button type="submit">Ajukan Usulan ke Pimpinan</x-ui.action-button>

                    <x-ui.action-button :href="route('psdm.acc-pelatihan')" variant="secondary">
                        Lihat Dokumen ACC Pelatihan (Dok. 7)
                    </x-ui.action-button>
                </div>
            </form>
        </section>

        <div class="overflow-x-auto border border-line bg-card">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Daftar usulan rencana pelatihan PSDM</caption>
                <thead>
                    <tr class="bg-subtle text-left">
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">ID Pelatihan</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Program Pelatihan</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Tgl Pelaksanaan</th>
                        <th scope="col" class="border-b border-line px-3 py-2 text-right font-medium">Peserta</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status ACC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usulanList as $item)
                        <tr>
                            <td class="border-b border-line px-3 py-2 font-mono">{{ $item->id_pelatihan }}</td>
                            <td class="border-b border-line px-3 py-2">
                                <p class="font-medium">{{ $item->usulan_program_pelatihan }}</p>
                                @if ($item->catatan_acc)
                                    <p class="text-xs text-danger-text">Catatan Pimpinan: {{ $item->catatan_acc }}</p>
                                @endif
                            </td>
                            <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $item->tgl_pelatihan->format('d/m/Y') }}</td>
                            <td class="border-b border-line px-3 py-2 text-right font-mono">{{ $item->riwayatSertifikasi->count() }}</td>
                            <td class="border-b border-line px-3 py-2">
                                <x-ui.status-badge :status="$item->status_acc_pelatihan" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                                Belum ada usulan rencana pelatihan yang diajukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
