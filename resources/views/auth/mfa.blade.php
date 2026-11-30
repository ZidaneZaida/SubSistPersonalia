{{--
    SCR-AUTH-02 — Verifikasi Autentikasi Dua Faktor (MFA).
    Wajib bagi peran berisiko tinggi (HRD, Pimpinan, Penggajian, Admin).
    Kode tidak pernah dicatat pada log aplikasi maupun audit (DESIGN.md 12.4).
--}}
<x-layouts.guest title="Verifikasi MFA">
    <div class="flex flex-col gap-5">
        <h1 class="text-xl font-semibold">Verifikasi Autentikasi Dua Faktor (MFA)</h1>

        <p class="text-sm text-ink-secondary">
            Masukkan kode TOTP 6 digit dari aplikasi autentikator Anda. Wajib untuk peran
            berisiko tinggi (HRD, Pimpinan, Penggajian, Admin).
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

        <a href="{{ route('login') }}" class="text-sm text-brand underline underline-offset-2">
            Gunakan Kode Pemulihan (Recovery Code)
        </a>

        <p class="border-t border-line pt-4 text-xs text-ink-secondary">
            Percobaan gagal dibatasi (rate limiting). Jika kode terus ditolak, hubungi
            Admin Sistem untuk reset MFA.
        </p>
    </div>
</x-layouts.guest>
