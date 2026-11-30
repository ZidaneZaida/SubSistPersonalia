{{--
    SCR-AUTH-03 — Keamanan Akun & Pengaturan MFA.
    Hanya menampilkan data milik akun sendiri (UserPolicy@manageSecurity).
--}}
<x-layouts.app
    title="Keamanan Akun & Pengaturan MFA"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Keamanan Akun & Pengaturan MFA']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="akun.keamanan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">Keamanan Akun &amp; Pengaturan MFA</h2>

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="flex flex-col gap-4 border border-line bg-card p-4">
                <h3 class="text-base font-semibold">Status Autentikasi Dua Faktor (TOTP)</h3>

                <div>
                    <x-ui.status-badge status="Aktif" />
                </div>

                <p class="text-sm text-ink-secondary">
                    MFA aktif dan diwajibkan untuk peran {{ $roleLabel }}. Kode pemulihan
                    hanya ditampilkan satu kali saat rotasi.
                </p>

                <div>
                    <x-ui.action-button variant="secondary">
                        Rotasi Kode Pemulihan
                    </x-ui.action-button>
                </div>
            </section>

            <section class="flex flex-col gap-4 border border-line bg-card p-4">
                <h3 class="text-base font-semibold">Daftar Sesi Login Aktif</h3>

                <ul class="flex flex-col gap-2 text-sm text-ink-secondary">
                    <li>Linux Desktop (Sesi Saat Ini) — Login: 30/11/2026 11:35 WIB</li>
                    <li>Kantor Workstation #2 — Login: 29/11/2026 08:15 WIB</li>
                </ul>

                <div>
                    <x-ui.action-button variant="danger">
                        Keluar Sesi Lain
                    </x-ui.action-button>
                </div>
            </section>
        </div>

        <p class="text-xs text-ink-secondary">
            Setiap aktivasi, rotasi, dan reset MFA tercatat pada log audit (UU PDP No. 27 Tahun 2022).
        </p>
    </div>
</x-layouts.app>
