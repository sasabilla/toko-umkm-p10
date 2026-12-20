<?php
declare(strict_types=1);

// includes/init.php - "pintu masuk" yang dipanggil setiap halaman
// Cukup satu baris di setiap halaman:
//   require __DIR__ . "/includes/init.php";     (halaman di akar)
//   require __DIR__ . "/../includes/init.php";  (halaman di admin/)

require __DIR__ . "/config.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";