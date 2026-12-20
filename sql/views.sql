-- Jalankan di MySQL Workbench (database pbd_proyek). Aman dijalankan berulang (CREATE OR REPLACE).
USE pbd_proyek;

-- 1. View JOIN: user + nama role (dipakai halaman User)
CREATE OR REPLACE VIEW v_user_role AS
SELECT u.iduser, u.username, u.idrole, r.nama_role
FROM `user` u
JOIN role r ON r.idrole = u.idrole;

-- 2. View JOIN: barang + nama satuan + vendor (dipakai halaman Barang)
CREATE OR REPLACE VIEW v_barang AS
SELECT b.idbarang, b.jenis, b.nama, b.idsatuan, s.nama_satuan, b.idvendor, v.nama_vendor, b.harga, b.status
FROM barang b
JOIN satuan s ON s.idsatuan = b.idsatuan
JOIN vendor v ON v.idvendor = b.idvendor;

-- 3. View JOIN: margin penjualan + username pembuat (dipakai halaman Margin Penjualan)
CREATE OR REPLACE VIEW v_margin_penjualan AS
SELECT m.idmargin_penjualan, m.persen, m.status, m.iduser, u.username,
       m.created_at, m.updated_at
FROM margin_penjualan m
JOIN `user` u ON u.iduser = m.iduser;

--- 4. View: hanya vendor aktif
CREATE OR REPLACE VIEW v_vendor_aktif AS
SELECT idvendor, nama_vendor, badan_hukum, status
FROM vendor
WHERE status = 'A';

-- 5. View: hanya barang aktif
CREATE OR REPLACE VIEW v_barang_aktif AS
SELECT idbarang, jenis, nama, idsatuan, idvendor, status, harga
FROM barang
WHERE status = 1;

-- 6. View agregat (complex view, tidak bisa di-DML): ringkasan barang per satuan
CREATE OR REPLACE VIEW v_ringkasan_satuan AS
SELECT s.idsatuan, s.nama_satuan,
       COUNT(b.idbarang) AS jumlah_barang,
       ROUND(AVG(b.harga), 0) AS rata_rata_harga
FROM satuan s
LEFT JOIN barang b ON b.idsatuan = s.idsatuan
GROUP BY s.idsatuan, s.nama_satuan;
