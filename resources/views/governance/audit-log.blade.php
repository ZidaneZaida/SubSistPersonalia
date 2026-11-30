{{--
    SCR-GOV-01 — Log Audit & Jejak Akses Sensitif (append-only / immutable).
    Log tidak menampilkan nilai PII, hanya jenis peristiwa dan ID sasaran.
--}}
<x-layouts.app
    title="Log Audit & Akses Sensitif"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Governance', 'Log Audit & Jejak Akses Sensitif']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="governance.audit-log" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.document-lock-banner
            variant="approved-locked"
            title="Log Audit Baca-Saja (Immutable)"
            description="Mencatat login/MFA, klik Tampilkan PII, perubahan master, dan ACC Pimpinan — tanpa menyimpan PII mentah."
        />

        <h2 class="text-xl font-semibold">Log Audit &amp; Jejak Akses PII (Append-Only / Immutable)</h2>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <x-ui.ledger-table
                caption="Peristiwa audit terbaru"
                :summary="'Menampilkan '.count($events).' peristiwa • Data [CONTOH FIKTIF]; sumber nyata adalah tabel audit append-only pada Milestone M10.'"
                :columns="$columns"
                :rows="$events"
            />

            <div class="flex flex-col gap-4">
                <x-ui.audit-timeline
                    :events="collect($events)->take(3)->map(fn ($event) => [
                        'at' => $event['at'],
                        'actor' => $event['actor'],
                        'description' => $event['event'].' — '.$event['target'],
                        'locked' => str_contains($event['event'], 'ACC'),
                    ])->all()"
                />

                <div>
                    <x-ui.sensitive-dialog
                        id="dlg-ekspor-audit"
                        title="Ekspor Log Audit?"
                        description="Ekspor peristiwa audit akan dicatat sebagai peristiwa baru di dalam log itu sendiri. Berkas hasil ekspor tidak menyertakan nilai PII."
                        confirm-label="Ekspor Log Audit"
                        trigger-label="Ekspor Log Audit (Tercatat)"
                        trigger-variant="secondary"
                    />
                </div>
            </div>
        </div>

        <p class="text-xs text-ink-secondary">
            Log audit tidak menyediakan operasi ubah atau hapus (UU PDP No. 27 Tahun 2022 &amp; OWASP ASVS 5.0 L2).
        </p>
    </div>
</x-layouts.app>
