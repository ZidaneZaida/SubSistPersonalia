{{--
    SCR-AUTH-02 — Verifikasi Autentikasi Dua Faktor (MFA).
    Wajib bagi peran berisiko tinggi (HRD, Pimpinan, Penggajian, Admin).
    Kode tidak pernah dicatat pada log aplikasi maupun audit (DESIGN.md 12.4).
--}}
<x-layouts.guest title="Verifikasi MFA">
    <div class="flex flex-col gap-5">
        <h1 class="text-xl font-semibold">Verifikasi Autentikasi Dua Faktor (MFA)</h1>

        <p class="text-sm text-ink-secondary">
            Masuk sebagai <span class="font-medium text-ink-primary">{{ $roleLabel }}</span>.
            Masukkan kode TOTP 6 digit dari aplikasi autentikator Anda.
        </p>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <form method="POST" action="{{ route('mfa.verify') }}" class="flex flex-col gap-4" novalidate>
            @csrf

            <x-ui.otp-input name="code" :error="$errors->first('code')" />

            <x-ui.action-button type="submit" class="w-full">
                Verifikasi Kode MFA
            </x-ui.action-button>
        </form>

        @if ($devOtp)
            <div class="border border-line bg-subtle p-3 text-xs text-ink-secondary">
                <p class="font-semibold text-ink-primary">Panel bantu pengujian (lingkungan lokal)</p>
                <p class="mt-1">Kode TOTP saat ini:</p>
                <p class="font-mono font-tabular text-lg font-semibold tracking-[0.3em] text-ink-primary">{{ $devOtp }}</p>
                <p class="mt-1">Rahasia TOTP: <span class="font-mono">{{ $devSecret }}</span></p>
                <p class="mt-1">Kode berganti tiap 30 detik. Panel ini tidak pernah tampil di produksi.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-brand underline underline-offset-2">
                Batalkan &amp; Keluar Sesi
            </button>
        </form>

        <p class="border-t border-line pt-4 text-xs text-ink-secondary">
            Percobaan gagal dibatasi (rate limiting). Jika kode terus ditolak, hubungi
            Admin Sistem untuk reset MFA.
        </p>
    </div>
</x-layouts.guest>

