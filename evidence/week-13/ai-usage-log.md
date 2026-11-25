# AI Usage Log — Pertemuan 13

| No | Prompt / Masalah | Saran AI | Diterima / Ditolak | Alasan + Hasil Test |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Implementasi search `q`, filter `status` (`open`/`closed`/`draft`), dan pagination 10 item/halaman pada `CourseController@index` tanpa mengubah skema database. | Menggunakan `Course::query()->when(...)`, validasi whitelist `$allowedStatuses`, `paginate(10)->withQueryString()`, serta `Paginator::useBootstrapFive()`. | Diterima | Menjaga kompatibilitas Bootstrap 5 dan mempertahankan parameter URL saat berpindah halaman. *(Lengkapi hasil test setelah uji lokal)*. |
| 2 | Progressive enhancement Ajax live search dengan debounce 300 ms dan Ajax pagination tanpa merusak form GET non-JS. | Memisahkan tabel hasil ke `courses._results`, menambahkan parameter `?partial=1` pada `CourseController@index`, serta event handler jQuery dengan `setTimeout` 300 ms. | Diterima | Tetap menyediakan tombol submit `Cari` dan tautan `Reset` sebagai fallback apabila JavaScript dimatikan. *(Lengkapi hasil test setelah uji lokal)*. |
