# Subsistem Informasi Personalia PT ABC

Bagian dari Sistem Informasi Penggajian PT ABC yang memindahkan administrasi kepegawaian dari map kertas dan Buku Induk fisik ke aplikasi web terpusat. Staf HRD di PT ABC jumlahnya terbatas, padahal mereka harus mengurus hingga 200 pegawai aktif per periode rekapitulasi; kesalahan hitung tunjangan, arsip SK yang tercecer, dan serah terima rekap ke Bagian Penggajian yang molor berhari-hari menjadi alasan utama sistem ini dibangun secara *in-house*.

Aplikasi ini memakai arsitektur **Modular Monolith** di atas **PHP 8.6**, **Laravel 13.44+**, **Livewire v4**, **Tailwind CSS v4**, dan **PostgreSQL 17**.

## Cara Kerja & Modul (`app/Modules/`)

Seluruh proses bisnis dibagi ke empat modul dengan batas tanggung jawab yang tegas; tidak ada fitur di luar tiga event inti dan tata kelola keamanan pada versi pertama.

1. **`Onboarding` (Event 1)**
   HRD menerbitkan lowongan kerja (`LOWONGAN`), lalu pelamar mengunggah lamaran PDF ke penyimpanan privat. Setelah HRD mengisi nilai tes dan Pimpinan mengesahkan laporan seleksi (`Di-ACC`), sistem mengizinkan penerbitan SK Penerimaan dalam format 1/2 rangkap: Rangkap 1 untuk calon pegawai dan Rangkap 2 masuk Arsip SK. Calon pegawai melengkapi data keluarga, nomor ijazah, serta riwayat kerja memakai nomor SK tersebut sebelum HRD memverifikasi silang terhadap Arsip SK dan mencatatnya ke Buku Induk.

2. **`PegawaiPsdm` (Buku Induk & Event 2)**
   Menampung hingga 200 pegawai aktif di Buku Induk tanpa menyimpan kolom turunan seperti masa kerja, karena nilai itu dihitung saat *runtime* dari tanggal masuk kerja. Dari Buku Induk, HRD menyusun usulan pelatihan (PSDM); setelah Pimpinan meng-ACC usulan, HRD menerbitkan Surat Tugas agar pegawai terkait bisa mengunggah bukti dan sertifikat pelatihan kembali ke profilnya. Kolom gaji sengaja tidak muncul di modul ini agar data kompensasi tetap terisolasi.

3. **`Kompensasi` (Event 3)**
   HRD mengelola tabel referensi `JABATAN` (SK Jabatan) dan `GOLONGAN` langsung dari antarmuka tanpa perlu mengubah kode saat tarif berubah. Proses hitung berjalan dua tahap: sistem lebih dulu membentuk output antara **Data Golongan & Gaji Pokok** (akumulasi 3 bulan), baru kemudian mencocokkan tunjangan jabatan untuk menyusun Draf Rekap 3 bulan. Begitu Pimpinan menekan ACC, seluruh baris rekap terkunci permanen dan siap didistribusikan: Rangkap 1 ke Bagian Penggajian, Rangkap 2 ke Arsip HRD.

4. **`Governance` (Keamanan & Audit)**
   Mengatur autentikasi sesi, wajib MFA TOTP untuk peran berisiko tinggi, otorisasi RBAC + Policy per sumber daya, penyamaran PII (seperti nomor ijazah dan data keluarga dengan tombol buka 30 detik yang tercatat), serta `audit_logs` bersifat *append-only*.

## Peran Pengguna & Batas Kewenangan

Pembagian akses mengikuti prinsip hak minimal agar data pribadi dan nominal gaji tidak bocor lintas peran:

| Peran (`Role Code`) | Tanggung Jawab Utama | Kebijakan MFA & Batasan |
|---|---|---|
| `applicant` | Melihat lowongan, kirim lamaran PDF, unduh SK Rangkap 1, isi berkas lengkap | Opsional; hanya akses data miliknya sendiri |
| `employee` | Unduh Surat Tugas pelatihan, unggah sertifikat, lihat profil dasar | Opsional; dilarang melihat data pegawai lain |
| `hr_staff` | Operator Event 1, 2, 3 serta pengelola master `JABATAN` & `GOLONGAN` | **Wajib MFA**; tidak bisa melakukan ACC Pimpinan |
| `executive` | Evaluasi dan ACC Seleksi, Rencana Pelatihan, dan Draf Rekap Gaji | **Wajib MFA**; akses baca pada Buku Induk & log audit |
| `payroll_staff` | Menerima, memeriksa, dan mencetak Rekap Gaji berstatus `Di-ACC` | **Wajib MFA**; hanya boleh buka Rangkap 1, dilarang lihat Draf |
| `sys_admin` | Kelola akun, penetapan peran, reset MFA, pantau `audit_logs` | **Wajib MFA**; dilarang mengakses nominal gaji, PII rinci, atau ACC |

## Pilihan Teknis & Arah Desain

Tim pengembang mengunci beberapa keputusan sejak awal supaya aplikasi tetap ringan dirawat tim IT internal yang kecil.

Pada sisi backend, aplikasi berjalan di PHP `8.6.0` dengan Laravel `13.44.1` dan PostgreSQL `17.12` (`personalia_dev` serta `personalia_test`). Paket yang dipakai meliputi `livewire/livewire` `v4.4.10`, `barryvdh/laravel-dompdf` `v3.1.2` untuk cetak dokumen A4 6-bagian, `pragmarx/google2fa` `v9.1.0`, dan `bacon/bacon-qr-code` `v3.1.1` untuk TOTP MFA; seluruhnya sudah lolos verifikasi Composer Gate pada `error_reporting = E_ALL`.

