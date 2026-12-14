@php
    $companyName = config('company.name', 'PT ABC');
    $companyUnit = config('company.unit', 'Bagian Personalia / HRD - Sistem Informasi Penggajian');
    $companyAddress = config('company.address', 'Jl. Khatib Sulaiman No. 48, Padang, Sumatera Barat');
    $companyPhone = config('company.phone', '(0751) 7054321');
@endphp
<header class="kop-header">
    <div class="kop-top">
        <div class="kop-company">{{ $companyName }}</div>
        <div class="kop-unit">{{ $companyUnit }}</div>
    </div>
    <table class="kop-contact">
        <tr>
            <td>Alamat: {{ $companyAddress }}</td>
            <td class="kop-phone">Telp: <span class="mono">{{ $companyPhone }}</span></td>
        </tr>
    </table>
</header>
