# Evidence Praktikum Pertemuan 13 — Pagination, Searching, Filter Status & Ajax

Folder ini menyimpan bukti pengujian dan kerangka awal artikel ilmiah untuk **Pertemuan 13** pada proyek **KursusKu**.

## Daftar File & Bukti yang Dikumpulkan
- `test-matrix.md` — Tabel pengujian 5 skenario wajib + pengujian Ajax & fallback non-JS (isi kolom *Actual* dan *Status* setelah pengujian dijalankan langsung di browser).
- `draft-artikel-ilmiah.md` — Kerangka draft awal artikel ilmiah berbasis evidence proyek KursusKu.
- `ai-usage-log.md` — Catatan audit & pemanfaatan AI selama pengerjaan Pertemuan 13.

## Checklist Screenshot yang Perlu Disimpan di Folder Ini
1. `01-course-index-normal.png` — Tampilan `/courses` normal dengan pagination 10 item/halaman.
2. `02-search-filter-result.png` — Hasil pencarian `q` dan/atau filter `status`.
3. `03-empty-state-0-hasil.png` — Tampilan empty state saat keyword tidak ditemukan (`/courses?q=tidak-ada-xyz-999`).
4. `04-page-2-with-query-string.png` — Tampilan halaman 2 dengan parameter `q` dan `status` tetap terjaga di URL.
5. `05-non-js-fallback.png` — Hasil pengujian pencarian/filter saat JavaScript dimatikan di DevTools/browser.
6. `06-network-ajax-debounce.png` — Bukti tab Network DevTools yang menunjukkan request `?q=...&status=...&partial=1` dengan jeda debounce 300 ms.
