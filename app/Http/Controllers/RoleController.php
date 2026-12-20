<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $edit = $request->filled('edit')
            ? $this->row("SELECT * FROM role WHERE idrole = ?", [$request->query('edit')])
            : null;
        $rows = $this->rows("SELECT * FROM role ORDER BY idrole");

        return view('role.index', ['title' => 'Data Role', 'edit' => $edit, 'rows' => $rows]);
    }

    public function store(Request $request)
    {
        return $this->run(fn () => DB::insert(
            "INSERT INTO role (nama_role) VALUES (?)",
            [trim((string) $request->input('nama_role'))]
        ), 'Role berhasil ditambahkan.', 'role.index');
    }

    public function update(Request $request, $id)
    {
        return $this->run(fn () => DB::update(
            "UPDATE role SET nama_role = ? WHERE idrole = ?",
            [trim((string) $request->input('nama_role')), $id]
        ), 'Role berhasil diubah.', 'role.index');
    }

    public function destroy($id)
    {
        return $this->run(fn () => DB::delete("DELETE FROM role WHERE idrole = ?", [$id]),
            'Role berhasil dihapus.', 'role.index');
    }
}
