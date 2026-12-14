{{--
    Beranda Admin Sistem: pemantauan keamanan nyata (akun aktif, login gagal, peristiwa audit).
    Tidak menampilkan isi dokumen PII; hanya metadata agregat.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card
        label="Akun Pengguna Aktif"
        :value="$metrics['akun_aktif'].' Akun'"
        meta="Seluruh peran RBAC terdaftar"
    />
    <x-ui.summary-card
        label="Percobaan Masuk Gagal (24 Jam)"
        :value="$metrics['login_gagal_24j'].' Percobaan'"
        meta="Dibatasi rate limiter 6/menit"
    />
    <x-ui.summary-card
        label="Peristiwa Audit Hari Ini"
        :value="$metrics['audit_hari_ini'].' Entri'"
        meta="Log audit append-only"
    />
</div>

<div class="flex flex-wrap gap-3">
    <x-ui.action-button :href="route('governance.pengguna')">
        Kelola Akun &amp; Peran
    </x-ui.action-button>

    <x-ui.action-button :href="route('governance.audit-log')" variant="secondary">
        Buka Log Audit
    </x-ui.action-button>
</div>
