<?php
declare(strict_types=1);

// =====================================================================
// Fungsi dasar dari Pertemuan 7
// =====================================================================
function formatRupiah(int $angka): string
{
    return "Rp" . number_format($angka, 0, ',', '.');
}

function statusStok(int $stok): string
{
    return match (true) {
        $stok === 0 => "Habis",
        $stok <= 5 => "Menipis",
        default => "Tersedia",
    };
}

function kelasBadge(string $status): string
{
    return match ($status) {
        "Habis" => "badge badge--habis",
        "Menipis" => "badge badge--menipis",
        default => "badge badge--aman",
    };
}

function labelPromo(int $harga): string
{
    return $harga >= 100_000 ? "Gratis Ongkir" : "";
}

function hitungNilaiStok(array $produk): int
{
    $total = 0;
    foreach ($produk as $item) {
        $total += $item["harga"] * $item["stok"];
    }
    return $total;
}

function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// =====================================================================
// P10 (HO-5 & HO-6 + Coba Ubah): Fungsi baca data dari database MySQL
// =====================================================================
function ambilSemuaKategori(PDO $pdo): array
{
    // Poin 3: hitung jumlah produk per kategori memakai GROUP BY
    $sql = "SELECT k.id, k.nama, COUNT(p.id) AS jumlah_produk
            FROM kategori AS k
            LEFT JOIN produk AS p ON p.id_kategori = k.id
            GROUP BY k.id, k.nama
            ORDER BY k.nama";
    return $pdo->query($sql)->fetchAll();
}

function ambilProduk(PDO $pdo, string $kataKunci = "", string $kategori = "Semua", string $urut = "nama"): array
{
    $sql = "SELECT p.kode, p.nama, p.harga, p.stok, k.nama AS kategori
            FROM produk AS p
            JOIN kategori AS k ON k.id = p.id_kategori";

    $kondisi = [];
    $parameter = [];

    if ($kataKunci !== "") {
        $kondisi[] = "(p.nama LIKE :cari1 OR p.deskripsi LIKE :cari2)";
        $parameter["cari1"] = "%" . $kataKunci . "%";
        $parameter["cari2"] = "%" . $kataKunci . "%";
    }

    if ($kategori !== "Semua") {
        $kondisi[] = "k.nama = :kategori";
        $parameter["kategori"] = $kategori;
    }

    if (count($kondisi) > 0) {
        $sql .= " WHERE " . implode(" AND ", $kondisi);
    }

    // Daftar putih (whitelist) untuk ORDER BY
    $orderBy = match ($urut) {
        "termurah" => "p.harga ASC",
        "termahal" => "p.harga DESC",
        default    => "p.nama ASC",
    };

    $sql .= " ORDER BY {$orderBy}";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    return $stmt->fetchAll();
}

function ambilProdukByKode(PDO $pdo, string $kode): ?array
{
    $sql = "SELECT p.id, p.kode, p.nama, p.harga, p.stok, p.berat_gram, p.deskripsi,
                   k.nama AS kategori
            FROM produk AS p
            JOIN kategori AS k ON k.id = p.id_kategori
            WHERE p.kode = :kode";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["kode" => $kode]);
    $produk = $stmt->fetch();

    return $produk === false ? null : $produk;
}

function ambilProdukSerupa(PDO $pdo, string $kategori, string $kodeKecuali, int $batas = 3): array
{
    $sql = "SELECT p.kode, p.nama, p.harga, p.stok, k.nama AS kategori
            FROM produk AS p
            JOIN kategori AS k ON k.id = p.id_kategori
            WHERE k.nama = :kategori AND p.kode != :kode
            ORDER BY p.nama
            LIMIT :batas";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue("kategori", $kategori, PDO::PARAM_STR);
    $stmt->bindValue("kode", $kodeKecuali, PDO::PARAM_STR);
    $stmt->bindValue("batas", $batas, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

// =====================================================================
// P10 (HO-6): Validasi form pesanan memakai data produk dari database
// =====================================================================
function validasiPesanan(array $input, ?array $produk): array
{
    $kesalahan = [];

    // Nama: wajib, 3-50 karakter
    $panjangNama = mb_strlen($input["nama"]);
    if ($panjangNama === 0) {
        $kesalahan["nama"] = "Nama wajib diisi.";
    } elseif ($panjangNama < 3 || $panjangNama > 50) {
        $kesalahan["nama"] = "Nama harus 3-50 karakter.";
    }

    // WhatsApp: diawali 08 atau 628, total 10-15 digit
    $waValid = filter_var($input["whatsapp"], FILTER_VALIDATE_REGEXP, [
        "options" => ["regexp" => "/^(08|628)[0-9]{8,12}$/"],
    ]);
    if ($input["whatsapp"] === "") {
        $kesalahan["whatsapp"] = "Nomor WhatsApp wajib diisi.";
    } elseif ($waValid === false) {
        $kesalahan["whatsapp"] = "Gunakan format 08xxxxxxxxxx (angka saja).";
    }

    // Produk: harus ada di database dan stoknya tidak habis
    if ($produk === null) {
        $kesalahan["kode_produk"] = "Pilih produk dari daftar.";
    } elseif ($produk["stok"] === 0) {
        $kesalahan["kode_produk"] = "Maaf, stok produk ini habis.";
    }

    // Jumlah: bilangan bulat 1-20 dan tidak melebihi stok
    $jumlah = filter_var($input["jumlah"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 20],
    ]);
    if ($jumlah === false) {
        $kesalahan["jumlah"] = "Jumlah harus angka 1-20.";
    } elseif ($produk !== null && $produk["stok"] > 0 && $jumlah > $produk["stok"]) {
        $kesalahan["jumlah"] = "Jumlah melebihi stok (tersisa {$produk['stok']}).";
    }

    // Catatan: opsional, maksimal 200 karakter
    if (mb_strlen($input["catatan"]) > 200) {
        $kesalahan["catatan"] = "Catatan maksimal 200 karakter.";
    }

    return $kesalahan;
}

// =====================================================================
// HO-5 (P9): Penyimpanan sementara ke file JSON (diganti database di P11)
// =====================================================================
function bacaPesanan(string $file): array
{
    if (!file_exists($file)) {
        return [];
    }
    $isi = json_decode((string) file_get_contents($file), true);
    return is_array($isi) ? $isi : [];
}

function simpanPesanan(string $file, array $pesananBaru): void
{
    $semua = bacaPesanan($file);
    $semua[] = $pesananBaru;
    $json = json_encode($semua, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($file, $json, LOCK_EX);
}

function buatKodePesanan(int $nomorUrut): string
{
    return sprintf("PSN-%04d", $nomorUrut);
}


function ambilRingkasanKategori(PDO $pdo): array
{
    $sql = "SELECT k.nama AS kategori,
                   COUNT(p.id) AS jumlah_produk,
                   COALESCE(SUM(p.stok), 0) AS total_stok,
                   COALESCE(SUM(p.harga * p.stok), 0) AS total_nilai_stok
            FROM kategori AS k
            LEFT JOIN produk AS p ON p.id_kategori = k.id
            GROUP BY k.id, k.nama
            ORDER BY k.nama";

    return $pdo->query($sql)->fetchAll();
}