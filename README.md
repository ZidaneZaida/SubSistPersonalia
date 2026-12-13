# Subsistem Informasi Personalia PT ABC

Bagian dari Sistem Informasi Penggajian PT ABC yang memindahkan administrasi kepegawaian dari map kertas dan Buku Induk fisik ke aplikasi web terpusat. PT ABC mengoperasikan pabrik karet dengan sekitar **2.000 karyawan** di enam divisi (**SDA, Keuangan, Produksi, Logistik, Pemasaran, dan Transportasi**); keterlambatan penyusunan rekap gaji melewati tenggat **H-5**, salah baca golongan manual, serta ketiadaan jejak persetujuan menjadi alasan utama sistem ini dibangun secara *in-house*.

Aplikasi ini memakai arsitektur **Modular Monolith** di atas **PHP 8.6**, **Laravel 13.44+**, **Livewire v4**, **Tailwind CSS v4**, dan **PostgreSQL 17**.

---

## Dokumen Acuan Wajib (Sumber Kebenaran v2)

Sebelum mengerjakan kode atau sprint apa pun, wajib merujuk ke dokumen terbaru di `docs/`:

- **Kebutuhan Bisnis (`BRD v2`):** [`docs/BRD-v2.md`](docs/BRD-v2.md)
- **Spesifikasi Produk & Skema 12 Tabel (`PRD v2`):** [`docs/PRD-v2.md`](docs/PRD-v2.md)
- **Rencana Eksekusi Lintas-Agent:** [`docs/SPRINT-PLAN.md`](docs/SPRINT-PLAN.md)
- **Keputusan Setup Lingkungan:** [`docs/setup-decisions.md`](docs/setup-decisions.md)
- **Pedoman Kerja:** `/home/yotsubyte/rules/rules_personalia.md` dan `/home/yotsubyte/rules/ponytail_mode.md`

---

## Cara Kerja & Modul (`app/Modules/`)

Seluruh proses bisnis dibagi ke empat modul dengan batas tanggung jawab tegas pada rilis tahap pertama:

1. **`Onboarding` (Event 1)**
   HRD mempublikasikan lowongan kerja per divisi, lalu calon pegawai mengunggah lamaran PDF ke penyimpanan privat. Aplikasi menyaring kualifikasi pendidikan secara otomatis dan mengirim notifikasi bagi pelamar yang gagal (dengan retensi penghapusan berkas sesuai UU PDP). Setelah HRD menginput nilai seleksi dan **Pimpinan** memberi `ACC` (atau `Tolak` disertai catatan revisi), sistem menerbitkan **SK Penerimaan digital dalam format PDF bernomor dan ber-QR** tanpa cetak rangkap fisik. Pelamar yang diterima melengkapi ijazah serta riwayat kerja melalui tautan bertanda tangan (*tanpa* data keluarga/KK karena dikelola Subsistem Keluarga) sebelum HRD memverifikasi, menerbitkan `NIP` tunggal, dan mengalihkan peran akun menjadi pegawai.

2. **`PegawaiPsdm` (Buku Induk & Event 2)**
   Mengelola Buku Induk ~2.000 pegawai lintas enam divisi tanpa menyimpan kolom turunan `masa_kerja` (dihitung saat *runtime* dari tanggal masuk kerja) dan tanpa menampilkan kolom gaji (`Guard U-25`). Dari daftar pegawai aktif, HRD menyusun usulan pelatihan (PSDM); setelah Pimpinan memberi `ACC`, sistem menerbitkan **Surat Tugas PDF digital bernomor dan ber-QR** ke akun pegawai. Pegawai mengunggah bukti/sertifikat ke penyimpanan privat, lalu HRD memverifikasi (`Lulus`, `Tidak Lulus`, atau `Unggah Ulang` dengan catatan alasan).

