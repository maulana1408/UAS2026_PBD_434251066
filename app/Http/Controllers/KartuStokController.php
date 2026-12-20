<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;

class KartuStokController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $f = (int) $request->query('barang', 0);

        $barang = $this->rows("SELECT idbarang, nama, fn_stok_barang(idbarang) AS stok FROM barang ORDER BY idbarang");

        $sql = "SELECT id, waktu, barang, transaksi, no_transaksi, masuk, keluar, stok FROM v_kartu_stok"
             . ($f ? " WHERE idbarang = ?" : '') . " ORDER BY id DESC LIMIT 100";
        $log = $this->rows($sql, $f ? [$f] : []);

        return view('kartu_stok.index', ['title' => 'Kartu Stok', 'noAdd' => true, 'f' => $f, 'barang' => $barang, 'log' => $log]);
    }
}
