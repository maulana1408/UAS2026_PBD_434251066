<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $edit = $request->filled('edit')
            ? $this->row("SELECT * FROM satuan WHERE idsatuan = ?", [$request->query('edit')])
            : null;
        $rows = $this->rows("SELECT * FROM satuan ORDER BY idsatuan");

        return view('satuan.index', ['title' => 'Data Satuan', 'edit' => $edit, 'rows' => $rows]);
    }

    public function store(Request $request)
    {
        return $this->run(fn () => DB::insert(
            "INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)",
            [trim((string) $request->input('nama_satuan')), $request->input('status')]
        ), 'Satuan berhasil ditambahkan.', 'satuan.index');
    }

    public function update(Request $request, $id)
    {
        return $this->run(fn () => DB::update(
            "UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?",
            [trim((string) $request->input('nama_satuan')), $request->input('status'), $id]
        ), 'Satuan berhasil diubah.', 'satuan.index');
    }

    public function destroy($id)
    {
        return $this->run(fn () => DB::delete("DELETE FROM satuan WHERE idsatuan = ?", [$id]),
            'Satuan berhasil dihapus.', 'satuan.index');
    }
}
