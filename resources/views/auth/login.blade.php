{{--
    SCR-AUTH-01 — Masuk (Login) melalui Email atau NIP.
    Pesan error selalu generik-aman (OWASP ASVS 5.0 L2, prinsip P-06):
    tidak membocorkan keberadaan akun.
--}}
<x-layouts.guest title="Masuk ke Sistem">
    <div class="flex flex-col gap-6">
        <a href="{{ route('landing') }}" class="text-xs text-ink-secondary underline underline-offset-2 hover:text-brand">
            ← Kembali ke halaman utama
        </a>

        <p class="text-xs font-semibold tracking-wide text-brand uppercase">
            PT ABC — Subsistem Informasi Personalia
        </p>

        <h1 class="text-xl font-semibold">Masuk ke Sistem</h1>

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" novalidate>
            @csrf

            <x-ui.text-input
                name="identity"
                label="Email atau NIP"
                type="text"
                maxlength="100"
                :value="old('identity')"
                :error="$errors->first('identity')"
                hint="Gunakan email perusahaan atau NIP pegawai yang terdaftar."
                tooltip="Pegawai dapat masuk memakai email atau NIP (X(20)). Akun internal dikelola oleh Admin Sistem."
                autocomplete="username"
                required
            />

            <x-ui.text-input
                name="password"
                label="Kata Sandi"
                type="password"
                maxlength="255"
                :error="$errors->first('password')"
                hint="Minimal 12 karakter (OWASP ASVS L2)."
                tooltip="Minimal 12 karakter untuk keamanan akun internal dan data pribadi pegawai."
                autocomplete="current-password"
                required
            />

            <label class="flex items-center gap-2 text-sm text-ink-secondary">
                <input type="checkbox" name="remember" value="1" class="size-4 border-line-strong">
                Ingat perangkat ini
            </label>

            <x-ui.action-button type="submit" class="w-full">
                Masuk ke Sistem
            </x-ui.action-button>
        </form>

        <a href="{{ route('oprec.index') }}" class="text-sm text-brand underline underline-offset-2">
            Lihat Portal Lowongan Kerja (Oprec) Publik
        </a>

        <p class="border-t border-line pt-4 text-xs text-ink-secondary">
            Dilindungi autentikasi sesi, pembatasan percobaan masuk, dan kontrol akses berbasis peran (RBAC).
        </p>
    </div>
</x-layouts.guest>
