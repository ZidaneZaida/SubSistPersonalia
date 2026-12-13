{{--
    SCR-CORE-01 — Beranda Operasional adaptif peran.
    Berisi antrean kerja nyata per peran, tanpa grafik hiasan (DESIGN.md Bagian 3.1).
    Seluruh angka bertanda [CONTOH FIKTIF] sampai modul domain terhubung (M3–M9).
--}}
@php
    $headings = [
        'hr_staff' => 'Antrean Kerja Operasional — Bagian Personalia (HRD)',
        'executive' => 'Antrean Persetujuan Resmi (ACC) — Pimpinan / Atasan',
        'payroll_staff' => 'Rekap Siap Diarsipkan — Bagian Penggajian',
        'sys_admin' => 'Pemantauan Keamanan — Admin Sistem',
        'employee' => 'Penugasan & Sertifikasi Saya — Pegawai',
        'applicant' => 'Status Lamaran & Berkas Saya — Calon Pegawai',
    ];
@endphp

<x-layouts.app
    title="Beranda Operasional"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda Operasional']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="beranda" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">{{ $headings[$role] ?? $headings['hr_staff'] }}</h2>

        @switch($role)
            @case('executive')
                @include('dashboard.partials.executive')
                @break

            @case('payroll_staff')
                @include('dashboard.partials.payroll')
                @break

            @case('sys_admin')
                @include('dashboard.partials.admin')
                @break

            @case('employee')
                @include('dashboard.partials.employee')
                @break

            @case('applicant')
                @include('dashboard.partials.applicant')
                @break

            @default
                @include('dashboard.partials.hr')
        @endswitch
    </div>
</x-layouts.app>
