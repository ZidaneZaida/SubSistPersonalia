{{--
    SCR-AUTH-01 — Masuk (Login).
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
                label="Email Perusahaan"
                type="email"
                :value="old('identity')"
                :error="$errors->first('identity')"
                hint="Gunakan email internal yang terdaftar pada Admin Sistem."
                tooltip="Akun dibuat oleh Admin Sistem. Hubungi Bagian Personalia bila belum menerima akses."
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

        @if (app()->environment(['local', 'testing']))
            <div class="border border-line bg-subtle p-3 text-xs text-ink-secondary">
                <p class="font-semibold text-ink-primary">Akun demo (lingkungan lokal)</p>
                <p class="mt-1 font-mono">hrd@pt-abc.test · pimpinan@pt-abc.test · penggajian@pt-abc.test</p>
                <p class="font-mono">admin@pt-abc.test · pegawai@pt-abc.test · pelamar@pt-abc.test</p>
                <p class="mt-1">Sandi: <span class="font-mono">Personalia#2026</span> · kode MFA tampil di layar berikutnya.</p>
            </div>
        @endif

        <p class="border-t border-line pt-4 text-xs text-ink-secondary">
            Dilindungi autentikasi sesi &amp; MFA wajib untuk peran HRD, Pimpinan, Penggajian,
            dan Admin Sistem (OWASP ASVS L2).
        </p>
    </div>
</x-layouts.guest>

