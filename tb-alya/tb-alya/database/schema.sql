-- TB Alya: skema database (MySQL 8 / MariaDB 10.4+)
-- Uang disimpan sebagai integer rupiah (BIGINT), bukan desimal.

CREATE DATABASE IF NOT EXISTS tb_alya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tb_alya;

DROP TABLE IF EXISTS pembelian_item, pembelian, penjualan_item, penjualan, barang, kategori, users;

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  nama          VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('pemilik','karyawan') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE barang (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode        VARCHAR(20)  NOT NULL UNIQUE,
  nama        VARCHAR(150) NOT NULL,
  merek       VARCHAR(80)  NOT NULL DEFAULT '',
  satuan      VARCHAR(30)  NOT NULL,
  kategori_id INT UNSIGNED NOT NULL,
  harga_beli  BIGINT UNSIGNED NOT NULL,
  harga_jual  BIGINT UNSIGNED NOT NULL,
  stok        INT NOT NULL DEFAULT 0,
  stok_min    INT NOT NULL DEFAULT 0,
  CONSTRAINT chk_stok CHECK (stok >= 0),
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE penjualan (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tanggal    DATE NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  metode     ENUM('tunai','digital') NOT NULL,
  total      BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_penjualan_tanggal (tanggal),
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- harga_beli disimpan per item agar laba transaksi lama tidak berubah
-- ketika harga beli barang berubah di kemudian hari.
CREATE TABLE penjualan_item (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  penjualan_id INT UNSIGNED NOT NULL,
  barang_id    INT UNSIGNED NOT NULL,
  jml          INT UNSIGNED NOT NULL,
  harga_jual   BIGINT UNSIGNED NOT NULL,
  harga_beli   BIGINT UNSIGNED NOT NULL,
  subtotal     BIGINT UNSIGNED NOT NULL,
  FOREIGN KEY (penjualan_id) REFERENCES penjualan(id) ON DELETE CASCADE,
  FOREIGN KEY (barang_id)    REFERENCES barang(id)
) ENGINE=InnoDB;

CREATE TABLE pembelian (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tanggal    DATE NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  supplier   VARCHAR(100) NOT NULL,
  no_nota    VARCHAR(50)  NOT NULL DEFAULT '',
  total      BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pembelian_tanggal (tanggal),
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE pembelian_item (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pembelian_id INT UNSIGNED NOT NULL,
  barang_id    INT UNSIGNED NOT NULL,
  jml          INT UNSIGNED NOT NULL,
  harga_beli   BIGINT UNSIGNED NOT NULL,
  subtotal     BIGINT UNSIGNED NOT NULL,
  FOREIGN KEY (pembelian_id) REFERENCES pembelian(id) ON DELETE CASCADE,
  FOREIGN KEY (barang_id)    REFERENCES barang(id)
) ENGINE=InnoDB;
