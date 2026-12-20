USE pbd_proyek;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE kartu_stok;
TRUNCATE TABLE detail_penerimaan;
TRUNCATE TABLE penerimaan;
TRUNCATE TABLE detail_penjualan;
TRUNCATE TABLE penjualan;
TRUNCATE TABLE detail_pengadaan;
TRUNCATE TABLE pengadaan;
TRUNCATE TABLE detail_retur;
TRUNCATE TABLE retur;
TRUNCATE TABLE barang;
TRUNCATE TABLE vendor;
SET FOREIGN_KEY_CHECKS = 1;

SELECT COUNT(*) INTO @ada
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'barang' AND COLUMN_NAME = 'idvendor';

SELECT COLUMN_TYPE INTO @tipe
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'vendor' AND COLUMN_NAME = 'idvendor';

SET @ddl = IF(@ada = 0,
  CONCAT('ALTER TABLE barang ADD COLUMN idvendor ', @tipe,
         ' NOT NULL AFTER idsatuan, ADD CONSTRAINT fk_barang_vendor FOREIGN KEY (idvendor) REFERENCES vendor (idvendor)'),
  'SELECT ''kolom barang.idvendor sudah ada''');
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

CREATE OR REPLACE VIEW v_barang AS
SELECT b.idbarang, b.jenis, b.nama, b.idsatuan, s.nama_satuan, b.idvendor, v.nama_vendor, b.harga, b.status
FROM barang b
JOIN satuan s ON s.idsatuan = b.idsatuan
JOIN vendor v ON v.idvendor = b.idvendor;

CREATE OR REPLACE VIEW v_barang_aktif AS
SELECT idbarang, jenis, nama, idsatuan, idvendor, status, harga
FROM barang
WHERE status = 1

INSERT INTO vendor (nama_vendor, badan_hukum, status)
SELECT t.n, 'Y', 'A'
FROM (SELECT 'PT Indofood Sukses Makmur' AS n
      UNION ALL SELECT 'PT Unilever Indonesia'
      UNION ALL SELECT 'PT Mayora Indah'
      UNION ALL SELECT 'PT Wings Surya') t
WHERE NOT EXISTS (SELECT 1 FROM vendor v WHERE v.nama_vendor = t.n);

INSERT INTO satuan (nama_satuan, status)
SELECT t.n, 1
FROM (SELECT 'Pcs' AS n UNION ALL SELECT 'Pack' UNION ALL SELECT 'Botol') t
WHERE NOT EXISTS (SELECT 1 FROM satuan s WHERE s.nama_satuan = t.n);

INSERT INTO barang (jenis, nama, idsatuan, idvendor, status, harga)
SELECT t.jenis, t.nama, s.idsatuan, v.idvendor, 1, t.harga
FROM (
  SELECT 'M' AS jenis, 'Indomie Goreng' AS nama,          'PT Indofood Sukses Makmur' AS vendor, 'Pcs'   AS satuan,  3100 AS harga
  UNION ALL SELECT 'M', 'Pop Mie Ayam',                    'PT Indofood Sukses Makmur', 'Pcs',    6500
  UNION ALL SELECT 'M', 'Bimoli Minyak Goreng 1L',         'PT Indofood Sukses Makmur', 'Pcs',   19000
  UNION ALL SELECT 'M', 'Bango Kecap Manis 275ml',         'PT Unilever Indonesia',     'Botol', 13500
  UNION ALL SELECT 'M', 'Royco Kaldu Ayam 100g',           'PT Unilever Indonesia',     'Pack',   6000
  UNION ALL SELECT 'N', 'Rinso Detergen 800g',             'PT Unilever Indonesia',     'Pack',  24000
  UNION ALL SELECT 'M', 'Kopiko 78C 240ml',                'PT Mayora Indah',           'Botol',  7000
  UNION ALL SELECT 'M', 'Roma Malkist Crackers',           'PT Mayora Indah',           'Pack',   9000
  UNION ALL SELECT 'M', 'Le Minerale 600ml',               'PT Mayora Indah',           'Botol',  3500
  UNION ALL SELECT 'M', 'Mie Sedaap Goreng',               'PT Wings Surya',            'Pcs',    3000
  UNION ALL SELECT 'M', 'Floridina Orange 360ml',          'PT Wings Surya',            'Botol',  4500
  UNION ALL SELECT 'N', 'So Klin Pewangi 800ml',           'PT Wings Surya',            'Pack',  17000
) t
JOIN vendor v ON v.nama_vendor = t.vendor
JOIN satuan s ON s.nama_satuan = t.satuan;

SELECT idbarang, nama, nama_vendor, nama_satuan, harga FROM v_barang ORDER BY nama_vendor, nama;