Untuk antarmuka dan keamanan, proyek mengambil arah visual *Swiss / Documentary Functional*: latar kertas `#F7F6F2`, permukaan `#FFFFFF`, teks `#161615`, garis batas `1px`, sudut `0px–4px`, dan satu aksen merah *oxblood* `#8C1D24`. Tipografi memakai `IBM Plex Sans` dan `IBM Plex Mono` (rata kanan tabular untuk angka uang) yang di-self-host di `public/fonts/` tanpa CDN. Validasi unggahan PDF memeriksa tipe MIME serta batas ukuran di server, template Blade melarang rendering mentah `{!! !!}`, dan skema target menargetkan OWASP ASVS 5.0 Level 2 serta UU PDP No. 27 Tahun 2022.

## Status Implementasi Saat Ini

Proyek ini sedang berada di fase transisi dari sprint antarmuka menuju implementasi basis data dan logika transaksi penuh:

- **Sudah selesai:** Fondasi design tokens (`resources/design/tokens.json` dan `resources/css/tokens.css`), komponen UI Blade, navigasi sidebar yang difilter per peran di server, serta layar frontend untuk modul `Governance` (auth & beranda), `Onboarding`, `PegawaiPsdm`, dan `Kompensasi` menggunakan data contoh (`DemoData`).
- **Sedang berjalan & berikutnya:** Penyelesaian layar audit/manajemen akun (`FE-5`), pembersihan test lintas layar (`tests/Feature/Frontend/CrossScreenAuditTest.php`), migrasi skema 17 tabel 3NF PostgreSQL, serta pengikatan logika bisnis nyata termasuk target hitung kompensasi 200 pegawai di bawah 5 detik dan cetak PDF A4.

## Batasan Rilis v1 (*Out of Scope*)

Untuk mencegah *scope creep*, fitur berikut sengaja tidak ada di versi pertama:
- Potongan absensi harian dan upah lembur variabel
- Perhitungan pajak PPh 21 dan potongan BPJS
- Proses transfer bank ke rekening pegawai
- Pengingat otomatis masa berlaku sertifikasi (dijadwalkan ke iterasi berikutnya)

## Menjalankan Secara Lokal

Pastikan lingkungan lokal memiliki PHP `>= 8.6.0` (dengan ekstensi `pgsql`, `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `intl`, `bcmath`, `gd`, `fileinfo`), Composer `>= 2.x`, PostgreSQL `>= 17`, serta Node.js `>= 20` dengan `pnpm`.

```bash
# 1. Pasang dependensi PHP dan JavaScript
composer install
pnpm install

# 2. Siapkan environment & build aset
cp .env.example .env
php artisan key:generate
pnpm build

# 3. Siapkan database + akun demo (khusus local/testing)
php artisan migrate
php artisan db:seed

# 4. Jalankan server pengembangan lokal
php artisan serve
```

### Akun Demo (lingkungan `local` / `testing`)

Seeder `DemoUserSeeder` membuat satu akun untuk setiap peran RBAC. Seluruh akun memakai sandi
`Personalia#2026`. Peran berisiko tinggi wajib MFA, dan **kode TOTP saat ini ditampilkan langsung
pada layar MFA** selama `APP_ENV` bukan `production`, sehingga pengujian tidak memerlukan perangkat
autentikator.

| Peran | Email | MFA |
|---|---|---|
| Bagian Personalia (HRD) | `hrd@pt-abc.test` | Wajib (kode tampil di layar) |
| Pimpinan / Atasan | `pimpinan@pt-abc.test` | Wajib (kode tampil di layar) |
| Bagian Penggajian | `penggajian@pt-abc.test` | Wajib (kode tampil di layar) |
| Admin Sistem | `admin@pt-abc.test` | Wajib (kode tampil di layar) |
| Pegawai | `pegawai@pt-abc.test` | Tidak wajib |
| Calon Pegawai | `pelamar@pt-abc.test` | Tidak wajib |

### Alur Masuk

1. Buka `/` — landing page publik (tanpa harus login).
2. Pilih **Masuk ke Sistem** → `/login`, isi email + sandi di atas.
3. Peran wajib MFA diarahkan ke `/mfa/challenge`; salin kode 6 digit dari panel bantu lalu verifikasi.
4. Peran tanpa MFA (Pegawai, Calon Pegawai) langsung masuk `/beranda`.

### Alat Pengembangan

| URL | Fungsi |
|---|---|
| `/_styleguide` | Galeri 24 komponen UI |
| `/_dev/screens` | Indeks seluruh layar + tombol **Masuk sebagai** per peran |

Keduanya hanya terdaftar saat `APP_ENV` bernilai `local` atau `testing`; pada `production`
rute tersebut tidak pernah dibuat sehingga tidak dapat diakses sama sekali.

### Perilaku Otorisasi

Peran **tidak dibaca dari URL**. Setiap layar internal dilindungi middleware
`auth`, `mfa.verified`, dan `role:<peran>` di server. Contoh: Bagian Penggajian yang mengetik
`/kompensasi/draf-rekap` secara manual tetap menerima **403**, bukan halaman draf (guard `U-25`).

Untuk pemeriksaan kualitas kode dan pengujian:

```bash
./vendor/bin/pint --test
./vendor/bin/phpstan analyse
php artisan test
```


