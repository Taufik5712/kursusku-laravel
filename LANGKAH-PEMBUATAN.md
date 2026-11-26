# Langkah Pembuatan — Login KursusKu (UAS Project Akhir)

Paket ini TIDAK membuat project baru. Isinya ditimpa/ditambahkan ke project
`kursusku-laravel` Anda. Tema tampilan mengikuti CSS proyek (Persona 5:
merah-hitam, kartu `form-glass`, tombol `btn-accent`).

## A. Cara memasang (8 langkah)

1. **Backup dulu** project Anda (atau pastikan semua sudah di-commit ke Git).
2. Nyalakan **Apache + MySQL** di XAMPP. Pastikan database `kursusku` ada
   (cek di phpMyAdmin: http://localhost/phpmyadmin).
3. **Ekstrak zip ini ke folder project** `kursusku-laravel`, pilih
   *Replace/Timpa* jika ditanya. File yang ditimpa:
   `routes/web.php`, `bootstrap/app.php`, `app/Models/User.php`,
   `database/seeders/DatabaseSeeder.php`,
   `resources/views/layouts/app.blade.php`,
   `resources/views/partials/navbar.blade.php`,
   `resources/css/app.css` (isi lama utuh + blok baru di paling bawah),
   `resources/js/app.js` (isi lama utuh + blok baru di paling bawah).
   File baru: 3 controller, 1 migration, `AdminSeeder.php`, folder
   `resources/views/auth/` dan `resources/views/profile/`.
4. Buka terminal di folder project, jalankan **migration** (menambah kolom
   `username`, `phone`, `position`, `institution`, `bio`, `role`, `status`,
   `last_login_at` ke tabel `users`):
   ```
   php artisan migrate
   ```
5. Buat **akun admin**:
   ```
   php artisan db:seed --class=AdminSeeder
   ```
   (aman dijalankan berulang, tidak membuat duplikat)
6. Bersihkan cache lalu nyalakan server dan Vite (dua terminal):
   ```
   php artisan optimize:clear
   php artisan serve
   npm run dev
   ```
   Jika `node_modules` belum ada: jalankan `npm install` dulu.
7. Buka **http://localhost:8000/login**.
8. Login admin: username `admin` (atau `admin@kursusku.test`),
   password `Admin12345`.

## B. Pemetaan ke soal UAS

| Syarat soal | Di mana |
|---|---|
| user dan pass hash | Cast `'password' => 'hashed'` di `User.php` (bcrypt). Cek di phpMyAdmin kolom `password` berawalan `$2y$` |
| fitur hiding password | Tombol **Lihat/Sembunyikan** — `data-toggle-password` + blok JS di `resources/js/app.js` |
| remember password | Checkbox **Ingat saya** → `Auth::attempt($credentials, $request->boolean('remember'))` (kolom `remember_token`) |
| forgot password | `/forgot-password` → `/reset-password/{token}` (`PasswordResetController`) |
| halaman profil saya / dashboard setelah login | `/profile` (`ProfileController`, view `profile/show`) |
| tombol logout / login | Navbar: **Masuk** (tamu) / **Profil Saya + Keluar** (sudah login); tombol **Keluar** juga di kartu Informasi |
| tabel user/admin di phpMyAdmin | Tabel `users` (kolom `role` = `admin` / `user`), diisi `AdminSeeder` |
| semua fitur navigasi tetap bisa diakses | Beranda, Daftar Kursus, Pendaftaran, Laporan tetap publik; hanya `/profile` yang wajib login |

## C. Alur "Lupa password" (mode lokal)

`MAIL_MAILER=log` berarti tidak ada email sungguhan. Saat Anda mengisi email
di `/forgot-password`, tautan reset ditulis ke:

```
storage/logs/laravel.log
```

Cari baris `LINK RESET PASSWORD untuk ...`, salin URL-nya ke browser, isi
password baru. Itu cukup untuk demo/video.

## D. Daftar uji sebelum dikumpulkan (centang semua)

- [ ] `/login` tampil; tombol **Lihat** mengubah jadi **Sembunyikan** dan sebaliknya
- [ ] Login dengan **username** `admin` berhasil → masuk ke Profil Saya
- [ ] Login dengan **email** `admin@kursusku.test` berhasil
- [ ] Password salah → muncul pesan error merah, tidak masuk
- [ ] Centang **Ingat saya**, login, tutup browser, buka lagi → masih login
- [ ] **Lupa password** → ambil link dari `laravel.log` → password baru → bisa login
- [ ] Di Profil Saya: ubah Nomor HP lalu **Simpan** → tersimpan
- [ ] **Ganti Password**: salah password lama → ditolak; benar → berhasil
- [ ] Klik **Keluar** → kembali ke Beranda, menu berubah jadi **Masuk**
- [ ] Buka `/profile` saat belum login → dialihkan ke `/login`
- [ ] Beranda, Daftar Kursus, Pendaftaran, Laporan Enrollment masih bisa dibuka
- [ ] phpMyAdmin → tabel `users` → kolom `password` terlihat ter-hash (`$2y$...`)

## E. Upload ke GitHub (wajib)

```
git add .
git commit -m "UAS: halaman login, profil saya, logout"
git push origin main
```

Jangan unggah `vendor/` dan `node_modules/` (sudah ada di `.gitignore`).
Periksa isi `.env` sebelum push; `.env` sebaiknya tidak ikut ter-commit.

## F. Masalah umum

| Gejala | Solusi |
|---|---|
| Tampilan polos / tanpa gaya | `npm run dev` belum jalan → jalankan, atau `npm run build` |
| `Unknown column 'username'` | Migration belum jalan → `php artisan migrate` |
| `Route [login] not defined` | `php artisan optimize:clear`, pastikan `routes/web.php` sudah tertimpa |
| `Page Expired (419)` | Muat ulang halaman login (token CSRF kedaluwarsa) |
| Login admin gagal | Jalankan lagi `php artisan db:seed --class=AdminSeeder` |
| Terlalu banyak percobaan | Tunggu 1 menit (batas 6 percobaan/menit di route login) |
