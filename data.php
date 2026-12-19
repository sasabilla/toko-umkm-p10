<?php
declare(strict_types=1);
// data.php - pengaturan toko
// P10: daftar produk dan kategori sudah pindah ke database (lihat koneksi.php)
// Pesanan masih disimpan di file JSON sampai P11.

date_default_timezone_set("Asia/Jakarta");

$namaToko = "UMKM Sekar Jagad Solo";
const FILE_PESANAN = __DIR__ . "/data/pesanan.json";