{{--
    SCR-AUTH-03 — Keamanan Akun & Ubah Kata Sandi Mandiri.
    Seluruh aksi hanya beroperasi pada akun pengguna yang sedang masuk.
--}}
<x-layouts.app
    title="Keamanan Akun"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Keamanan Akun']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="akun.keamanan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">Keamanan Akun</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @if (session('error'))
            <x-ui.toast variant="danger" :message="session('error')" />
        @endif

        <section class="border border-line bg-card p-4">
            <h3 class="text-base font-semibold">Ringkasan Identitas Akun</h3>

            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-4">
                <div>
                    <dt class="text-xs text-ink-secondary">Nama Lengkap</dt>
                    <dd class="font-medium">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Email</dt>
                    <dd class="font-mono">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">NIP</dt>
                    <dd class="font-mono">{{ $user->nip ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Login Terakhir</dt>
                    <dd class="font-mono">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Belum tercatat' }}</dd>
                </div>
            </dl>
        </section>

        <section class="border border-line bg-card p-4">
            <h3 class="text-base font-semibold">Ubah Kata Sandi Akun</h3>

            <form method="POST" action="{{ route('akun.keamanan.password') }}" class="mt-4 flex max-w-xl flex-col gap-4" novalidate>
                @csrf

                <x-ui.text-input
                    name="current_password"
                    label="Kata Sandi Saat Ini"
                    type="password"
                    :error="$errors->first('current_password')"
                    autocomplete="current-password"
                    required
                />

                <x-ui.text-input
                    name="password"
                    label="Kata Sandi Baru"
                    type="password"
                    maxlength="255"
                    :error="$errors->first('password')"
                    hint="Minimal 12 karakter, berbeda dari kata sandi saat ini."
                    tooltip="Gunakan kombinasi huruf besar, kecil, angka, dan simbol minimal 12 karakter."
                    autocomplete="new-password"
                    required
                />

                <x-ui.text-input
                    name="password_confirmation"
                    label="Ulangi Kata Sandi Baru"
                    type="password"
                    maxlength="255"
                    autocomplete="new-password"
                    required
                />

                <div>
                    <x-ui.action-button type="submit">Simpan Kata Sandi Baru</x-ui.action-button>
                </div>
            </form>
        </section>

        <p class="text-xs text-ink-secondary">
            Setiap perubahan kata sandi dicatat pada log audit (UU PDP No. 27 Tahun 2022).
        </p>
    </div>
</x-layouts.app>
