# PBD CUD versi Laravel (tanpa Eloquent)

Semua akses database memakai `DB::select / insert / update / delete / statement`
dengan SQL manual dan binding `?` (sama seperti PDO prepared statement di versi lama).
Tidak ada Model, tidak ada migration, tidak ada Query Builder (`DB::table`).

## Cara pasang
1. Buat project baru:  `composer create-project laravel/laravel pbd_laravel`
2. Salin isi folder ini ke dalam project (gabungkan folder `app`, `routes`, `resources`, `public`, `sql`).
   - `routes/web.php` ditimpa.
   - `public/css/pbd.css` dan `public/js/pbd.js` adalah CSS/JS dari header/footer lama.
3. Edit `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pbd_proyek
   DB_USERNAME=root
   DB_PASSWORD=isi_password_kamu

   SESSION_DRIVER=file      # penting: default Laravel terbaru = database, butuh tabel sessions
   CACHE_DRIVER=file        # (Laravel 11+: CACHE_STORE=file)
   ```
4. Database `pbd_proyek` + isi `sql/` (views.sql, routines.sql, index.sql) harus sudah dijalankan di Workbench.
   JANGAN jalankan `php artisan migrate`.
5. `php artisan serve` lalu buka http://127.0.0.1:8000 (otomatis ke /role).

## Kalau ada error "strict mode"
Laravel menyalakan MySQL strict mode. Jika insert/update ditolak padahal di versi lama jalan,
ubah di `config/database.php` bagian `mysql`: `'strict' => false,`

## Pemetaan file
| PHP native lama            | Laravel                                                        |
|----------------------------|----------------------------------------------------------------|
| includes/db.php            | `Concerns/DbHelpers.php` (rows, row, dbError, run) + `Support/Fmt.php` |
| includes/header + footer   | `layouts/app.blade.php`, `public/css/pbd.css`, `public/js/pbd.js` |
| tabel()                    | `partials/tabel.blade.php`                                      |
| role.php dst.              | `XxxController` + `resources/views/xxx/index.blade.php`         |
| flash() / $_SESSION        | `->with('ok'/'err', ...)` + `session()` di layout               |
| form POST biasa            | tambah `@csrf`, edit = `@method('PUT')`, hapus = `@method('DELETE')` |

Tidak ikut dikonversi: `subquery_index.php` dan `routine.php` (menunya sudah di-comment di header lama).
