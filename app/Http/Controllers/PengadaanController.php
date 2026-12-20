<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DbHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class PengadaanController extends Controller
{
    use DbHelpers;

    public function index(Request $request)
    {
        $sel    = (int) $request->query('id', 0);
        $vendor = $this->rows("SELECT idvendor, nama_vendor FROM v_vendor_aktif ORDER BY nama_vendor");
        $barang = $this->rows("SELECT idbarang, nama, harga, idvendor FROM v_barang_aktif ORDER BY nama");
        $rows = $this->rows("SELECT * FROM v_pengadaan ORDER BY idpengadaan DESC");

        $detail = [];
        if ($sel) {
            $detail = $this->rows(
                "SELECT d.iddetail_pengadaan AS id, b.nama, d.harga_satuan, d.jumlah, d.sub_total
                 FROM detail_pengadaan d JOIN barang b ON b.idbarang = d.idbarang
                 WHERE d.idpengadaan = ? ORDER BY d.iddetail_pengadaan", [$sel]);
        }

        return view('pengadaan.index', [
            'title' => 'Pengadaan', 'addLabel' => '+ Pengadaan Baru',
            'sel' => $sel, 'vendor' => $vendor, 'barang' => $barang,
            'rows' => $rows, 'detail' => $detail,
        ]);
    }

    public function store(Request $request)
    {
       //Validasi: sesi login, minimal 1 item, dan semua barang harus milik vendor yang dipilih
        $redirect = redirect()->route('pengadaan.index');
        try {
            $iduser = session('user_id');
            if (!$iduser) {
                throw new RuntimeException('Sesi login tidak valid, silakan login ulang.');
            }

            $items = [];
            foreach ((array) $request->input('barang', []) as $i => $idb) {
                $jml = (int) ($request->input('jumlah')[$i] ?? 0);
                $hrg = (int) ($request->input('harga')[$i] ?? 0);
                if ($idb && $jml > 0 && $hrg >= 0) {
                    $items[] = [(int) $idb, $jml, $hrg];
                }
            }
            if (!$items) {
                throw new RuntimeException('Isi minimal satu item (barang, jumlah, harga).');
            }

            $milikVendor = array_map('intval', array_column(
                $this->rows("SELECT idbarang FROM barang WHERE idvendor = ?", [$request->input('idvendor')]),
                'idbarang'
            ));
            foreach ($items as [$idb]) {
                if (!in_array($idb, $milikVendor, true)) {
                    throw new RuntimeException('Ada barang yang bukan dijual oleh vendor yang dipilih.');
                }
            }

            DB::beginTransaction(); //INSERT pengadaan (header), lalu loop INSERT detail_pengadaan
            try {
                DB::insert("INSERT INTO pengadaan (`timestamp`, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
                            VALUES (NOW(), ?, '1', ?, 0, 0, 0)",
                    [$iduser, $request->input('idvendor')]);
                $id = (int) DB::getPdo()->lastInsertId();

                foreach ($items as [$idb, $jml, $hrg]) {
                    DB::insert("INSERT INTO detail_pengadaan (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
                                VALUES (?, ?, ?, ?, ?)", [$hrg, $jml, $jml * $hrg, $idb, $id]);
                }

                DB::statement("CALL sp_hitung_total_pengadaan(?)", [$id]);
                DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                throw $e;
            }

            return redirect()->route('pengadaan.index', ['id' => $id])->with('ok', "Pengadaan #$id berhasil disimpan.");
        } catch (Throwable $e) {
            return $redirect->with('err', 'Dibatalkan (ROLLBACK), tidak ada data yang tersimpan. ' . $this->dbError($e));
        }
    }
}
