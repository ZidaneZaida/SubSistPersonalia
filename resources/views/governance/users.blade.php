{{--
    SCR-GOV-02 — Manajemen Akun Internal & Hak Akses Peran (RBAC).
    Pemisahan tugas (SoD): Admin Sistem mengelola akun & peran tanpa akses
    nominal gaji maupun hak ACC Pimpinan.
--}}
<x-layouts.app
    title="Manajemen Akun & Peran"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Governance', 'Manajemen Akun & Peran (RBAC)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="governance.pengguna" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">Manajemen Akun Internal &amp; Hak Akses Peran (RBAC)</h2>

        <p class="text-sm text-ink-secondary">
            Pemisahan tugas (SoD): Admin Sistem mengelola akun &amp; RBAC tanpa akses nominal gaji atau hak ACC.
        </p>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <form method="POST" action="{{ route('governance.pengguna.store') }}" class="flex max-w-2xl flex-wrap items-end gap-3" novalidate>
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">

            <div class="min-w-48">
                <x-ui.text-input
                    name="nip"
                    label="NIP Pegawai"
                    :value="old('nip')"
                    :error="$errors->first('nip')"
                    hint="7 digit angka."
                    tooltip="Akun hanya dapat dibuat untuk pegawai yang sudah tercatat di Buku Induk."
                    mono
                    required
                />
            </div>

            <div class="min-w-56">
                <x-ui.select-field
                    name="peran"
                    label="Peran RBAC"
                    :options="$peranOptions"
                    :selected="old('peran')"
                    :error="$errors->first('peran')"
                    placeholder="— Pilih peran —"
                    required
                />
            </div>

            <x-ui.action-button type="submit">Tambah Akun Internal (RBAC)</x-ui.action-button>
        </form>

        <x-ui.ledger-table
            caption="Akun internal beserta peran RBAC dan status MFA"
            :summary="'Total '.count($akun).' akun • Data [CONTOH FIKTIF].'"
            :columns="[
                'nip' => ['label' => 'NIP', 'mono' => true],
                'nama' => ['label' => 'Nama Pegawai'],
                'peran' => ['label' => 'Peran RBAC'],
                'mfa' => ['label' => 'Status MFA'],
                'status' => ['label' => 'Status Akun'],
            ]"
            :rows="$akun"
        />

        <x-ui.document-lock-banner
            variant="guard-blocked"
            title="1 akun belum mengaktifkan MFA"
            description="Akun berperan HRD, Pimpinan, Penggajian, dan Admin wajib MFA sebelum mengakses layar domain."
        />
    </div>
</x-layouts.app>
