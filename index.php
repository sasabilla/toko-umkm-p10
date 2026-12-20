<?php
declare(strict_types=1);

require __DIR__ . "/includes/init.php";

// 1. Tangkap parameter GET
$kataKunci = trim((string) filter_input(INPUT_GET, "q"));
$kategoriDipilih = (string) filter_input(INPUT_GET, "kategori");

// 2. Daftar putih kategori dari database
$daftarKategori = array_merge(["Semua"], array_column(ambilSemuaKategori($pdo), "nama"));
if (!in_array($kategoriDipilih, $daftarKategori, true)) {
    $kategoriDipilih = "Semua";
}

// 3. Baca produk
$produkTampil = ambilProduk($pdo, $kataKunci, $kategoriDipilih);

// 4. Tampilan: header bersama
$judulHalaman = "Katalog";
$menuAktif = "katalog";
require __DIR__ . "/includes/header.php";
?>
<main class="wadah">
    <form action="index.php" method="get" class="cari">
        <input type="search" name="q" placeholder="Cari produk..." value="<?= e($kataKunci) ?>">
        <select name="kategori">
            <?php foreach ($daftarKategori as $kategori): ?>
                <option value="<?= e($kategori) ?>" <?= $kategori === $kategoriDipilih ? "selected" : "" ?>>
                    <?= e($kategori) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Cari</button>
    </form>

    <p class="info"><?= count($produkTampil) ?> produk ditemukan.</p>

    <section class="grid">
        <?php if (count($produkTampil) === 0): ?>
            <p class="kosong">Produk tidak ditemukan.</p>
        <?php endif; ?>
        <?php foreach ($produkTampil as $produk): ?>
            <?php $status = statusStok($produk["stok"]); ?>
            <article class="kartu">
                <span class="<?= kelasBadge($status) ?>"><?= $status ?></span>
                <h2>
                    <a href="produk.php?kode=<?= urlencode($produk["kode"]) ?>"><?= e($produk["nama"]) ?></a>
                </h2>
                <p class="kategori"><?= e($produk["kategori"]) ?> · <?= e($produk["kode"]) ?></p>
                <p class="harga"><?= formatRupiah($produk["harga"]) ?></p>
                <?php if ($produk["stok"] > 0): ?>
                    <a class="tombol" href="pesan.php?produk=<?= urlencode($produk["kode"]) ?>">Pesan</a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>