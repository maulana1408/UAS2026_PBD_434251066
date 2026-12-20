<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    private const HOME = [
        'admin'  => '/barang',
        'kasir'  => '/penjualan',
        'gudang' => '/pengadaan',
    ];

    public function showLogin(Request $request)
    {
        if ($request->session()->has('user_id')) {
            return redirect(self::HOME[$request->session()->get('role')] ?? '/');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = DB::selectOne(
            'SELECT u.iduser, u.username, r.nama_role
               FROM `user` u
               JOIN role r ON r.idrole = u.idrole
              WHERE u.username = ? AND u.password = SHA2(?, 256)',
            [$data['username'], $data['password']]
        );

        if (!$user) {
            return back()->withInput($request->only('username'))
                         ->withErrors(['username' => 'Username atau password salah.']);
        }

        //roleKey() mengubah nama_role dari DB menjadi kunci admin, kasir, atau gudang, caranya adalah dengan mencari kata kunci di namanya
        $role = $this->roleKey($user->nama_role);
        if ($role === null) {
            return back()->withInput($request->only('username'))
                         ->withErrors(['username' => 'Role akun ini tidak dikenali (harus Administrator, Kasir, atau Staf Gudang).']);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'user_id'   => $user->iduser,
            'username'  => $user->username,
            'role'      => $role,            // admin | kasir | gudang
            'role_name' => $user->nama_role, // nama asli dari tabel role
        ]);

        return redirect(self::HOME[$role]);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    private function roleKey(string $namaRole): ?string
    {
        $n = strtolower($namaRole);
        if (str_contains($n, 'admin'))  return 'admin';
        if (str_contains($n, 'kasir'))  return 'kasir';
        if (str_contains($n, 'gudang')) return 'gudang';
        return null;
    }
}
