-- Data contoh (dari prototipe HTML). Tanggal dihitung relatif terhadap hari ini.
-- Kata sandi awal: pemilik / pemilik123  dan  karyawan / karyawan123. WAJIB diganti.
USE tb_alya;
SET time_zone = '+08:00'; -- WITA, supaya CURDATE() sama dengan tanggal aplikasi

INSERT INTO users (id, username, nama, password_hash, role) VALUES
  (1, 'pemilik', 'Pemilik', '$2y$10$b4OGeCEvcFYc3aaQ9Q1JbOHjTotFRjxzR3oxuiiNfPpOZ9UrvV7SO', 'pemilik'),
  (2, 'karyawan', 'Karyawan', '$2y$10$kxUm20BCzuwgkkdHcrZrLOvZjmRSNrrS5Nt7MXSPIgBaW5WzbtEWa', 'karyawan');

INSERT INTO kategori (id, nama) VALUES
  (1, 'Semen'),
  (2, 'Pasir'),
  (3, 'Bata'),
  (4, 'Besi'),
  (5, 'Pipa'),
  (6, 'Cat'),
  (7, 'Baut');

INSERT INTO barang (id, kode, nama, merek, satuan, kategori_id, harga_beli, harga_jual, stok, stok_min) VALUES
  (1, 'SMN-001', 'Semen Tonasa 50kg', 'Tonasa', 'Sak', 1, 58000, 65000, 80, 25),
  (2, 'SMN-002', 'Semen Garuda 40kg', 'Garuda', 'Sak', 1, 52000, 58000, 12, 25),
  (3, 'PSR-001', 'Pasir (karung)', '', 'Karung', 2, 12000, 20000, 150, 50),
  (4, 'PSR-002', 'Pasir (pickup kubik)', '', 'Pickup Kubik', 2, 90000, 120000, 9, 5),
  (5, 'BTA-001', 'Bata Merah', '', 'Pcs', 3, 650, 900, 1500, 500),
  (6, 'BSI-001', 'Besi Beton 10mm', '', 'Batang', 4, 62000, 72000, 40, 30),
  (7, 'BSI-002', 'Besi Polos 8mm', '', 'Batang', 4, 40000, 48000, 15, 30),
  (8, 'PIP-001', 'Pipa PVC 3 inch', 'Rucika', 'Batang', 5, 55000, 68000, 22, 10),
  (9, 'PIP-002', 'Pipa PVC 1/2 inch', 'Rucika', 'Batang', 5, 18000, 25000, 3, 10),
  (10, 'CAT-001', 'Cat Tembok 5kg', 'Dulux', 'Pail', 6, 130000, 155000, 8, 10),
  (11, 'BUT-001', 'Baut 1 inch', '', 'Kg', 7, 22000, 30000, 18, 10);

INSERT INTO penjualan (id, tanggal, user_id, metode, total) VALUES
  (1, CURDATE() - INTERVAL 6 DAY, 1, 'tunai', 920000),
  (2, CURDATE() - INTERVAL 5 DAY, 2, 'digital', 780000),
  (3, CURDATE() - INTERVAL 4 DAY, 2, 'tunai', 690000),
  (4, CURDATE() - INTERVAL 3 DAY, 1, 'tunai', 700000),
  (5, CURDATE() - INTERVAL 2 DAY, 2, 'digital', 1008000),
  (6, CURDATE() - INTERVAL 1 DAY, 2, 'tunai', 1080000),
  (7, CURDATE() - INTERVAL 0 DAY, 1, 'tunai', 310000),
  (8, CURDATE() - INTERVAL 0 DAY, 2, 'digital', 468000);

INSERT INTO penjualan_item (penjualan_id, barang_id, jml, harga_jual, harga_beli, subtotal) VALUES
  (1, 1, 10, 65000, 58000, 650000),
  (1, 5, 300, 900, 650, 270000),
  (2, 6, 8, 72000, 62000, 576000),
  (2, 8, 3, 68000, 55000, 204000),
  (3, 3, 20, 20000, 12000, 400000),
  (3, 2, 5, 58000, 52000, 290000),
  (4, 1, 6, 65000, 58000, 390000),
  (4, 10, 2, 155000, 130000, 310000),
  (5, 6, 10, 72000, 62000, 720000),
  (5, 7, 6, 48000, 40000, 288000),
  (6, 1, 8, 65000, 58000, 520000),
  (6, 3, 25, 20000, 12000, 500000),
  (6, 11, 2, 30000, 22000, 60000),
  (7, 2, 3, 58000, 52000, 174000),
  (7, 8, 2, 68000, 55000, 136000),
  (8, 6, 4, 72000, 62000, 288000),
  (8, 5, 200, 900, 650, 180000);

INSERT INTO pembelian (id, tanggal, user_id, supplier, no_nota, total) VALUES
  (1, CURDATE() - INTERVAL 6 DAY, 1, 'PT Semen Nusantara', 'SN-2201', 5560000),
  (2, CURDATE() - INTERVAL 3 DAY, 1, 'CV Besi Mandiri', 'BM-0457', 4300000),
  (3, CURDATE() - INTERVAL 1 DAY, 1, 'UD Pasir Jaya', '', 1740000);

INSERT INTO pembelian_item (pembelian_id, barang_id, jml, harga_beli, subtotal) VALUES
  (1, 1, 60, 58000, 3480000),
  (1, 2, 40, 52000, 2080000),
  (2, 6, 50, 62000, 3100000),
  (2, 7, 30, 40000, 1200000),
  (3, 3, 100, 12000, 1200000),
  (3, 4, 6, 90000, 540000);
