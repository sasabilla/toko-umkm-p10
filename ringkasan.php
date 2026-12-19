<?php
declare(strict_types=1);
require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

$ringkasan = ambilRingkasanKategori($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Stok — <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="kepala">
        <h1><?= e($namaToko) ?></h1>
        <nav class="menu">
            <a href="index.php">Katalog</a>
            <a href="pesan.php">Pesan</a>
            <a href="daftar-pesanan.php">Daftar Pesanan</a>
            <a href="ringkasan.php" class="aktif">Ringkasan</a>
        </nav>
    </header>

    <main class="wadah">
        <h2>Ringkasan Stok per Kategori</h2>
        <table class="tabel" style="width: 100%; border-collapse: collapse; margin-top: 16px; background: #fff;">
            <thead>
                <tr style="background: #1e293b; color: #fff; text-align: left;">
                    <th style="padding: 10px;">Kategori</th>
                    <th style="padding: 10px;">Jumlah Produk</th>
                    <th style="padding: 10px;">Total Stok</th>
                    <th style="padding: 10px;">Total Nilai Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ringkasan as $baris): ?>
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px;"><?= e($baris["kategori"]) ?></td>
                        <td style="padding: 10px;"><?= (int) $baris["jumlah_produk"] ?></td>
                        <td style="padding: 10px;"><?= (int) $baris["total_stok"] ?></td>
                        <td style="padding: 10px;"><?= formatRupiah((int) $baris["total_nilai_stok"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer class="kaki">
        <p>&copy; <?= date("Y") ?> Pemrograman Web &middot; Informatika TSU</p>
    </footer>
</body>
</html>