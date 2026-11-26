# Kerangka Draft Awal Artikel Ilmiah — Pertemuan 13

> **Catatan:** Draft ini disusun sebagai kerangka awal berbasis arsitektur sistem dan rencana pengujian proyek **KursusKu**. Bagian hasil dan pembahasan akhir wajib diisi berdasarkan data pengujian aktual dari `test-matrix.md`.

---

## 1. Judul Sementara
**Implementasi Pencarian, Filter Status, dan Pagination Server-Side dengan Progressive Enhancement Ajax pada Sistem Informasi Pendaftaran Kursus Berbasis Laravel**

---

## 2. Latar Belakang & Rumusan Masalah (*Problem Statement*)
Pada tahap awal pengembangan aplikasi web manajemen kursus (**KursusKu**), halaman daftar kursus (`/courses`) menampilkan seluruh rekaman data secara langsung dalam satu halaman tunggal menggunakan kueri `Course::latest()->get()`. Pendekatan tersebut memadai ketika jumlah data masih sedikit (kurang dari 10 data), namun menimbulkan kendala ketika volume katalog kursus bertambah:
1. **Penurunan keterbacaan antarmuka:** Pengguna harus menggulir halaman panjang untuk menemukan kursus tertentu.
2. **Ketiadaan mekanisme penyaringan:** Pengguna maupun admin kesulitan memisahkan kursus yang berstatus terbuka (`open`), ditutup (`closed`), maupun masih konsep (`draft`).
3. **Beban pemuatan data:** Pengambilan seluruh baris tabel sekaligus tidak efisien seiring bertambahnya rekaman pada basis data MySQL.

---

## 3. Analisis Kesenjangan (*Gap* Sederhana)
- **Kondisi Awal (Pertemuan 10–12):** Modul CRUD dasar dan relasi *enrollment* telah berjalan, tetapi halaman indeks kursus belum memiliki fitur pencarian kata kunci, penyaringan status, pembatasan jumlah baris per halaman (*pagination*), maupun penanganan tampilan saat data kosong (*empty state*).
- **Kebutuhan Sistem:** Diperlukan mekanisme *data discovery* berbasis parameter HTTP `GET` yang mempertahankan status kueri antarhalaman (`withQueryString()`), tetap dapat diakses meskipun JavaScript dinonaktifkan (*progressive enhancement*), serta memberikan pengalaman pencarian langsung (*live search*) yang responsif tanpa membebani server dengan kueri berulang saat pengguna mengetik.

---

## 4. Metode Pengembangan
Pengembangan fitur dilakukan secara bertahap pada proyek **KursusKu** menggunakan kerangka kerja **Laravel** dan basis data **MySQL** tanpa mengubah skema tabel `courses` yang sudah ada:
1. **Identifikasi Kebutuhan & Data Uji:** Menyiapkan minimal 21 rekaman data uji kursus dengan distribusi status `open`, `closed`, dan `draft` melalui *database seeder*.
2. **Implementasi *Server-Side Search, Filter,* dan *Pagination*:** Menerapkan kueri kondisional Eloquent (`when()`) pada `CourseController@index` untuk parameter `q` (pencarian pada kolom `code` dan `name`) dan `status` (validasi *whitelist* `['open', 'closed', 'draft']`), diikuti pembatasan 10 item per halaman (`paginate(10)->withQueryString()`).
3. **Perancangan Antarmuka & *Empty State*:** Menyusun formulir `GET` di Blade serta menangani kondisi 0 hasil menggunakan direktif `@forelse` dan `@empty`.
4. ***Progressive Enhancement* dengan jQuery Ajax:** Memisahkan tabel hasil ke *partial view* (`courses._results`) sehingga kueri yang sama dapat melayani permintaan halaman penuh maupun potongan HTML (`?partial=1`) dengan mekanisme *debounce* 300 ms dan *delegated pagination handler*.
5. **Pengujian Fungsional (*Black-Box Testing*):** Mengevaluasi 5 skenario wajib (0 hasil, 1 hasil, >10 hasil, kata kunci berspasi, serta kombinasi filter + halaman 2) dan pengujian *fallback* non-JavaScript.

---

## 5. Skenario Pengujian
Pengujian menggunakan matriks evaluasi pada `evidence/week-13/test-matrix.md` yang mencakup:
- Skenario 1: Pencarian dengan 0 hasil (`?q=tidak-ada-xyz-999`).
- Skenario 2: Pencarian unik dengan tepat 1 hasil (`?q=WEB-101`).
- Skenario 3: Penyaringan dengan >10 hasil (`?status=open`) untuk memverifikasi pembatasan 10 data per halaman.
- Skenario 4: Pencarian kata kunci mengandung spasi (`?q=Web Modern`).
- Skenario 5: Perpindahan ke halaman 2 saat filter aktif (`?status=open&page=2`) untuk memverifikasi persistensi *query string*.
- Pengujian tambahan: *Fallback* non-JavaScript dan *debounce* 300 ms pada live search Ajax.

---

## 6. Hasil Awal & Pembahasan *(Diisi Setelah Pengujian Aktual)*
- **Hasil Pengujian Fungsional:** *(Tuliskan jumlah skenario yang lulus dari total skenario setelah pengujian dijalankan, beserta bukti tangkapan layar pada folder `evidence/week-13/`).*
- **Pembahasan Teknis:**
  - Penggunaan metode HTTP `GET` dan `withQueryString()` memungkinkan URL hasil pencarian maupun halaman tertentu disalin dan diakses ulang tanpa kehilangan konteks filter.
  - Validasi *whitelist* `$allowedStatuses` mencegah kueri `WHERE status = ''` yang keliru mengembalikan 0 data ketika parameter status kosong.
  - Pendekatan *progressive enhancement* memastikan fungsionalitas utama tetap berjalan 100% tanpa JavaScript, sementara *debounce* 300 ms menekan frekuensi permintaan HTTP selama pengguna mengetik kata kunci.

---

## 7. Referensi Awal
1. Laravel Documentation. (2026). *Database: Pagination & Eloquent ORM*. Diakses dari https://laravel.com/docs
2. jQuery Documentation. (2026). *jQuery.get() & Event Delegation*. Diakses dari https://api.jquery.com
3. RPS Mata Kuliah Bahasa Pemrograman III (PHP & MySQL) / Pemrograman Web III. (2026). *Sub-CPMK11: Laravel Pagination dan Searching*. Program Studi PTIK, UIN Sjech M. Djamil Djambek Bukittinggi.
