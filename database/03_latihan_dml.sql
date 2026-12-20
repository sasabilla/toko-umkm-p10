-- 6. Menghitung per kategori dengan GROUP BY
SELECT k.nama AS kategori, COUNT(p.id) AS jumlah_produk, SUM(p.stok) AS total_stok
FROM kategori AS k
LEFT JOIN produk AS p ON p.id_kategori = k.id
GROUP BY k.id, k.nama;
-- 7. Pesanan lengkap dengan nama produk dan total (dihitung, tidak disimpan)
SELECT ps.kode, ps.nama AS pemesan, pr.nama AS produk, ps.jumlah,
ps.harga_satuan, ps.jumlah * ps.harga_satuan AS total
FROM pesanan AS ps
JOIN produk AS pr ON pr.id = ps.id_produk
ORDER BY ps.waktu DESC;
