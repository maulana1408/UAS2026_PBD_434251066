<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {

        $edit = $request->filled('edit')
            ? $this->row("SELECT m.*, u.username
                          FROM margin_penjualan m
                          JOIN `user` u ON u.iduser = m.iduser
                          WHERE m.idmargin_penjualan = ?", [$request->query('edit')])
            : null;
        $rows = $this->rows("SELECT idmargin_penjualan, persen, status, username, created_at, updated_at
                             FROM v_margin_penjualan ORDER BY idmargin_penjualan");

        return view('margin_penjualan.index', [
            'title' => 'Data Margin Penjualan', 'edit' => $edit, 'rows' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        $iduser = session('user_id');
        //pakai db::transaction supaya hanya satu margin yang aktif: saat margin baru aktif, yang lama di-set 0
        return $this->run(function () use ($request, $iduser) {
            DB::transaction(function () use ($request, $iduser) {
                if ((string) $request->input('status') === '1') {
                    DB::update("UPDATE margin_penjualan SET status = 0 WHERE status = 1");
                }
                DB::insert("INSERT INTO margin_penjualan (persen, status, iduser) VALUES (?, ?, ?)",
                    [$request->input('persen'), $request->input('status'), $iduser]);
            });
        }, 'Margin berhasil ditambahkan.', 'margin_penjualan.index');
    }

    public function update(Request $request, $id)
    {
        return $this->run(function () use ($request, $id) {
            DB::transaction(function () use ($request, $id) {
                if ((string) $request->input('status') === '1') {
                    DB::update("UPDATE margin_penjualan SET status = 0
                                WHERE status = 1 AND idmargin_penjualan <> ?", [$id]);
                }
                DB::update("UPDATE margin_penjualan SET persen = ?, status = ? WHERE idmargin_penjualan = ?",
                    [$request->input('persen'), $request->input('status'), $id]);
            });
        }, 'Margin berhasil diubah.', 'margin_penjualan.index');
    }

    public function destroy($id)
    {
        return $this->run(fn () => DB::delete("DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?", [$id]),
            'Margin berhasil dihapus.', 'margin_penjualan.index');
    }
}
