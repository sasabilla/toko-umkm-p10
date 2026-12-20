<?php
// includes/header.php - bagian atas yang sama di setiap halaman
// Siapkan di halaman pemanggil SEBELUM include:
//   $judulHalaman : judul di tab browser
//   $menuAktif    : kunci menu yang disorot: katalog, pesan, produk, pesanan
//   $akar         : "" untuk halaman di akar, "../" untuk halaman di admin/

$akar = $akar ?? "";
$menuAktif = $menuAktif ?? "";

$daftarMenu = [
    "katalog" => ["Katalog", "index.php"],
    "pesan"   => ["Pesan", "pesan.php"],
    "produk"  => ["Admin: Produk", "admin/index.php"],
    "pesanan" => ["Admin: Pesanan", "admin/pesanan.php"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?> - <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="<?= $akar ?>style.css">
</head>
<body>
<header class="kepala">
    <h1><a href="<?= $akar ?>index.php"><?= e($namaToko) ?></a></h1>
    <nav class="menu">
        <?php foreach ($daftarMenu as $kunci => [$label, $tautan]): ?>
            <a href="<?= $akar . $tautan ?>" class="<?= $kunci === $menuAktif ? "aktif" : "" ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>