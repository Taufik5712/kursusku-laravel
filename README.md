# KursusKu (Laravel) — Lanjutan Pertemuan 13

Project web **KursusKu** (Mata Kuliah Bahasa Pemrograman III / Pemrograman Web III — PTIK UIN Sjech M. Djamil Djambek Bukittinggi) yang telah dilengkapi fitur **Pertemuan 13: Pagination, Searching, Filter Status, Progressive Enhancement Ajax, Dashboard Count, serta kerangka Evidence & Draft Artikel Ilmiah**.

**Paket ini melanjutkan project `kursusku-laravel` dari Pertemuan 12** tanpa membuat project baru dan tanpa mengubah struktur tabel database (`courses`, `participants`, `enrollments`).

---

## Fitur yang Ditambahkan pada Pertemuan 13

1. **Server-Side Search & Filter Status (`app/Http/Controllers/CourseController.php`)**
   - Pencarian kata kunci `q` pada kolom `code` dan `name` menggunakan `when()` + `where/orWhere`.
   - Filter status berbasis whitelist `['open', 'closed', 'draft']` sehingga nilai kosong atau tidak valid tidak merusak hasil kueri.
   - Pagination **10 item per halaman** (`paginate(10)->withQueryString()`) agar parameter `q` dan `status` tetap terjaga saat berpindah halaman.
   - Dukungan response parsial (`?partial=1`) menggunakan kueri yang sama.

2. **Bootstrap 5 Paginator (`app/Providers/AppServiceProvider.php`)**
   - Mengaktifkan `Paginator::useBootstrapFive()` agar tampilan pagination selaras dengan Bootstrap 5.3.8 yang digunakan project.

3. **Antarmuka Pencarian, Filter, Empty State & Partial View (`resources/views/courses/`)**
   - `resources/views/courses/index.blade.php` — Form pencarian & filter ber-method `GET` (bekerja penuh tanpa JavaScript sebagai fallback).
   - `resources/views/courses/_results.blade.php` — Partial view tabel hasil kursus, ringkasan jumlah data, *empty state* (`@forelse` / `@empty`), dan link pagination.

4. **Progressive Enhancement jQuery Ajax (`resources/js/app.js`)**
   - Live search pada `#live-search` dengan **debounce 300 ms**.
   - Filter otomatis pada perubahan `#status-filter`.
   - Ajax pagination pada klik `#course-results .pagination a` tanpa *full page reload*, lengkap dengan indikator *loading/error* dan sinkronisasi URL (`history.replaceState`).

5. **Dashboard Count (`app/Http/Controllers/HomeController.php` & `resources/views/home.blade.php`)**
   - Menampilkan ringkasan jumlah **Total Course**, **Open Course**, **Total Participant**, dan **Total Enrollment** langsung dari database MySQL.

6. **Seeder Minimal 21+ Data Course (`database/seeders/CourseSeeder.php`)**
   - Menyediakan **24 data kursus** (`14 open`, `5 closed`, `5 draft`) untuk pengujian pagination multi-halaman dan berbagai skenario pencarian.
   - Tersedia juga opsi SQL manual di `database/sql/05-seed-24-courses.sql`.

7. **Template Evidence & Draft Artikel Ilmiah (`evidence/week-13/`)**
   - `evidence/week-13/README.md`
   - `evidence/week-13/test-matrix.md`
   - `evidence/week-13/draft-artikel-ilmiah.md`
   - `evidence/week-13/ai-usage-log.md`

---

## Langkah Menjalankan di Lokal (Laragon / VS Code)

1. Ekstrak folder `kursusku-laravel` ke direktori Laragon (`C:\laragon\www\kursusku-laravel`).
2. Pastikan **Laragon (Apache/Nginx & MySQL)** aktif dan database `kursusku` sudah tersedia.
3. Jalankan perintah berikut di terminal project:
   ```bash
   php artisan migrate
   php artisan db:seed --class=CourseSeeder
   php artisan optimize:clear
   npm run build
   ```
   *(Atau jalankan `npm run dev` dan `php artisan serve` jika tidak menggunakan virtual host Laragon).*
4. Buka halaman `http://kursusku-laravel.test/courses` atau `http://127.0.0.1:8000/courses`.
