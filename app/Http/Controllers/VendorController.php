<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        // "?" = placeholder nilai (binding) -> aman dari SQL injection
        $edit = $request->filled('edit')
            ? $this->row("SELECT * FROM vendor WHERE idvendor = ?", [$request->query('edit')])
            : null;
        $rows = $this->rows("SELECT * FROM vendor ORDER BY idvendor");

        return view('vendor.index', ['title' => 'Data Vendor', 'edit' => $edit, 'rows' => $rows]);
    }

    public function store(Request $request)
    {
        return $this->run(fn () => DB::insert(
            "INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES (?, ?, ?)",
            [trim((string) $request->input('nama_vendor')), $request->input('badan_hukum'), $request->input('status')]
        ), 'Vendor berhasil ditambahkan.', 'vendor.index');
    }

    public function update(Request $request, $id)
    {
        return $this->run(fn () => DB::update(
            "UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?",
            [trim((string) $request->input('nama_vendor')), $request->input('badan_hukum'), $request->input('status'), $id]
        ), 'Vendor berhasil diubah.', 'vendor.index');
    }

    public function destroy($id)
    {
        return $this->run(fn () => DB::delete("DELETE FROM vendor WHERE idvendor = ?", [$id]),
            'Vendor berhasil dihapus.', 'vendor.index');
    }
}
