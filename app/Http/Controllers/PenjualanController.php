<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class PenjualanController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $sel   = (int) $request->query('id', 0);
        $users = $this->rows("SELECT iduser, username FROM `user` ORDER BY iduser");
        $barang = $this->rows("SELECT idbarang, nama, fn_stok_barang(idbarang) AS stok, fn_harga_jual(idbarang) AS harga_jual
                               FROM barang WHERE status = 1 ORDER BY nama");
        $rows = $this->rows("SELECT * FROM v_penjualan ORDER BY idpenjualan DESC");

        $detail = []; //tampil detail kalau ?id= dipilih
        if ($sel) {
            $detail = $this->rows(
                "SELECT d.iddetail_penjualan AS id, b.nama, d.harga_satuan, d.jumlah, d.subtotal
                 FROM detail_penjualan d JOIN barang b ON b.idbarang = d.idbarang
                 WHERE d.penjualan_idpenjualan = ? ORDER BY d.iddetail_penjualan", [$sel]);
        }

        return view('penjualan.index', [
            'title' => 'Penjualan', 'addLabel' => '+ Penjualan Baru',
            'sel' => $sel, 'users' => $users, 'barang' => $barang, 'rows' => $rows, 'detail' => $detail,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $m = $this->row("SELECT idmargin_penjualan FROM margin_penjualan WHERE status = 1
                             ORDER BY idmargin_penjualan DESC LIMIT 1")['idmargin_penjualan'] ?? null;
            if (!$m) {
                throw new RuntimeException('Belum ada margin penjualan yang aktif. Isi dulu di halaman Margin Penjualan.');
            }
            DB::insert("INSERT INTO penjualan (created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
                        VALUES (NOW(), 0, 0, 0, ?, ?)", [session('user_id'), $m]);
            $id = (int) DB::getPdo()->lastInsertId();

            return redirect()->route('penjualan.index', ['id' => $id])->with('ok', "Penjualan #$id berhasil dibuat.");
        } catch (Throwable $e) {
            return redirect()->route('penjualan.index')->with('err', $this->dbError($e));
        }
    }

    public function item(Request $request) //tambah barang
    {
        $id = (int) $request->input('idpenjualan');
        return $this->run(fn () => DB::statement(
            "CALL sp_tambah_detail_penjualan(?, ?, ?)",
            [$id, (int) $request->input('idbarang'), (int) $request->input('jumlah')]
        ), 'Item berhasil ditambahkan.', 'penjualan.index', ['id' => $id]);
    }
}
