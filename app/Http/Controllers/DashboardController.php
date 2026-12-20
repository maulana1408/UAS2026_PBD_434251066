<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DashboardController extends Controller
{
    use DbHelpers;

    public function index()
    {
        $role = session('role');
        $isAdmin = $role === 'admin';

        $stat = [
            'total_stok'      => (int) ($this->row("SELECT COALESCE(SUM(stock),0) AS n FROM v_stok_terkini")['n'] ?? 0),
            'jenis_barang'    => (int) ($this->row("SELECT COUNT(*) AS n FROM barang WHERE status = 1")['n'] ?? 0),
            'vendor'          => (int) ($this->row("SELECT COUNT(*) AS n FROM vendor WHERE status = 'A'")['n'] ?? 0),
            'trx_penjualan'   => (int) ($this->row("SELECT COUNT(*) AS n FROM penjualan")['n'] ?? 0),
            'pendapatan'      => (float) ($this->row("SELECT COALESCE(SUM(total_nilai),0) AS n FROM penjualan")['n'] ?? 0),
            'pendapatan_hari' => (float) ($this->row("SELECT COALESCE(SUM(total_nilai),0) AS n FROM penjualan WHERE DATE(created_at) = CURDATE()")['n'] ?? 0),
            'pengadaan'       => (int) ($this->row("SELECT COUNT(*) AS n FROM pengadaan")['n'] ?? 0),
            'penerimaan'      => (int) ($this->row("SELECT COUNT(*) AS n FROM penerimaan")['n'] ?? 0),
        ];

        $stokMenipis = $this->rows("SELECT idbarang, nama, stock
                                    FROM v_stok_terkini
                                    WHERE stock <= 10
                                    ORDER BY stock ASC LIMIT 5");

        $terlaris = $this->rows("SELECT b.nama, SUM(d.jumlah) AS terjual, SUM(d.subtotal) AS omzet
                                 FROM detail_penjualan d
                                 JOIN barang b ON b.idbarang = d.idbarang
                                 GROUP BY b.idbarang, b.nama
                                 ORDER BY terjual DESC LIMIT 5");

        $penjualanTerakhir = $this->rows("SELECT idpenjualan, tanggal AS created_at, username, total_nilai
                                          FROM v_penjualan
                                          ORDER BY idpenjualan DESC LIMIT 5");

        $views = [];
        if ($isAdmin) {
            $daftar = $this->rows("SELECT TABLE_NAME AS nama, IS_UPDATABLE AS updatable
                                   FROM information_schema.VIEWS
                                   WHERE TABLE_SCHEMA = DATABASE()
                                   ORDER BY TABLE_NAME");

            foreach ($daftar as $v) {
                $name = $v['nama']; // nama berasal dari information_schema, bukan input user
                $def = '';
                try {
                    $def = $this->row("SHOW CREATE VIEW `$name`")['Create View'] ?? '';
                } catch (Throwable $e) {
                }
                $views[] = [
                    'nama' => $name,
                    'updatable' => $v['updatable'],
                    'def' => $def,
                    'data' => $this->rows("SELECT * FROM `$name` LIMIT 20"),
                ];
            }
        }

        return view('dashboard', [
            'title' => 'Dashboard',
            'noAdd' => true,
            'stat' => $stat,
            'stokMenipis' => $stokMenipis,
            'terlaris' => $terlaris,
            'penjualanTerakhir' => $penjualanTerakhir,
            'views' => $views,
            'isAdmin' => $isAdmin,
        ]);
    }
}
