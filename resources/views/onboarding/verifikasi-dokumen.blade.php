{{--
    Verifikasi Publik Keaslian Dokumen Digital melalui QR Code (SK Penerimaan & Surat Tugas).
    Tidak menampilkan nilai PII sensitif (nomor ijazah, nama pribadi peserta, atau berkas).
--}}
<x-layouts.public title="Verifikasi Keaslian Dokumen">
    <div class="mx-auto max-w-xl border border-line bg-card p-6">
        <p class="font-mono text-xs text-ink-secondary">PT ABC • VERIFIKASI DOKUMEN DIGITAL</p>
        <h1 class="mt-2 text-xl font-semibold">Hasil Pemeriksaan Keaslian Dokumen</h1>

        @if ($valid)
            <div class="mt-4">
                <x-ui.document-lock-banner
                    variant="approved-locked"
                    title="Dokumen Terdaftar dan Sah"
                    description="Dokumen digital ini terdaftar secara resmi pada Subsistem Informasi Personalia PT ABC."
                />
            </div>

            <dl class="mt-6 grid gap-3 border border-line bg-subtle p-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-ink-secondary">Jenis Dokumen</dt>
                    <dd class="font-medium">{{ $documentType }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Nomor Dokumen</dt>
                    <dd class="font-mono font-semibold">{{ $documentNumber }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">{{ $detailLabel }}</dt>
                    <dd>{{ $detailValue }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">{{ $unitLabel }}</dt>
                    <dd>{{ $unitValue }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Tanggal Terbit</dt>
                    <dd class="font-mono">{{ $issuedAt }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Status Pengesahan</dt>
                    <dd><x-ui.status-badge status="Di-ACC" /></dd>
                </div>
            </dl>
        @else
            <div class="mt-4">
                <x-ui.document-lock-banner
                    variant="guard-blocked"
                    title="Dokumen Tidak Dikenali"
                    description="Hash verifikasi QR tidak cocok dengan dokumen resmi mana pun di sistem."
                />
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('landing') }}" class="text-sm text-brand underline underline-offset-2">
                ← Kembali ke Halaman Utama
            </a>
        </div>
    </div>
</x-layouts.public>
