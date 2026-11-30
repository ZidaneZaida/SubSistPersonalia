{{--
    SCR-AUTH-01 — Masuk (Login).
    Pesan error selalu generik-aman (OWASP ASVS 5.0 L2, prinsip P-06):
    tidak membocorkan keberadaan akun.
--}}
<x-layouts.guest title="Masuk ke Sistem">
    <div class="flex flex-col gap-6">
        <p class="text-xs font-semibold tracking-wide text-brand uppercase">
            PT ABC — Subsistem Informasi Personalia
        </p>

        <h1 class="text-xl font-semibold">Masuk ke Sistem</h1>

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" novalidate>
            @csrf

            <x-ui.text-input
                name="identity"
                label="Email Perusahaan atau NIP"
                type="text"
                :value="old('identity')"
                :error="$errors->first('identity')"
                hint="Gunakan email internal PT ABC atau NIP."
                tooltip="NIP terdiri dari 7 digit angka. Hubungi Bagian Personalia bila belum menerima akses."
                autocomplete="username"
                required
            />

            <x-ui.text-input
                name="password"
                label="Kata Sandi"
                type="password"
                :error="$errors->first('password')"
                hint="Minimal 12 karakter (OWASP ASVS L2)."
                autocomplete="current-password"
                required
            />

            <x-ui.action-button type="submit" class="w-full">
                Masuk ke Sistem
            </x-ui.action-button>
        </form>

        <a href="{{ url('/lowongan') }}" class="text-sm text-brand underline underline-offset-2">
            Lihat Portal Lowongan Kerja (Oprec) Publik
        </a>

        <p class="border-t border-line pt-4 text-xs text-ink-secondary">
            Dilindungi autentikasi sesi &amp; MFA wajib untuk peran HRD, Pimpinan, Penggajian,
            dan Admin Sistem (OWASP ASVS L2).
        </p>
    </div>
</x-layouts.guest>
