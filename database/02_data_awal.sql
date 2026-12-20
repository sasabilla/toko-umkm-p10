-- =====================================================================
-- 02_data_awal.sql - Pertemuan 10 (DML: mengisi data awal)
-- Jalankan SETELAH 01_struktur.sql
-- =====================================================================
USE toko_umkm;
-- id kategori dibuat otomatis: Makanan = 1, Minuman = 2, Fashion = 3
INSERT INTO kategori (nama) VALUES
('Makanan'),
('Minuman'),
('Fashion');
INSERT INTO produk (kode, nama, id_kategori, harga, stok, deskripsi) VALUES
('P01', 'Keripik Tempe Original', 1, 15000, 40, 'Tempe tipis digoreng renyah, tanpa pengawet. Berat
250 gram.'),
('P02', 'Sambal Bawang Pedas', 1, 25000, 0, 'Sambal bawang khas Solo dalam botol kaca 150 ml.'),
('P03', 'Kopi Robusta Lereng Lawu', 2, 45000, 8, 'Biji kopi robusta sangrai sedang. Tersedia bubuk
atau biji.'),
('P04', 'Batik Tulis Parang', 3, 350000, 3, 'Kain batik tulis motif parang, ukuran 2 x 1,15
meter.'),
('P05', 'Wedang Uwuh Instan', 2, 18000, 25, 'Rempah wedang uwuh siap seduh, isi 10 sachet.'),
('P06', 'Serabi <Notosuman>', 1, 30000, 12, 'Serabi kuah santan, dikirim dalam kotak isi 10.');
-- Contoh pesanan (latihan JOIN). Pesanan dari form mulai masuk di P11.
INSERT INTO pesanan (kode, waktu, nama, whatsapp, id_produk, jumlah, harga_satuan, catatan) VALUES
('PSN-0001', '2026-11-12 09:28:00', 'Siti Aminah', '081234567890', 3, 2, 45000, 'Gilingan halus'),
('PSN-0002', '2026-11-12 10:05:00', 'Budi Santoso', '085711112222', 1, 5, 15000, NULL),
('PSN-0003', '2026-11-12 11:40:00', 'Rina Wulandari', '081311112222', 5, 1, 18000, NULL);