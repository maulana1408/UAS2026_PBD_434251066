<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class PenerimaanController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $idp   = (int) $request->query('idpengadaan', 0);
        $users = $this->rows("SELECT iduser, username FROM `user` ORDER BY iduser");

        $menunggu = $this->rows(
            "SELECT p.idpengadaan, p.`timestamp` AS tanggal, v.nama_vendor, p.total_nilai
             FROM pengadaan p JOIN vendor v ON v.idvendor = p.vendor_idvendor
             WHERE NOT EXISTS (SELECT 1 FROM penerimaan r WHERE r.idpengadaan = p.idpengadaan)
               AND EXISTS (SELECT 1 FROM detail_pengadaan d WHERE d.idpengadaan = p.idpengadaan)
             ORDER BY p.idpengadaan");

        $item = [];
        if ($idp) {
            $item = $this->rows(
                "SELECT d.iddetail_pengadaan, b.nama, d.jumlah, d.harga_satuan, fn_stok_barang(d.idbarang) AS stok_sekarang
                 FROM detail_pengadaan d JOIN barang b ON b.idbarang = d.idbarang WHERE d.idpengadaan = ?", [$idp]);
        }

        $riwayat = $this->rows(
            "SELECT r.idpenerimaan, r.created_at AS tanggal, r.idpengadaan, u.username,
                    (SELECT COUNT(*) FROM detail_penerimaan d WHERE d.idpenerimaan = r.idpenerimaan) AS jenis_barang,
                    (SELECT IFNULL(SUM(d.sub_total_terima), 0) FROM detail_penerimaan d WHERE d.idpenerimaan = r.idpenerimaan) AS nilai
             FROM penerimaan r JOIN `user` u ON u.iduser = r.iduser
             ORDER BY r.idpenerimaan DESC");

        return view('penerimaan.index', [
            'title' => 'Penerimaan', 'noAdd' => true,
            'idp' => $idp, 'users' => $users, 'menunggu' => $menunggu, 'item' => $item, 'riwayat' => $riwayat,
        ]);
    }

    public function store(Request $request)
    {
        $idp = (int) $request->input('idpengadaan', 0);
        try {
            DB::beginTransaction();
            try {
                if (!$this->row("SELECT idpengadaan FROM pengadaan WHERE idpengadaan = ? FOR UPDATE", [$idp])) { //locking agar tidak ada penerimaan ganda
                    throw new RuntimeException('Pengadaan tidak ditemukan.');
                }

                $sudah = $this->row("SELECT COUNT(*) AS n FROM penerimaan WHERE idpengadaan = ?", [$idp])['n'];
                if ($sudah > 0) {
                    throw new RuntimeException('Pengadaan ini sudah pernah diterima.');
                }

                DB::insert("INSERT INTO penerimaan (created_at, status, idpengadaan, iduser) VALUES (NOW(), '1', ?, ?)",
                    [$idp, $request->input('iduser')]);
                $idr = (int) DB::getPdo()->lastInsertId();

                $terima = (array) $request->input('terima', []);
                $n = 0;
                $detail = $this->rows("SELECT iddetail_pengadaan, idbarang, harga_satuan, jumlah
                                       FROM detail_pengadaan WHERE idpengadaan = ?", [$idp]);
                foreach ($detail as $d) {
                    $qty = (int) ($terima[$d['iddetail_pengadaan']] ?? 0);
                    if ($qty < 0 || $qty > $d['jumlah']) {
                        throw new RuntimeException('Jumlah diterima harus antara 0 dan jumlah yang dipesan.');
                    }
                    if ($qty === 0) {
                        continue;
                    }
                    // trigger di database jalan di sini untk update kartu stok
                    DB::insert("INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                                VALUES (?, ?, ?, ?, ?)",
                        [$idr, $d['idbarang'], $qty, $d['harga_satuan'], $qty * $d['harga_satuan']]);
                    $n++;
                }
                if ($n === 0) {
                    throw new RuntimeException('Minimal satu barang harus diterima.');
                }
                DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                throw $e;
            }

            return redirect()->route('kartu_stok.index')->with('ok', "Penerimaan #$idr berhasil disimpan.");
        } catch (Throwable $e) {
            return redirect()->route('penerimaan.index', ['idpengadaan' => $idp])
                ->with('err', 'Gagal: ' . $this->dbError($e));
        }
    }
}