3. **`Kompensasi` (Event 3)**
   HRD mengelola tabel referensi `divisi`, `skala_golongan`, `umk` (Kota Padang), dan `sk_jabatan` langsung dari antarmuka tanpa mengubah kode. Penghitungan berjalan untuk **periode 1 bulan kalender (`YYYY-MM`)**: menghitung masa kerja dinamis dan golongan, gaji pokok (termasuk aturan prorata), validasi batas bawah **UMK**, tunjangan jabatan (`0` bila non-struktural), dan validasi **komposisi gaji pokok >= 75% total upah tetap** setelah tunjangan dihitung (`UU 13/2003 Pasal 94`). Generasi draf rekap berjalan atomik & idempoten pada kunci `(periode, versi)` dengan salinan nominal (*snapshot*). Setelah Pimpinan menekan `ACC`, rekap terkunci untuk diunduh **Bagian Penggajian** (`.xlsx`/CSV dan PDF digital) sebelum batas **H-5** (pengingat sistem **H-7**). Koreksi pasca-ACC hanya boleh lewat **unlock berversi (`v1 -> v2`) oleh Pimpinan** dengan alasan tertulis yang tercatat ke audit dan memicu notifikasi penarikan versi lama.

4. **`Governance` (Keamanan & Audit)**
   Mengatur autentikasi berbasis sesi (mendukung login `Email` atau `NIP`), wajib MFA TOTP untuk peran berisiko tinggi, otorisasi RBAC + Policy per sumber daya, penyamaran PII dengan kontrol akses ketat, dan pencatatan `audit_perubahan` bersifat *append-only*.

---

## Peran Pengguna & Batas Kewenangan

Pembagian akses mengikuti prinsip hak minimal (*least privilege*) dan *Separation of Duties*:

| Peran (`Role Code`) | Label Baku | Tanggung Jawab Utama | Kebijakan MFA & Batasan |
|---|---|---|---|
| `applicant` | `Calon Pegawai` | Melihat lowongan, kirim lamaran PDF, unduh SK PDF ber-QR, isi berkas lengkap via *signed URL* | Opsional; hanya akses data miliknya sendiri |
| `employee` | `Pegawai` | Unduh Surat Tugas PDF ber-QR, unggah sertifikat, lihat profil pribadi | Opsional; dilarang melihat data pegawai lain |
| `hr_staff` | `Bagian Personalia (HRD)` | Operator Event 1, 2, 3 serta pengelola referensi `divisi`, `sk_jabatan`, `skala_golongan`, `umk` | **Wajib MFA**; tidak bisa melakukan ACC Pimpinan maupun *unlock* rekap |
| `executive` | `Pimpinan` | Evaluasi dan ACC/Tolak Seleksi, Pelatihan, Draf Rekap Gaji, serta *unlock* rekap berversi | **Wajib MFA**; akses baca pada Buku Induk & `audit_perubahan` |
| `payroll_staff` | `Bagian Penggajian` | Menerima, memantau batas H-5, dan mengunduh Rekap Gaji final berstatus `ACC` versi mutakhir | **Wajib MFA**; dilarang lihat Draf atau proses hitung (`Guard U-25`) |
| `sys_admin` | `Admin Sistem` | Kelola akun (`users`), penetapan peran, reset MFA, pantau `audit_perubahan` | **Wajib MFA**; dilarang mengakses nominal gaji, PII rinci, atau ACC |

---

## Pilihan Teknis & Arah Desain

Pada sisi backend, aplikasi berjalan di PHP `8.6.0` dengan Laravel `13.44.1` dan PostgreSQL `17.12` (`personalia_dev` serta `personalia_test`). Paket yang dipakai meliputi `livewire/livewire` `v4.4.10`, `barryvdh/laravel-dompdf` `v3.1.2` untuk dokumen PDF A4, `pragmarx/google2fa` `v9.1.0` untuk TOTP MFA, serta `bacon/bacon-qr-code` `v3.1.1` untuk QR MFA dan QR verifikasi keaslian PDF; seluruhnya lolos verifikasi Composer Gate pada `error_reporting = E_ALL`.

