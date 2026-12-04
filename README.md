# TB Alya — Sistem Web Toko Bangunan

Aplikasi kasir, stok, pembelian, dan laporan untuk toko bangunan **TB Alya**. Dibangun dengan **PHP murni 8.1+** dan **MySQL/MariaDB**, tanpa framework dan tanpa Composer. Tampilan memakai design language "ASCEND" yang didokumentasikan di `design/design-reference.md`.

> Dokumen ini menjelaskan **struktur kode dan cara kerja sistem**, bukan hanya cara menjalankan aplikasi.

## Daftar isi

1. [Lokasi proyek](#lokasi-proyek)
2. [Kebutuhan](#kebutuhan)
3. [Cara menjalankan](#cara-menjalankan)
4. [Struktur folder](#struktur-folder)
5. [Arsitektur & alur request](#arsitektur--alur-request)
6. [Peta route & hak akses](#peta-route--hak-akses)
7. [Lapisan kode](#lapisan-kode)
8. [Core & mekanisme umum](#core--mekanisme-umum)
9. [Alur bisnis per fitur](#alur-bisnis-per-fitur)
10. [Skema database](#skema-database)
11. [Frontend & aset](#frontend--aset)
12. [Fitur per halaman](#fitur-per-halaman)
13. [Konvensi pengembangan](#konvensi-pengembangan)
14. [Keamanan](#keamanan)
15. [Troubleshooting](#troubleshooting)
16. [Checklist pengujian manual](#checklist-pengujian-manual)
17. [Batasan & pengembangan lanjutan](#batasan--pengembangan-lanjutan)
18. [Lampiran: arsip migrasi prototipe](#lampiran-arsip-migrasi-prototipe)

## Lokasi proyek

```text
Tubes-PL-KEL-8/                 ← root repository
├─ README.md                    ← dokumen ini
├─ dashboard_sementara.html     ← arsip prototipe (bukan bagian aplikasi)
├─ tb-alya.zip                  ← arsip (bukan bagian aplikasi)
└─ tb-alya/
   └─ tb-alya/                  ← FOLDER APLIKASI (working directory)
```

Semua perintah di dokumen ini dijalankan dari folder aplikasi:

```bash
cd tb-alya/tb-alya
```

## Kebutuhan

- PHP **8.1+** dengan ekstensi `pdo_mysql`
- MySQL **8** atau MariaDB **10.4+**
- Web server: PHP built-in server, Apache (XAMPP/Laragon), atau Nginx

Tidak ada dependency Composer. Seluruh kode aplikasi berada di `app/`.

## Cara menjalankan

### 1. Siapkan database

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

`schema.sql` membuat database `tb_alya` beserta tabelnya; `seed.sql` mengisi data contoh (user, kategori, barang, transaksi).

### 2. Konfigurasi environment

```bash
cp .env.example .env      # Linux/macOS
copy .env.example .env    # Windows
```

Sesuaikan isi `.env`:

```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=tb_alya
DB_USER=root
DB_PASS=
APP_DEBUG=0
```

`APP_DEBUG=1` menampilkan detail error di browser. Jangan aktifkan di produksi.

### 3. Jalankan server

```bash
php -S localhost:8080 -t public public/index.php
```

Buka <http://localhost:8080>.

Untuk **XAMPP/Laragon**, arahkan document root ke folder `tb-alya/tb-alya/public/` (bukan ke root aplikasi). File `public/.htaccess` mengarahkan semua request ke `index.php`.

### 4. Akun awal

| Peran | Pengguna | Kata sandi |
|---|---|---|
| Pemilik | `pemilik` | `pemilik123` |
| Karyawan | `karyawan` | `karyawan123` |

> **Wajib diganti sebelum dipakai sungguhan.**

Buat hash kata sandi baru:

```bash
php -r "echo password_hash('SandiBaru', PASSWORD_DEFAULT);"
```

Lalu perbarui lewat SQL:

```sql
UPDATE users SET password_hash='...' WHERE username='pemilik';
```

## Struktur folder

```text
tb-alya/tb-alya/
├─ public/                  # document root — satu-satunya folder yang diakses web
│  ├─ index.php             # front controller: BASE_PATH, autoload, route, dispatch
│  ├─ .htaccess             # rewrite ke index.php (Apache)
│  └─ assets/
│     ├─ css/               # tokens, base, layout, components, print
│     └─ js/                # app.js, kasir.js, pembelian.js
├─ app/
│  ├─ Core/                 # Router, Database, View, Auth, Csrf, Flash
│  ├─ Controllers/          # Auth, Dashboard, Kasir, Stok, Pembelian, Laporan
│  ├─ Services/             # aturan bisnis + transaksi database
│  ├─ Repositories/         # query SQL
│  └─ helpers.php           # fungsi global (e, rp, url, status_stok, dll.)
├─ views/
│  ├─ layouts/              # main.php (sidebar) & bare.php (login/error)
│  ├─ partials/             # flash, nota, bar_chart
│  └─ <halaman>/            # auth, dashboard, kasir, stok, pembelian, laporan, errors
├─ config/
│  └─ config.php            # membaca .env, mengembalikan konfigurasi app & db
├─ database/
│  ├─ schema.sql            # struktur tabel
│  └─ seed.sql              # data contoh
├─ design/
│  └─ design-reference.md   # spesifikasi visual "ASCEND"
├─ storage/
│  └─ logs/                 # php-error.log (di-gitignore)
├─ .env.example
└─ .gitignore
```

**Penting:** `app/`, `views/`, `config/`, `.env`, dan `database/` berada di **luar** document root sehingga tidak bisa diakses langsung dari browser.

## Arsitektur & alur request

```mermaid
flowchart LR
  Browser["Browser"] --> Front["public/index.php"]
  Front --> Router["Router"]
  Router -->|"cek akses + CSRF"| Controller["Controller"]
  Controller --> Service["Service"]
  Service --> Repo["Repository"]
  Repo --> DB[("MySQL")]
  Controller --> View["View + layout"]
  View --> Browser
```

Alur satu request:

1. Semua request masuk ke `public/index.php` (langsung atau via rewrite `.htaccess`).
2. `BASE_PATH` didefinisikan, `app/helpers.php` dimuat, lalu autoloader memetakan namespace `App\...` ke folder `app/`.
3. `Router::dispatch()` mencocokkan method + path. Route yang tidak ada → 404.
4. Router memeriksa akses (`guest`, `auth`, atau `pemilik`) dan **CSRF untuk setiap POST**.
5. Controller memanggil Service/Repository, lalu merender View di dalam layout.
6. View di-escape dan dikirim ke browser.

## Peta route & hak akses

| Method | Path | Handler | Akses |
|---|---|---|---|
| GET | `/login` | `AuthController::showLogin` | guest |
| POST | `/login` | `AuthController::login` | guest |
| POST | `/logout` | `AuthController::logout` | auth |
| GET | `/` | `DashboardController::index` | auth |
| GET | `/kasir` | `KasirController::index` | auth |
| POST | `/kasir/simpan` | `KasirController::simpan` | auth |
| GET | `/stok` | `StokController::index` | auth |
| POST | `/stok/opname` | `StokController::opname` | auth |
| GET | `/pembelian` | `PembelianController::index` | auth |
| POST | `/pembelian/simpan` | `PembelianController::simpan` | auth |
| GET | `/laporan` | `LaporanController::index` | **pemilik** |

Catatan:
- Default akses route adalah `auth` (harus login).
- `guest` hanya untuk halaman login; user yang sudah login diarahkan ke dashboard.
- `pemilik` membatasi laporan hanya untuk pemilik. Karyawan tetap bisa membuka Pembelian.

## Lapisan kode

| Lapisan | Lokasi | Tanggung jawab | Contoh |
|---|---|---|---|
| Front controller | `public/index.php` | bootstrap, daftar route, dispatch | route `/stok` |
| Router | `app/Core/Router.php` | cocokkan route, cek akses & CSRF | 403/404/419 |
| Controller | `app/Controllers/` | baca request, panggil service/repo, siapkan data view | `StokController` |
| Service | `app/Services/` | aturan bisnis & transaksi database | `PenjualanService` |
| Repository | `app/Repositories/` | query SQL dengan prepared statement | `BarangRepo` |
| View | `views/` | markup + escaping output | `stok/index.php` |
| Helper | `app/helpers.php` | fungsi global lintas lapisan | `e()`, `rp()`, `url()` |
| Core pendukung | `app/Core/` | Database, Auth, CSRF, Flash, View | `Database::all()` |

Aturan pemisahan:
- **Controller tidak menulis SQL.** Query ada di Repository.
- **Repository tidak menyimpan aturan bisnis.** Validasi/transaksi ada di Service.
- **View tidak mengakses database langsung.** Data dikirim controller.

## Core & mekanisme umum

### Router (`app/Core/Router.php`)
- Menyimpan route per method (`get()` / `post()`).
- Access level: `guest`, `auth` (default), `pemilik`.
- POST tanpa token CSRF valid → error 419.
- Route tidak ditemukan → error 404; akses ditolak → 403.

### Database (`app/Core/Database.php`)
- Satu koneksi PDO (singleton) dari `config('db')`.
- `PDO::ATTR_EMULATE_PREPARES = false` dan error mode exception.
- Zona waktu koneksi diset `+08:00` (WITA).
- Helper: `run()`, `all()`, `one()`, `value()`, `lastId()`.
- **Semua query memakai prepared statement.**

### View (`app/Core/View.php`)
- `View::render($view, $data, $layout)` merender halaman ke dalam layout.
- `capture()` memakai `extract()` + output buffering.
- Layout `main` menambahkan `lowCount` (jumlah barang perlu restock) untuk badge sidebar.
- Helper global `partial()`, `csrf_field()`, `auth_user()`, `is_owner()` dijembatani di `helpers.php`.

### Auth (`app/Core/Auth.php`)
- Login memakai `password_verify()`.
- Data user disimpan di `$_SESSION['user']` (`id`, `nama`, `role`).
- Role: `pemilik` atau `karyawan`.
- `isOwner()` menentukan tampilan harga beli dan akses laporan.

### CSRF (`app/Core/Csrf.php`)
- Token disimpan di session dan dikirim sebagai hidden input `_csrf`.
- Setiap form POST wajib memanggil `csrf_field()`.
- Verifikasi memakai `hash_equals()`.

### Flash (`app/Core/Flash.php`)
- Pesan sukses/galat satu kali tampil, bertahan melewati redirect.
- Ditampilkan oleh `views/partials/flash.php`.

### Helper penting (`app/helpers.php`)

| Fungsi | Kegunaan |
|---|---|
| `e($v)` | Escape HTML — wajib untuk semua output dinamis |
| `rp($n)` | Format rupiah dari integer |
| `status_stok($stok, $min)` | Label + badge + `perlu_restock` (Habis/Menipis/Aman) |
| `nomorNota($tanggal, $id)` | Format `TBA-YYYYMMDD-####` |
| `tanggal($hari)` | Tanggal `Y-m-d`, mundur N hari |
| `potong($s, $maks)` | Potong teks aman UTF-8 |
| `url()`, `asset()`, `base_url()` | URL relatif terhadap lokasi aplikasi |
| `redirect()` | Redirect lalu `exit` |

## Alur bisnis per fitur

### 1. Penjualan (Kasir)
1. Daftar barang dirender dari `BarangRepo::semua()`.
2. Keranjang dikelola **di browser** (`public/assets/js/kasir.js`) dan disimpan di `sessionStorage`.
3. Saat "Simpan penjualan", browser mengirim JSON keranjang + metode bayar.
4. `PenjualanService::buat()` memvalidasi metode, menggabungkan baris duplikat, lalu membuka transaksi DB.
5. Untuk setiap barang: harga diambil **dari database**, stok dikurangi secara atomik (`kurangiStok()` hanya berhasil bila stok cukup).
6. Server menyimpan `penjualan` + `penjualan_item` (termasuk snapshot `harga_beli`), lalu commit.
7. Jika stok tidak cukup, transaksi di-rollback dan user mendapat pesan galat.
8. Nota terakhir ditampilkan lewat `views/partials/nota.php`.

### 2. Pembelian (dari supplier)
1. `PembelianController::index()` menyiapkan daftar barang + riwayat terbaru (maks. 50).
2. Baris nota dikelola di browser (`pembelian.js`); data lama dikembalikan lewat session bila penyimpanan gagal.
3. `PembelianService::buat()` memvalidasi supplier, jumlah, dan harga, lalu transaksi DB.
4. Untuk setiap baris: simpan `pembelian_item`, **tambah stok**, dan perbarui `barang.harga_beli` ke harga terbaru.
5. Tautan "Restock" dari dashboard mengisi otomatis satu baris (`/pembelian?restock=ID`).

### 3. Stok & opname
- Halaman Stok mendukung pencarian nama/kode, filter **status**, filter **kategori**, dan **urutan** (default stok terendah).
- Status memakai satu sumber logika `status_stok()`:
  - **Habis**: `stok <= 0`
  - **Menipis**: `stok > 0 && stok <= stok_min`
  - **Aman**: `stok > stok_min`
- Filter SQL di `BarangRepo::semua()` memakai definisi yang sama.
- Opname (`StokService::sesuaikan()`) **menyetel stok absolut** sesuai stok fisik, bukan menambah/mengurangi.
- Filter dan kata kunci dipertahankan setelah opname.

### 4. Dashboard
- Ringkasan hari ini: pendapatan, jumlah transaksi, laba (khusus pemilik), jumlah stok menipis/habis.
- Grafik batang 7 hari (penjualan vs pembelian) dari `views/partials/bar_chart.php`.
- Barang terlaris, transaksi terbaru, dan pembelian terbaru.
- Badge sidebar `lowCount` dihitung dari `BarangRepo::jumlahMenipis()`.

### 5. Laporan (khusus pemilik)
- Rentang tanggal (default 7 hari terakhir).
- Ringkasan penjualan/pembelian, laba kotor, tunai vs digital.
- Daftar penjualan pada rentang tersebut beserta laba per nota.

### 6. Cetak nota
- Tombol "Cetak nota" memanggil `window.print()` lewat `data-print` (`app.js`).
- `public/assets/css/print.css` menyembunyikan sidebar, topbar, tombol, dan seluruh UI kasir; hanya blok `.nota` yang tercetak.
- Informasi nota: nama toko, nomor, tanggal, kasir, item, jumlah, harga, dan total.

## Skema database

```mermaid
erDiagram
    users ||--o{ penjualan : "mencatat"
    users ||--o{ pembelian : "mencatat"
    kategori ||--o{ barang : "mengelompokkan"
    barang ||--o{ penjualan_item : "dijual"
    barang ||--o{ pembelian_item : "dibeli"
    penjualan ||--|{ penjualan_item : "memiliki"
    pembelian ||--|{ pembelian_item : "memiliki"
```

| Tabel | Isi | Catatan |
|---|---|---|
| `users` | akun login | `role` enum `pemilik`/`karyawan`, `password_hash` |
| `kategori` | kategori barang | nama unik |
| `barang` | master barang | `kode` unik, `stok`, `stok_min`, `harga_beli`, `harga_jual` |
| `penjualan` | header penjualan | tanggal, kasir, metode, total |
| `penjualan_item` | detail penjualan | menyimpan **snapshot** `harga_jual` & `harga_beli` |
| `pembelian` | header pembelian | supplier, nomor nota, total |
| `pembelian_item` | detail pembelian | jumlah & harga beli per baris |

Ketentuan data:
- **Uang disimpan sebagai integer rupiah** (`BIGINT UNSIGNED`), bukan desimal.
- `barang.stok` memiliki constraint `CHECK (stok >= 0)`.
- `penjualan_item.harga_beli` disimpan per item agar laba transaksi lama tidak berubah saat harga beli berubah.
- `pembelian` memperbarui `barang.harga_beli` ke harga terbaru.
- Foreign key menjaga integritas relasi; `penjualan.tanggal` dan `pembelian.tanggal` diberi index.
- Waktu aplikasi: `Asia/Makassar` (WITA), koneksi DB `+08:00`.

## Frontend & aset

### CSS (`public/assets/css/`)

| File | Isi |
|---|---|
| `tokens.css` | variabel warna, surface, teks, semantic, radius |
| `base.css` | reset, body, tipografi dasar, `[hidden]` |
| `layout.css` | frame aplikasi, sidebar, topbar, grid, responsif |
| `components.css` | card, tabel, badge, tombol, form, komponen kasir, notifikasi, utilitas |
| `print.css` | aturan `@media print`, termasuk hanya mencetak `.nota` |

Design language mengikuti `design/design-reference.md` dengan aksen utama ungu `#6C33F0` (`--pr`), surface berlapis, dan radius besar.

### JavaScript (`public/assets/js/`)

| File | Peran |
|---|---|
| `app.js` | handler global: `[data-print]` → `window.print()`, form `[data-autosubmit]` |
| `kasir.js` | keranjang di `sessionStorage`, pencarian barang di browser, render total |
| `pembelian.js` | baris nota pembelian, validasi input, render total, isi harga beli otomatis |

### Views (`views/`)

- `layouts/main.php` — kerangka aplikasi dengan sidebar dan topbar.
- `layouts/bare.php` — tanpa sidebar, untuk login dan halaman error.
- `partials/flash.php` — pesan sukses/galat.
- `partials/nota.php` — nota penjualan.
- `partials/bar_chart.php` — grafik SVG 7 hari.
- Folder per halaman: `auth/`, `dashboard/`, `kasir/`, `stok/`, `pembelian/`, `laporan/`, `errors/`.

## Fitur per halaman

| Halaman | Fitur | Catatan |
|---|---|---|
| **Dashboard** | ringkasan hari ini, grafik 7 hari, terlaris, transaksi & pembelian terbaru, stok kritis | laba hanya untuk pemilik |
| **Kasir** | pencarian barang, keranjang, total, simpan penjualan, cetak nota | pencarian di browser agar keranjang tidak hilang |
| **Stok** | cari nama/kode, filter status, filter kategori, urutan, badge status, opname | harga beli hanya untuk pemilik |
| **Pembelian** | nota supplier, tambah baris, total, riwayat 50 terakhir, restock | stok bertambah saat disimpan |
| **Laporan** | rentang tanggal, ringkasan jual/beli/laba, daftar penjualan | khusus pemilik |
| **Login** | autentikasi session | akun dari tabel `users` |

## Konvensi pengembangan

1. **Escape semua output dinamis** dengan `e()`. Jangan echo data mentah.
2. **Query wajib prepared statement** melalui `Database::*`. Jangan menyisipkan input user ke SQL.
3. **Urutan/kolom dinamis harus whitelist** (contoh: `match ($urut)` di `BarangRepo`).
4. **Uang = integer rupiah.** Format tampilan dengan `rp()`, jangan menyimpan float di DB.
5. **Status stok lewat `status_stok()`** agar label, warna, dan filter konsisten.
6. **Aturan bisnis di Service**, query di Repository, presentasi di View.
7. **Setiap form POST** memakai `csrf_field()`.
8. **Tanggal** memakai helper `tanggal()` dan zona waktu `Asia/Makassar`.
9. **Nomor nota** memakai `nomorNota()`; jangan format manual di view.
10. **Aset** selalu lewat `asset()` / `url()` agar aman saat aplikasi berada di subfolder.

## Keamanan

- Kata sandi disimpan sebagai hash (`password_hash`/`password_verify`).
- Hak akses diperiksa **di server** pada setiap route, bukan hanya menyembunyikan menu.
- CSRF token untuk semua POST, termasuk logout.
- Semua query memakai prepared statement.
- Output di-escape dengan `e()`.
- Hanya `public/` yang dapat diakses web; kode, config, dan `.env` berada di luar.
- Harga dan total penjualan dihitung server dari database, bukan dari browser.
- Pengurangan stok atomik di dalam transaksi database.

## Troubleshooting

| Gejala | Kemungkinan penyebab | Solusi |
|---|---|---|
| 404 pada `/kasir`, `/stok`, dll. | document root bukan `public/`, atau rewrite tidak aktif | arahkan document root ke `public/`; aktifkan `mod_rewrite`/`AllowOverride`; untuk built-in server sertakan `public/index.php` sebagai router |
| Gagal koneksi database | `.env` salah, MySQL mati, DB belum diimpor | cek `DB_*`, jalankan MySQL, impor `schema.sql` |
| `could not find driver` | ekstensi `pdo_mysql` tidak aktif | aktifkan di `php.ini` |
| Error 419 "Sesi formulir kedaluwarsa" | token CSRF hilang/kedaluwarsa | muat ulang halaman lalu submit ulang |
| Halaman 500 / blank | error server | set `APP_DEBUG=1`, cek `storage/logs/php-error.log` |
| CSS/JS tidak termuat | aplikasi di subfolder, path salah | pastikan deployment memakai `public/` dan helper `asset()` |
| Stok tidak berubah setelah transaksi | transaksi gagal/rollback | cek pesan galat dan log; pastikan stok mencukupi |

## Checklist pengujian manual

| Skenario | Hasil yang diharapkan |
|---|---|
| Login pemilik & karyawan | diarahkan ke dashboard; user tamu diarahkan ke login |
| Karyawan membuka `/laporan` | ditolak (403) |
| Penjualan dengan stok cukup | stok berkurang, nota tampil, transaksi tercatat |
| Penjualan melebihi stok | ditolak, stok tidak berubah (rollback) |
| Harga di browser diubah | total tetap dihitung dari database |
| Pembelian disimpan | stok bertambah, harga beli terbaru tercatat |
| Opname stok | stok menjadi nilai absolut yang diisi |
| Filter stok status/kategori/urutan | hasil sesuai, kombinasi filter bekerja |
| Pencarian kasir | daftar tersaring tanpa kehilangan keranjang |
| Cetak nota | print preview hanya menampilkan nota |
| Logout | session berakhir, kembali ke login |

## Batasan & pengembangan lanjutan

**Belum tersedia:**
- CRUD master data (barang, kategori, user) — data saat ini lewat `seed.sql`/SQL manual.
- Pagination pada daftar besar (riwayat pembelian dibatasi 50, dashboard memakai limit).
- Edit/hapus transaksi penjualan atau pembelian.
- Ganti kata sandi dari aplikasi.
- Rate limiting percobaan login.
- HTTPS, backup terjadwal, dan pengujian otomatis.
- Dark mode (saat ini hanya tema terang, `color-scheme: light`).

**Disarankan sebelum produksi:**
- Ganti akun & kata sandi awal.
- Aktifkan HTTPS dan `APP_DEBUG=0`.
- Backup database terjadwal.
- Tambah rate limiting login dan audit log.
- Tambah halaman master data bila operasional membutuhkannya.

## Lampiran: arsip migrasi prototipe

Bagian ini mencatat asal-usul kode dari prototipe `dashboard_sementara.html`. Bukan bagian dari arsitektur aktif, tetapi berguna untuk memahami riwayat pemisahan file.

| Bagian di `dashboard_sementara.html` | Sekarang di |
|---|---|
| `<style>`: variabel warna + dark mode | `public/assets/css/tokens.css` |
| `<style>`: reset, body, judul | `public/assets/css/base.css` |
| `<style>`: `.app`, aside, `.top`, grid, responsive | `public/assets/css/layout.css` |
| `<style>`: `.box`, tabel, tombol, form, kasir, `.nota` | `public/assets/css/components.css` |
| `<style>`: `@media print` | `public/assets/css/print.css` |
| Kerangka `<aside>`, `.top`, `<main>`, `nav()` | `views/layouts/main.php` |
| `seed()` (barang, penjualan, pembelian) | `database/seed.sql` + `database/schema.sql` |
| `localStorage`, `save()`, `S` | MySQL lewat `app/Repositories/*` |
| `V.dashboard()` | `views/dashboard/index.php` + `DashboardController` |
| SVG grafik 7 hari | `views/partials/bar_chart.php` |
| `V.kasir()` | `views/kasir/index.php` + `KasirController` |
| `cart`, `add()`, `qty()`, pencarian | `public/assets/js/kasir.js` |
| `jual()` (validasi stok, simpan) | `app/Services/PenjualanService.php` |
| Blok `.nota` | `views/partials/nota.php` |
| `V.stok()` | `views/stok/index.php` + `StokController` |
| `opname()` | `app/Services/StokService.php` |
| `V.pembelian()`, `addBeli()`, `beliRows` | `views/pembelian/index.php` + `public/assets/js/pembelian.js` |
| `simpanBeli()` | `app/Services/PembelianService.php` |
| `restock()` | tautan `/pembelian?restock=ID` |
| `V.laporan()`, `labaOf()` | `views/laporan/index.php` + `LaporanController` + `PenjualanRepo` |
| `rp()`, `esc()`, `notaNo()`, `day()` | `app/helpers.php` (`rp`, `e`, `nomorNota`, `tanggal`) |
| `role`, `own()`, dropdown peran | `app/Core/Auth.php` + login (`views/auth/login.php`) |
| `msg()` dan `flash` | `app/Core/Flash.php` + `views/partials/flash.php` |

**Perubahan perilaku dibanding prototipe:**
- Data tersimpan di database, bukan `localStorage`.
- Peran ditentukan saat login dan diperiksa di server.
- Harga jual dan total dihitung server; stok dikurangi atomik dalam transaksi.
- `harga_beli` disimpan per item penjualan agar laba lama tidak berubah.
- Pencarian Kasir tetap di browser agar keranjang tidak hilang.
- Keranjang kasir bertahan saat pindah halaman (`sessionStorage`).
- Halaman Stok memiliki filter status/kategori/urutan dan default urut stok terendah.
- Cetak nota hanya mencetak blok nota.
- Toggle tema manual dibuang; aplikasi hanya memakai tema terang.
- Halaman Pembelian masih dapat diakses karyawan; ubah akses route di `public/index.php` bila ingin membatasinya.
