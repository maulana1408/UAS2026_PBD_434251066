<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $edit = $request->filled('edit')
            ? $this->row("SELECT iduser, username, idrole FROM `user` WHERE iduser = ?", [$request->query('edit')])
            : null;
        $roles = $this->rows("SELECT idrole, nama_role FROM role ORDER BY nama_role");
        $rows  = $this->rows("SELECT iduser, username, nama_role FROM v_user_role ORDER BY iduser");

        return view('user.index', ['title' => 'Data User', 'edit' => $edit, 'roles' => $roles, 'rows' => $rows]);
    }

    public function store(Request $request)
    {
        // password disimpan sebagai SHA2-256, sama seperti di laporan DML
        return $this->run(fn () => DB::insert(
            "INSERT INTO `user` (username, password, idrole) VALUES (?, SHA2(?, 256), ?)",
            [trim((string) $request->input('username')), $request->input('password'), $request->input('idrole')]
        ), 'User berhasil ditambahkan.', 'user.index');
    }

    public function update(Request $request, $id)
    {
        return $this->run(function () use ($request, $id) {
            if ($request->filled('password')) {
                DB::update(
                    "UPDATE `user` SET username = ?, password = SHA2(?, 256), idrole = ? WHERE iduser = ?",
                    [trim((string) $request->input('username')), $request->input('password'), $request->input('idrole'), $id]
                );
            } else { //kalo password kosong berarti tidak diubah
                DB::update(
                    "UPDATE `user` SET username = ?, idrole = ? WHERE iduser = ?",
                    [trim((string) $request->input('username')), $request->input('idrole'), $id]
                );
            }
        }, 'User berhasil diubah.', 'user.index');
    }

    public function destroy($id)
    {
        return $this->run(fn () => DB::delete("DELETE FROM `user` WHERE iduser = ?", [$id]),
            'User berhasil dihapus.', 'user.index');
    }
}
