# Langkah Pemasangan — UAS Project Akhir 15 (Role Admin & Operator + Registrasi Visitor)

Paket file ini dirancang untuk **langsung ditimpa** ke dalam root folder project `kursusku-laravel` Anda tanpa merusak data maupun kode pertemuan sebelumnya.

## 1. Langkah Pemasangan (Copy & Timpa)

1. **Backup Project / Commit Git**
   Pastikan project `kursusku-laravel` sudah di-backup atau di-commit terlebih dahulu.
2. **Nyalakan Apache & MySQL**
   Jalankan Laragon atau XAMPP dan pastikan database `kursusku` aktif di phpMyAdmin.
3. **Ekstrak & Timpa File**
   Ekstrak isi `kursusku-uas-15-patch.zip` langsung ke folder utama project `kursusku-laravel` (folder yang berisi file `artisan`, `composer.json`, `routes/`, `app/`, `resources/`). Pilih **Replace / Timpa Semua** saat diminta konfirmasi.
4. **Jalankan Migration Baru**
   Buka terminal di folder project `kursusku-laravel`, lalu jalankan:
   ```bash
   php artisan migrate
   ```
   Perintah ini menjalankan migration `2026_12_02_000001_add_photo_path_to_participants_table` untuk menambahkan kolom `photo_path` pada tabel `participants`.
5. **Jalankan Seeder Akun Staff (Admin & Operator)**
   ```bash
   php artisan db:seed --class=AdminSeeder
   ```
   Seeder ini otomatis menyiapkan dua akun staff:
   - **Admin**: Username `admin` atau Email `admin@kursusku.test` | Password `Admin12345`
   - **Operator**: Username `operator` atau Email `operator@kursusku.test` | Password `Operator12345`
6. **Buat Storage Symlink untuk Foto Participant**
   ```bash
   php artisan storage:link
   ```
   *(Catatan: `routes/web.php` juga sudah dilengkapi route fallback `/storage/{path}` apabila symlink di Windows/Laragon belum aktif).*
7. **Bersihkan Cache & Jalankan Server**
   ```bash
   php artisan optimize:clear
   npm run build
   ```
   Jika menggunakan `php artisan serve`, jalankan `php artisan serve` (atau langsung akses `http://kursusku.test` di Laragon).

---

## 2. Daftar Akun Pengujian

| Role | Nama | Username | Email | Password |
|---|---|---|---|---|
| **Admin** | Administrator KursusKu | `admin` | `admin@kursusku.test` | `Admin12345` |
| **Operator** | Operator KursusKu | `operator` | `operator@kursusku.test` | `Operator12345` |

---

## 3. Matriks Hak Akses (Role-Based Access Control)

| Fitur | Admin | Operator |
|---|---|---|
| Lihat dashboard & data operasional | Ya | Ya |
| Tambah / edit Course & Participant | Ya | Ya |
| Tambah Enrollment | Ya | Ya |
| Delete Course & Participant | Ya | **Tidak** (Tombol disembunyikan & route `DELETE` ditolak HTTP 403) |
| Kelola akun Admin / Operator (`/staff`) | Ya | **Tidak** (Menu disembunyikan & route `/staff` ditolak HTTP 403) |
| Edit profil & password sendiri (`/profile`) | Ya | Ya |

---

## 4. Checklist Pengujian UAS Project Akhir 15

1. **Role Admin & Operator**:
   - Login sebagai `admin` -> Menu `Beranda`, `Course`, `Participant`, `Enrollment`, `Akun Staff` tampil; tombol `Hapus` tersedia di Course & Participant.
   - Login sebagai `operator` -> Menu `Akun Staff` tidak tampil; tombol `Hapus` tidak tampil di Course & Participant; akses langsung ke URL `/staff` ditolak `403 Forbidden`.
2. **Registrasi Visitor ke Course (`/daftar`)**:
   - Buka `/daftar` tanpa login -> Form berhasil dibuka.
   - Pilih course berstatus `open` + isi Nama & Email baru -> Participant baru & Enrollment tersimpan.
   - Kirim request dengan `course_id` berstatus `closed` -> Ditolak oleh validasi server.
   - Daftar lagi menggunakan email lama ke course `open` lain -> Menggunakan data Participant lama tanpa membuat duplikat Participant.
   - Daftar dengan email yang sama pada course yang sama dua kali -> Ditolak oleh server.
   - Upload file JPG/JPEG/PNG/WEBP -> Berhasil & tampil di halaman Participant Admin/Operator.
   - Upload file non-gambar (misal `.pdf` / `.txt`) -> Ditolak oleh server.
   - Ganti foto participant -> Foto baru tampil & foto lama dihapus dari storage.
   - Participant tanpa foto -> Default avatar (`images/default-avatar.svg`) tampil otomatis.

---

## 5. Upload ke GitHub

```bash
git add .
git commit -m "UAS Project Akhir 15: RBAC Admin/Operator & Registrasi Visitor"
git push origin main
```
