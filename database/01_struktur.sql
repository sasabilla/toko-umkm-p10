-- =====================================================================
-- 01_struktur.sql - Pertemuan 10 (DDL: membuat database dan tabel)
-- Jalankan di phpMyAdmin: tab SQL -> tempel seluruh isi -> Go
-- PERHATIAN: baris DROP DATABASE menghapus database lama beserta isinya.
-- =====================================================================
DROP DATABASE IF EXISTS toko_umkm;
CREATE DATABASE toko_umkm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
USE toko_umkm;
-- ---------------------------------------------------------------------
-- Tabel kategori: satu baris untuk setiap kategori
-- ---------------------------------------------------------------------
CREATE TABLE kategori (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
nama VARCHAR(50) NOT NULL,
PRIMARY KEY (id),
UNIQUE KEY uk_kategori_nama (nama)
) ENGINE = InnoDB;
-- ---------------------------------------------------------------------
-- Tabel produk: menyimpan id_kategori, BUKAN nama kategori
-- ---------------------------------------------------------------------
CREATE TABLE produk (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
kode VARCHAR(10) NOT NULL,
nama VARCHAR(100) NOT NULL,
id_kategori INT UNSIGNED NOT NULL,
harga INT UNSIGNED NOT NULL,
stok INT UNSIGNED NOT NULL DEFAULT 0,
deskripsi TEXT NULL,
dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (id),
UNIQUE KEY uk_produk_kode (kode),
CONSTRAINT fk_produk_kategori
FOREIGN KEY (id_kategori) REFERENCES kategori (id)
ON UPDATE CASCADE
ON DELETE RESTRICT
) ENGINE = InnoDB;
-- ---------------------------------------------------------------------
-- Tabel pesanan: dipakai mulai Pertemuan 11 (INSERT dari form)
-- harga_satuan disimpan karena harga produk bisa berubah di kemudian hari.
-- total TIDAK disimpan: dihitung dari jumlah x harga_satuan.
-- ---------------------------------------------------------------------
CREATE TABLE pesanan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
kode VARCHAR(10) NOT NULL,
waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
nama VARCHAR(50) NOT NULL,
whatsapp VARCHAR(15) NOT NULL,
id_produk INT UNSIGNED NOT NULL,
jumlah TINYINT UNSIGNED NOT NULL,
harga_satuan INT UNSIGNED NOT NULL,
catatan VARCHAR(200) NULL,
PRIMARY KEY (id),
UNIQUE KEY uk_pesanan_kode (kode),
CONSTRAINT fk_pesanan_produk
FOREIGN KEY (id_produk) REFERENCES produk (id)
ON UPDATE CASCADE
ON DELETE RESTRICT
) ENGINE = InnoDB;