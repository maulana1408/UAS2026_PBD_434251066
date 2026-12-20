-- Minggu 8 (Index). Jalankan SEKALI di MySQL Workbench (database pbd_proyek).
-- Halaman "Index & Subquery" juga bisa membuat/menghapus kedua index ini lewat tombol.
USE pbd_proyek;

-- 1. Mempercepat pencarian barang berdasarkan nama
CREATE INDEX idx_barang_nama ON barang (nama);

-- 2. Mempercepat query fn_stok_barang(): WHERE idbarang = ? ORDER BY idkartu_stok DESC LIMIT 1
CREATE INDEX idx_kartu_stok_barang ON kartu_stok (idbarang, idkartu_stok);

-- Melihat index yang ada
SHOW INDEX FROM barang;
SHOW INDEX FROM kartu_stok;

-- Membandingkan rencana eksekusi (lihat kolom type, key, rows)
EXPLAIN SELECT idbarang, nama, harga FROM barang WHERE nama = 'Mie Instan Goreng';

-- Menghapus index (untuk membandingkan sebelum/sesudah)
-- DROP INDEX idx_barang_nama ON barang;
-- DROP INDEX idx_kartu_stok_barang ON kartu_stok;