Untuk antarmuka dan keamanan, proyek mengambil arah visual *Swiss / Documentary Functional*: latar kertas `#F7F6F2`, permukaan `#FFFFFF`, teks `#161615`, garis batas `1px`, sudut `0px–4px`, dan satu aksen merah *oxblood* `#8C1D24`. Tipografi memakai `IBM Plex Sans` dan `IBM Plex Mono` (rata kanan tabular untuk angka uang) yang di-self-host di `public/fonts/` tanpa CDN. Validasi unggahan memeriksa tipe MIME dan batas ukuran (`<= 5 MB`) di server sebelum disimpan ke disk `private`, template Blade melarang `{!! !!}`, dan rancangan menargetkan OWASP ASVS 5.0 Level 2 serta UU PDP No. 27 Tahun 2022.

---

## Status Implementasi Saat Ini

- **Sudah selesai:** Dokumen acuan v2 (`BRD-v2.md`, `PRD-v2.md`, `SPRINT-PLAN.md`), fondasi design tokens (`resources/css/tokens.css`), 24 komponen UI Blade, navigasi sidebar yang difilter per peran di server, serta prototipe frontend awal (`Governance`, `Onboarding`, `PegawaiPsdm`, `Kompensasi`) yang saat ini masih memakai `DemoData`.
- **Sedang dijalankan bertahap (`docs/SPRINT-PLAN.md`):**
  - **Sprint 0:** Pre-flight, label `Pimpinan`, `users.nip`, tabel & logger `audit_perubahan`, helper QR.
  - **Sprint 1:** Modul Auth & Governance (FE -> BE -> Integrasi & QA).
  - **Sprint 2:** Modul Onboarding (FE selaras v2 tanpa keluarga/rangkap -> BE skema ERD -> Integrasi & QA).
  - **Sprint 3:** Modul Buku Induk & PSDM (FE selaras v2 -> BE -> Integrasi & QA).
  - **Sprint 4:** Modul Kompensasi / Gaji 1 bulan (FE selaras v2 -> BE kalkulasi atomik 2.000 pegawai `< 120 dtk`, UMK, 75%, unlock berversi, PDF/XLSX, view `v_master_pegawai_integrasi` -> QA global).

---

## Batasan Rilis v1 (*Out of Scope*)

Untuk menjaga ketepatan waktu rilis tahap pertama, fitur berikut berada di luar lingkup v1:
- Perhitungan gaji bersih (*take-home pay*), PPh 21, iuran BPJS, pinjaman koperasi, dan pensiun
- Pencairan transfer bank ke rekening karyawan
- Absensi harian, upah lembur variabel, dan pengelolaan data keluarga/KK (Subsistem Keluarga)
- Integrasi *write/real-time* lintas subsistem (tahap v1 menggunakan *read-only view* `v_master_pegawai_integrasi`)

---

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

Seeder `DemoUserSeeder` membuat satu akun untuk setiap peran RBAC dengan kata sandi `Personalia#2026`. Peran berisiko tinggi wajib MFA, dan kode TOTP ditampilkan pada layar MFA khusus saat `APP_ENV` bukan `production` agar pengujian berjalan tanpa perangkat autentikator.

| Peran | Email | MFA |
|---|---|---|
| Bagian Personalia (HRD) | `hrd@pt-abc.test` | Wajib (kode tampil di layar) |
| Pimpinan | `pimpinan@pt-abc.test` | Wajib (kode tampil di layar) |
| Bagian Penggajian | `penggajian@pt-abc.test` | Wajib (kode tampil di layar) |
| Admin Sistem | `admin@pt-abc.test` | Wajib (kode tampil di layar) |
| Pegawai | `pegawai@pt-abc.test` | Tidak wajib |
| Calon Pegawai | `pelamar@pt-abc.test` | Tidak wajib |

### Alur Masuk & Alat Pengembangan

1. Buka `/` (landing page publik) -> pilih **Masuk ke Sistem** (`/login`), isi Email atau NIP + sandi.
2. Peran wajib MFA diarahkan ke `/mfa/challenge`; peran tanpa MFA langsung ke `/beranda`.
3. Alat bantu khusus `local`/`testing` (tidak pernah didaftarkan di produksi): `/_styleguide` (galeri komponen UI) dan `/_dev/screens` (indeks layar + tombol **Masuk sebagai** per peran).

### Pemeriksaan Kualitas & Pengujian

```bash
./vendor/bin/pint --test
./vendor/bin/phpstan analyse
php artisan test
```
