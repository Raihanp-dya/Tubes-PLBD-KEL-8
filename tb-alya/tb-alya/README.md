# TB Alya (MVP, PHP murni)

Aplikasi kasir, stok, pembelian, dan laporan untuk toko bangunan. Hasil pemisahan dari `dashboard_sementara.html`.

## Kebutuhan
PHP 8.1+ dengan ekstensi `pdo_mysql`, MySQL 8 atau MariaDB 10.4+.

## Cara menjalankan
1. Buat database dan isi data contoh:
   ```
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
2. Salin `.env.example` menjadi `.env`, lalu isi `DB_USER` dan `DB_PASS`.
3. Jalankan server lokal:
   ```
   php -S localhost:8080 -t public public/index.php
   ```
   Buka http://localhost:8080
   (Di XAMPP/Laragon: arahkan document root ke folder `public/`.)

Akun awal (WAJIB diganti sebelum dipakai sungguhan):

| Peran | Pengguna | Kata sandi |
|---|---|---|
| Pemilik | `pemilik` | `pemilik123` |
| Karyawan | `karyawan` | `karyawan123` |

Ganti kata sandi dengan:
```
php -r "echo password_hash('SandiBaru', PASSWORD_DEFAULT);"
```
lalu `UPDATE users SET password_hash='...' WHERE username='pemilik';`

## Peta: dari HTML asli ke file baru

| Bagian di `dashboard_sementara.html` | Sekarang di |
|---|---|
| `<style>`: variabel warna + dark mode | `public/assets/css/tokens.css` |
| `<style>`: reset, body, judul | `public/assets/css/base.css` |
| `<style>`: `.app`, aside, `.top`, grid, responsive | `public/assets/css/layout.css` |
| `<style>`: `.box`, tabel, `.bd`, tombol, form, kasir, `.nota` | `public/assets/css/components.css` |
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
| `msg()` dan `flash` ber-prefiks huruf | `app/Core/Flash.php` + `views/partials/flash.php` |

## Alur kode
`public/index.php` (router) → Controller → Service (aturan bisnis) → Repository (SQL) → View.
Hanya folder `public/` yang boleh diakses web. `app/`, `views/`, `config/`, dan `.env` berada di luar.

## Perubahan perilaku dibanding prototipe
- Data tersimpan di database, bukan `localStorage`.
- Peran ditentukan saat login dan diperiksa di server. Karyawan tidak bisa membuka `/laporan` dan tidak melihat harga beli di Stok.
- Harga jual dan total dihitung server dari database, bukan dari browser. Stok dikurangi atomik dalam transaksi.
- `harga_beli` disimpan per item penjualan, jadi laba transaksi lama tidak berubah saat harga beli barang berubah.
- Pencarian Stok kini memakai tombol Cari (GET `?q=`). Pencarian Kasir tetap langsung di browser agar keranjang tidak hilang.
- Keranjang kasir bertahan saat pindah halaman (sessionStorage).
- Toggle tema manual dibuang; dark mode mengikuti pengaturan perangkat.
- Halaman Pembelian masih bisa dibuka karyawan seperti prototipe. Untuk membatasinya, ubah akses route `/pembelian` menjadi `"pemilik"` di `public/index.php`.

## Belum ada (disarankan sebelum dipakai sungguhan)
Pembatasan percobaan login, ganti kata sandi dari aplikasi, backup database terjadwal, HTTPS, dan pengujian otomatis.
