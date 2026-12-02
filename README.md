# KARYAKU v2 - tampilan editorial (Laravel 11/12 + MySQL)

Website portofolio karya siswa DKV. Role: siswa dan guru. Alur: upload -> pending -> guru review -> published -> tampil di galeri.

## Pasang
```
composer create-project laravel/laravel karyaku && cd karyaku
# salin isi zip ke folder ini (timpa file yang sama)
```
Edit `.env`:
```
APP_NAME=KARYAKU
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=karyaku      # buat database kosong ini di phpMyAdmin
DB_USERNAME=root
DB_PASSWORD=
KODE_GURU=DKV-GURU-2026  # kode untuk daftar sebagai guru
```
```
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Akun demo (password `password123`): guru@karyaku.test, dinda@karyaku.test (siswa), riky@karyaku.test, sari@karyaku.test.

## Struktur singkat
- routes/web.php, middleware role: app/Http/Middleware/EnsureRole.php
- Controller: Auth, Home (landing, galeri, detail), Work (siswa), Review (guru), Interaction (like, komentar)
- Tabel: users, categories, works, likes, comments (semua pakai foreign key)
- Tampilan: resources/views, gaya di public/css/karyaku.css

## Catatan v2
- Jika halaman Karya Terbaru dan Kategori kosong, berarti seeder belum jalan: `php artisan migrate:fresh --seed`.
- Desain: gaya editorial (Manrope, garis tipis, gambar sebagai fokus, animasi halus). Warna ada di `:root` pada `public/css/karyaku.css`.
