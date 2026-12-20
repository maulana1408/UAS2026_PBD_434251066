<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $edit = $request->filled('edit')
            ? $this->row("SELECT * FROM barang WHERE idbarang = ?", [$request->query('edit')])
            : null;
        $satuan = $this->rows("SELECT idsatuan, nama_satuan FROM satuan ORDER BY nama_satuan");
        $vendor = $this->rows("SELECT idvendor, nama_vendor, status FROM vendor ORDER BY nama_vendor");
        $rows   = $this->rows("SELECT idbarang, jenis, nama, nama_satuan, nama_vendor, harga, status
                               FROM v_barang ORDER BY nama_vendor, nama"); //v_barang adalah join satuan dan vendor

        return view('barang.index', [
            'title' => 'Data Barang', 'edit' => $edit, 'satuan' => $satuan, 'vendor' => $vendor, 'rows' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        return $this->run(fn () => DB::insert(
            "INSERT INTO barang (jenis, nama, idsatuan, idvendor, status, harga) VALUES (?, ?, ?, ?, ?, ?)",
            [$request->input('jenis'), trim((string) $request->input('nama')), $request->input('idsatuan'),
             $request->input('idvendor'), $request->input('status'), $request->input('harga')]
        ), 'Barang berhasil ditambahkan.', 'barang.index');
    }

    public function update(Request $request, $id)
    {
        return $this->run(fn () => DB::update(
            "UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, status = ?, harga = ? WHERE idbarang = ?",
            [$request->input('jenis'), trim((string) $request->input('nama')), $request->input('idsatuan'),
             $request->input('status'), $request->input('harga'), $id]
        ), 'Barang berhasil diubah.', 'barang.index');
    }

    public function destroy($id)
    {
        return $this->run(fn () => DB::delete("DELETE FROM barang WHERE idbarang = ?", [$id]),
            'Barang berhasil dihapus.', 'barang.index');
    }
}
