{{--
    SCR-GOV-02 — Manajemen Akun Internal & Hak Akses Peran (RBAC).
    Pemisahan tugas (SoD): Admin Sistem mengelola akun & peran tanpa akses
    nominal gaji maupun hak ACC Pimpinan.
--}}
<x-layouts.app
    title="Manajemen Akun & Peran"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Keamanan & Audit', 'Manajemen Akun & Peran (RBAC)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="governance.pengguna" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">Manajemen Akun Internal &amp; Hak Akses Peran (RBAC)</h2>

        <p class="text-sm text-ink-secondary">
            Pemisahan tugas (SoD): Admin Sistem mengelola akun &amp; RBAC tanpa akses nominal gaji atau hak ACC Pimpinan.
        </p>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @if (session('error'))
            <x-ui.toast variant="danger" :message="session('error')" />
        @endif

        <section class="border border-line bg-card p-4">
            <h3 class="text-base font-semibold">Tambah Akun Pengguna Baru</h3>

            <form method="POST" action="{{ route('governance.pengguna.store') }}" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3" novalidate>
                @csrf

                <x-ui.text-input
                    name="name"
                    label="Nama Lengkap"
                    maxlength="100"
                    :value="old('name')"
                    :error="$errors->first('name')"
                    tooltip="Nama tampilan pemilik akun (maks. 100 karakter, X(100))."
                    required
                />

                <x-ui.text-input
                    name="email"
                    label="Email Perusahaan"
                    type="email"
                    maxlength="100"
                    :value="old('email')"
                    :error="$errors->first('email')"
                    tooltip="Alamat email unik untuk masuk ke sistem (maks. 100 karakter)."
                    required
                />

                <x-ui.text-input
                    name="nip"
                    label="NIP Pegawai (Opsional)"
                    maxlength="20"
                    :value="old('nip')"
                    :error="$errors->first('nip')"
                    hint="Opsional, maks. 20 karakter (X(20))."
                    tooltip="Jika diisi, pegawai juga dapat masuk menggunakan NIP ini selain email."
                    mono
                />

                <x-ui.select-field
                    name="role"
                    label="Peran RBAC"
                    :options="$peranOptions"
                    :selected="old('role')"
                    :error="$errors->first('role')"
                    placeholder="— Pilih peran —"
                    tooltip="Peran menentukan hak akses menu dan aksi di server (RBAC)."
                    required
                />

                <x-ui.text-input
                    name="password"
                    label="Kata Sandi Awal"
                    type="password"
                    maxlength="255"
                    :error="$errors->first('password')"
                    hint="Minimal 12 karakter (OWASP ASVS L2)."
                    tooltip="Sampaikan kata sandi sementara secara aman agar pengguna menggantinya di Keamanan Akun."
                    required
                />

                <div class="flex items-end">
                    <x-ui.action-button type="submit">Tambah Akun Pengguna</x-ui.action-button>
                </div>
            </form>
        </section>

        <form method="GET" action="{{ route('governance.pengguna') }}" class="flex flex-wrap items-end gap-3 border border-line bg-card p-4">
            <div class="min-w-56 flex-1">
                <x-ui.text-input
                    name="q"
                    id="filter-q"
                    label="Cari Nama / Email / NIP"
                    maxlength="100"
                    :value="$filters['q']"
                />
            </div>

            <div class="min-w-48">
                <x-ui.select-field
                    name="role"
                    id="filter-role"
                    label="Filter Peran"
                    :options="$peranOptions"
                    :selected="$filters['role']"
                    placeholder="Semua Peran"
                />
            </div>

            <div class="min-w-40">
                <x-ui.select-field
                    name="status"
                    id="filter-status"
                    label="Status Akun"
                    :options="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']"
                    :selected="$filters['status']"
                    placeholder="Semua Status"
                />
            </div>

            <div class="flex gap-2">
                <x-ui.action-button type="submit" variant="secondary">Terapkan Filter</x-ui.action-button>
                <x-ui.action-button :href="route('governance.pengguna')" variant="ghost">Atur Ulang</x-ui.action-button>
            </div>
        </form>

        <div class="overflow-x-auto border border-line bg-card">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Daftar akun pengguna beserta peran RBAC dan status aktif</caption>
                <thead>
                    <tr class="bg-subtle text-left">
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">NIP</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Nama &amp; Email</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Peran RBAC</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status Akun</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $account)
                        @php
                            $accountRole = $account->roleEnum();
                        @endphp
                        <tr>
                            <td class="border-b border-line px-3 py-2 font-mono font-tabular">
                                {{ $account->nip ?? '—' }}
                            </td>
                            <td class="border-b border-line px-3 py-2">
                                <p class="font-medium">{{ $account->name }}</p>
                                <p class="font-mono text-xs text-ink-secondary">{{ $account->email }}</p>
                            </td>
                            <td class="border-b border-line px-3 py-2">{{ $accountRole->label() }}</td>
                            <td class="border-b border-line px-3 py-2">
                                <x-ui.status-badge :status="$account->is_active ? 'Aktif' : 'Nonaktif'" />
                            </td>
                            <td class="border-b border-line px-3 py-2">
                                <div class="flex flex-wrap gap-2">
                                    @if ($account->id !== $currentUserId)
                                        <x-ui.sensitive-dialog
                                            :id="'dlg-toggle-'.$account->id"
                                            :title="$account->is_active ? 'Nonaktifkan Akun Pengguna?' : 'Aktifkan Kembali Akun?'"
                                            :description="$account->is_active
                                                ? 'Akun '.$account->name.' tidak akan dapat masuk sampai diaktifkan kembali.'
                                                : 'Akun '.$account->name.' akan kembali diizinkan masuk ke sistem.'"
                                            :confirm-label="$account->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun'"
                                            :trigger-label="$account->is_active ? 'Nonaktifkan' : 'Aktifkan'"
                                            :trigger-variant="$account->is_active ? 'danger' : 'secondary'"
                                            :variant="$account->is_active ? 'destructive-confirm' : 'approval-confirm'"
                                            :action="route('governance.pengguna.toggle-active', $account)"
                                            method="PATCH"
                                        />
                                    @else
                                        <span class="text-xs text-ink-secondary">Akun aktif Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                                Tidak ada akun pengguna yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div>
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
