{{--
    Beranda Admin Sistem: pemantauan keamanan (MFA, sesi, audit).
    Tidak menampilkan isi dokumen PII; hanya metadata peristiwa.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card label="Akun Tanpa MFA" value="2 Akun" meta="Wajib diselesaikan 7 hari" />
    <x-ui.summary-card label="Percobaan Masuk Gagal (24 Jam)" value="11 Percobaan" meta="Dibatasi rate limiter" />
    <x-ui.summary-card label="Peristiwa Audit Hari Ini" value="37 Entri" meta="Log auditori bersifat immutable" />
</div>

<x-ui.document-lock-banner
    variant="guard-blocked"
    title="2 akun belum mengaktifkan MFA"
    description="Akun berperan HRD, Pimpinan, Penggajian, dan Admin wajib MFA sebelum dapat mengakses layar domain."
/>

<x-ui.action-button href="{{ Route::has('governance.audit-log') ? route('governance.audit-log') : '#' }}" variant="secondary">
    Buka Log Audit
</x-ui.action-button>
