<?php

namespace App\Http\Controllers\Concerns;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Throwable;

trait DbHelpers
{
    protected function rows(string $sql, array $bind = []): array
    {
        return array_map(fn ($r) => (array) $r, DB::select($sql, $bind));
    }

    protected function row(string $sql, array $bind = []): ?array
    {
        $r = DB::selectOne($sql, $bind);
        return $r ? (array) $r : null;
    }

    protected function dbError(Throwable $e): string
    {
        if (!$e instanceof QueryException) {
            return $e->getMessage();
        }
        $code = $e->errorInfo[1] ?? 0;
        $msg  = $e->errorInfo[2] ?? $e->getMessage();

        return match ((int) $code) {
            1451 => 'Data tidak bisa dihapus karena masih dipakai tabel lain (foreign key).',
            1062 => 'Data duplikat: nilai unik sudah ada.',
            1452 => 'Referensi data tidak valid (foreign key).',
            1644 => $msg,
            1048 => 'Ada kolom wajib (NOT NULL) yang kosong.',
            1205 => 'Timeout: tabel/baris sedang dikunci sesi lain (locking).',
            default => 'Error database: ' . $msg,
        };
    }

    protected function run(Closure $aksi, string $pesanOk, string $route, array $param = [])
    {
        try {
            $aksi();
            return redirect()->route($route, $param)->with('ok', $pesanOk);
        } catch (Throwable $e) {
            return redirect()->route($route, $param)->with('err', $this->dbError($e));
        }
    }
}
