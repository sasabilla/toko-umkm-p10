<?php
declare(strict_types=1);
require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

// 1. Ambil kode dari URL: produk.php?kode=P03
$kode = (string) filter_input(INPUT_GET, "kode");

// 2. Baca SATU produk dari database
$produk = ambilProdukByKode($pdo, $kode);

// 3. Tidak ditemukan -> kirim status 404, jika ada -> ambil produk serupa
$produkSerupa = [];
if ($produk === null) {
    http_response_code(404);
} else {
    $produkSerupa = ambilProdukSerupa($pdo, $produk["kategori"], $produk["kode"], 3);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk ? e($produk["nama"]) : "Produk tidak ditemukan" ?> — <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="kepala">
        <h1><?= e($namaToko) ?></h1>
        <nav class="menu">
            <a href="index.php">Katalog</a>
            <a href="pesan.php">Pesan</a>
            <a href="daftar-pesanan.php">Daftar Pesanan</a>
        </nav>
    </header>

    <main class="wadah sempit">
        <?php if ($produk === null): ?>
            <h2>Produk tidak ditemukan</h2>
            <p class="kosong">Kode produk "<?= e($kode) ?>" tidak ada di katalog.</p>
            <a class="tombol" href="index.php">Kembali ke katalog</a>
        <?php else: ?>
            <?php $status = statusStok($produk["stok"]); ?>
            <article class="kartu detail">
                <span class="<?= kelasBadge($status) ?>"><?= $status ?></span>
                <h2><?= e($produk["nama"]) ?></h2>
                <p class="kategori"><?= e($produk["kategori"]) ?> &middot; <?= e($produk["kode"]) ?></p>
                <p class="harga"><?= formatRupiah($produk["harga"]) ?></p>
                <p><?= nl2br(e($produk["deskripsi"] ?? "")) ?></p>
                <p class="info">Stok tersedia: <?= $produk["stok"] ?></p>
                <?php if ($produk["berat_gram"] !== null): ?>
                <p class="info">Berat: <?= $produk["berat_gram"] ?> gram</p>
                <?php endif; ?>
                <?php if ($produk["stok"] > 0): ?>
                    <a class="tombol" href="pesan.php?produk=<?= urlencode($produk["kode"]) ?>">Pesan Sekarang</a>
                <?php endif; ?>
                <a href="index.php">Kembali ke katalog</a>
            </article>

            <?php if (count($produkSerupa) > 0): ?>
                <section style="margin-top: 24px;">
                    <h3>Produk lain di kategori ini</h3>
                    <div class="grid" style="margin-top: 12px;">
                        <?php foreach ($produkSerupa as $lain): ?>
                            <?php $statusLain = statusStok($lain["stok"]); ?>
                            <article class="kartu">
                                <span class="<?= kelasBadge($statusLain) ?>"><?= $statusLain ?></span>
                                <h2>
                                    <a href="produk.php?kode=<?= urlencode($lain["kode"]) ?>">
                                        <?= e($lain["nama"]) ?>
                                    </a>
                                </h2>
                                <p class="harga"><?= formatRupiah($lain["harga"]) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="kaki">
        <p>&copy; <?= date("Y") ?> Pemrograman Web &middot; Informatika TSU</p>
    </footer>
</body>
</html>