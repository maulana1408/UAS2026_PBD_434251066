-- Minggu 9 (Function & Stored Procedure) dan Minggu 10 (Trigger)
-- Jalankan di MySQL Workbench (database pbd_proyek). Aman dijalankan berulang (DROP ... IF EXISTS).
-- Urutan: function -> procedure -> trigger (procedure & trigger memanggil function).
USE pbd_proyek;

DROP FUNCTION IF EXISTS fn_stok_barang;
DROP FUNCTION IF EXISTS fn_harga_jual;
DROP PROCEDURE IF EXISTS sp_hitung_total_pengadaan;
DROP PROCEDURE IF EXISTS sp_tambah_detail_penjualan;
DROP TRIGGER IF EXISTS trg_detail_penerimaan_ai;
DROP TRIGGER IF EXISTS trg_detail_penjualan_ai;

DELIMITER $$

-- Function 1: stok terakhir sebuah barang (diambil dari kartu_stok)
CREATE FUNCTION fn_stok_barang(p_idbarang INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_stok INT DEFAULT 0;

    SELECT stock INTO v_stok
    FROM kartu_stok
    WHERE idbarang = p_idbarang
    ORDER BY idkartu_stok DESC
    LIMIT 1;

    RETURN IFNULL(v_stok, 0);
END$$

-- Function 2: harga jual = harga barang + margin penjualan aktif
CREATE FUNCTION fn_harga_jual(p_idbarang INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_harga  INT    DEFAULT 0;
    DECLARE v_persen DOUBLE DEFAULT 0;

    SELECT harga INTO v_harga FROM barang WHERE idbarang = p_idbarang;

    SELECT persen INTO v_persen
    FROM margin_penjualan
    WHERE status = 1
    ORDER BY idmargin_penjualan DESC
    LIMIT 1;

    RETURN ROUND(IFNULL(v_harga, 0) + IFNULL(v_harga, 0) * IFNULL(v_persen, 0) / 100);
END$$

-- Procedure 1: hitung ulang subtotal, PPN, dan total pada pengadaan
CREATE PROCEDURE sp_hitung_total_pengadaan(IN p_idpengadaan BIGINT)
BEGIN
    DECLARE v_tarif_ppn DOUBLE DEFAULT 0.11;
    DECLARE v_subtotal  INT    DEFAULT 0;
    DECLARE v_ppn       INT    DEFAULT 0;

    IF NOT EXISTS (SELECT 1 FROM pengadaan WHERE idpengadaan = p_idpengadaan) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pengadaan tidak ditemukan';
    END IF;

    SELECT IFNULL(SUM(sub_total), 0) INTO v_subtotal
    FROM detail_pengadaan
    WHERE idpengadaan = p_idpengadaan;

    SET v_ppn = ROUND(v_subtotal * v_tarif_ppn);

    UPDATE pengadaan
    SET subtotal_nilai = v_subtotal,
        ppn            = v_ppn,
        total_nilai    = v_subtotal + v_ppn
    WHERE idpengadaan = p_idpengadaan;
END$$

-- Procedure 2: tambah item penjualan (validasi, cek stok, harga otomatis, update total)
CREATE PROCEDURE sp_tambah_detail_penjualan(
    IN p_idpenjualan INT,
    IN p_idbarang    INT,
    IN p_jumlah      INT
)
BEGIN
    DECLARE v_tarif_ppn DOUBLE DEFAULT 0.11;
    DECLARE v_harga     INT;
    DECLARE v_subtotal  INT;
    DECLARE v_ppn       INT;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah harus lebih dari 0';
    END IF;

    IF NOT EXISTS (SELECT 1 FROM penjualan WHERE idpenjualan = p_idpenjualan) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Penjualan tidak ditemukan';
    END IF;

    IF NOT EXISTS (SELECT 1 FROM barang WHERE idbarang = p_idbarang) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Barang tidak ditemukan';
    END IF;

    IF fn_stok_barang(p_idbarang) < p_jumlah THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok barang tidak mencukupi';
    END IF;

    SET v_harga = fn_harga_jual(p_idbarang);

    START TRANSACTION;

    -- trigger trg_detail_penjualan_ai otomatis mencatat stok keluar di kartu_stok
    INSERT INTO detail_penjualan (harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
    VALUES (v_harga, p_jumlah, v_harga * p_jumlah, p_idpenjualan, p_idbarang);

    SELECT IFNULL(SUM(subtotal), 0) INTO v_subtotal
    FROM detail_penjualan
    WHERE penjualan_idpenjualan = p_idpenjualan;

    SET v_ppn = ROUND(v_subtotal * v_tarif_ppn);

    UPDATE penjualan
    SET subtotal_nilai = v_subtotal,
        ppn            = v_ppn,
        total_nilai    = v_subtotal + v_ppn
    WHERE idpenjualan = p_idpenjualan;

    COMMIT;
END$$

-- Trigger 1: barang diterima -> stok masuk dicatat di kartu_stok
CREATE TRIGGER trg_detail_penerimaan_ai
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    DECLARE v_stok_lama INT;

    SET v_stok_lama = fn_stok_barang(NEW.barang_idbarang);

    INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    VALUES ('P', NEW.jumlah_terima, 0, v_stok_lama + NEW.jumlah_terima,
            NOW(), NEW.idpenerimaan, NEW.barang_idbarang);
END$$

-- Trigger 2: barang terjual -> stok keluar dicatat di kartu_stok
CREATE TRIGGER trg_detail_penjualan_ai
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_stok_lama INT;

    SET v_stok_lama = fn_stok_barang(NEW.idbarang);

    IF v_stok_lama < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok barang tidak mencukupi';
    END IF;

    INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    VALUES ('J', 0, NEW.jumlah, v_stok_lama - NEW.jumlah,
            NOW(), NEW.penjualan_idpenjualan, NEW.idbarang);
END$$

DELIMITER ;
