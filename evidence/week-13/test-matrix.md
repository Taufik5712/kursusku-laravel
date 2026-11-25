# Test Matrix — Pertemuan 13 (Course Discovery KursusKu)

> **Catatan Integritas Akademik:** Kolom **Actual** dan **Status** wajib diisi berdasarkan hasil pengujian nyata pada lingkungan Laragon/browser lokal sebelum dikumpulkan.

## A. Pengujian 5 Skenario Wajib (Server-Side GET & Pagination)

| No | Skenario | Langkah / URL Uji | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | **0 hasil** | Buka `/courses?q=tidak-ada-xyz-999` atau ketik keyword yang tidak ada lalu klik **Cari**. | Tabel menampilkan pesan empty state `"Tidak ada kursus yang sesuai pencarian/filter."` tanpa error PHP/Blade. | *(Isi setelah uji)* | *(Pass/Fail)* |
| 2 | **1 hasil** | Buka `/courses?q=WEB-101` atau ketik kode/nama kursus yang unik. | Tepat **1** record Course (`WEB-101`) tampil pada tabel dan ringkasan menunjukkan `1–1 dari 1 kursus`. | *(Isi setelah uji)* | *(Pass/Fail)* |
| 3 | **Lebih dari 10 hasil** | Pilih filter status **Open** (`/courses?status=open`) yang memiliki > 10 data (14 data pada seeder). | Halaman 1 menampilkan maksimal **10** item dan link pagination muncul di bawah tabel. | *(Isi setelah uji)* | *(Pass/Fail)* |
| 4 | **Keyword dengan spasi** | Cari keyword berspasi seperti `Web Modern` (`/courses?q=Web+Modern`). | Keyword terbaca utuh tanpa error dan menampilkan kursus `WEB-103 - Web Modern dengan Laravel & Bootstrap`. | *(Isi setelah uji)* | *(Pass/Fail)* |
| 5 | **Filter + page 2** | Pilih status **Open** (atau gabung dengan keyword `q`), lalu klik halaman **2** pada pagination. | URL menjadi `/courses?status=open&page=2` (parameter `q`/`status` tetap terjaga) dan data halaman 2 sesuai filter. | *(Isi setelah uji)* | *(Pass/Fail)* |

---

## B. Pengujian Tambahan (Progressive Enhancement Ajax & Fallback Non-JS)

| No | Aspek Uji | Langkah Uji | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 6 | **Fallback tanpa JavaScript** | Matikan JavaScript melalui Chrome DevTools (`Ctrl+Shift+P` -> *Disable JavaScript*), reload `/courses`, isi `q` & `status`, klik **Cari**, lalu pindah ke **Page 2**. | Form GET tetap berfungsi normal melalui reload halaman penuh dan parameter query string tetap terjaga. | *(Isi setelah uji)* | *(Pass/Fail)* |
| 7 | **Debounce 300 ms (Ajax)** | Aktifkan kembali JavaScript, buka tab **Network** di DevTools, lalu ketik `laravel` dengan cepat di input `#live-search`. | Request XHR/Fetch ke `/courses?...&partial=1` hanya dikirim setelah berhenti mengetik ~300 ms (tidak mengirim request di setiap huruf). | *(Isi setelah uji)* | *(Pass/Fail)* |
| 8 | **Filter Status (Ajax)** | Ubah dropdown `#status-filter` ke `Open`, `Closed`, dan `Draft`. | Blok `#course-results` diperbarui secara parsial tanpa reload halaman penuh dan URL browser tersinkronisasi. | *(Isi setelah uji)* | *(Pass/Fail)* |
| 9 | **Pagination (Ajax)** | Saat filter menghasilkan > 10 item, klik nomor halaman `2` pada `#course-results .pagination a`. | Halaman 2 dimuat secara parsial melalui request `partial=1` dan URL berubah menjadi `?status=open&page=2`. | *(Isi setelah uji)* | *(Pass/Fail)* |
