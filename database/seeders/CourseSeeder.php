<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Pertemuan 13 — Minimal 21 data Course dummy dengan variasi status
     * open, closed, dan draft untuk pengujian search, filter, dan pagination.
     * Menggunakan firstOrCreate agar aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $courses = [
            // 8 data awal dari Pertemuan 10–12
            ['WEB-101', 'Web Dasar', 'Pengenalan struktur dokumen HTML5 dan styling CSS dasar.', 300000, 25, 'open'],
            ['PHP-101', 'PHP Fundamental', 'Sintaks dasar PHP, variabel, percabangan, perulangan, dan fungsi.', 400000, 25, 'open'],
            ['LRV-101', 'Laravel Dasar', 'Konsep MVC, routing, controller, dan Blade templating pada Laravel.', 500000, 20, 'open'],
            ['SQL-101', 'MySQL Dasar', 'Perancangan tabel relasional, tipe data, dan query SQL dasar.', 350000, 30, 'open'],
            ['UI-101', 'Bootstrap UI', 'Membangun antarmuka web responsif menggunakan sistem grid Bootstrap 5.', 300000, 25, 'draft'],
            ['JS-101', 'JavaScript Dasar', 'Manipulasi DOM, event handling, dan logika interaktif di sisi klien.', 400000, 20, 'open'],
            ['AJAX-101', 'jQuery dan Ajax', 'Request asinkron tanpa reload halaman menggunakan jQuery Ajax.', 450000, 20, 'draft'],
            ['API-101', 'REST API Dasar', 'Perancangan endpoint JSON dan pertukaran data antar layanan web.', 550000, 18, 'closed'],

            // 16 data tambahan Pertemuan 13 (total 24 data: 14 open, 5 closed, 5 draft)
            ['WEB-102', 'HTML & CSS Lanjutan', 'Flexbox, CSS Grid, animasi transisi, dan tata letak modern.', 325000, 25, 'open'],
            ['WEB-103', 'Web Modern dengan Laravel & Bootstrap', 'Integrasi komponen UI modern dengan backend Laravel.', 475000, 22, 'open'],
            ['WEB-104', 'Desain Web Responsif', 'Teknik mobile-first design dan pengujian lintas ukuran layar.', 310000, 28, 'open'],
            ['PHP-102', 'PHP Berorientasi Objek (OOP)', 'Class, object, inheritance, interface, dan namespace di PHP.', 450000, 20, 'open'],
            ['PHP-103', 'Keamanan Form & Validasi PHP', 'Sanitasi input, proteksi CSRF, dan validasi data server-side.', 420000, 20, 'closed'],
            ['LRV-102', 'Laravel Eloquent & Relasi', 'Pemodelan relasi 1:M, M:N, eager loading, dan query builder.', 525000, 20, 'open'],
            ['LRV-103', 'Laravel Pagination & Search', 'Optimasi penelusuran data besar dengan query string dan pagination.', 480000, 24, 'open'],
            ['LRV-104', 'Laravel Autentikasi & Middleware', 'Manajemen login, hak akses pengguna, dan proteksi route.', 550000, 18, 'draft'],
            ['SQL-102', 'Optimasi Query & Indexing MySQL', 'Analisis performa query dan penggunaan indeks pada tabel besar.', 460000, 20, 'open'],
            ['SQL-103', 'Administrasi Database MySQL', 'Backup, restore, manajemen hak akses user, dan integritas data.', 430000, 15, 'closed'],
            ['JS-102', 'JavaScript ES6+ Modern', 'Arrow function, destructuring, promise, dan async/await.', 440000, 22, 'open'],
            ['UI-102', 'Prototyping Antarmuka dengan Figma', 'Perancangan wireframe dan desain sistem sebelum implementasi kode.', 350000, 25, 'draft'],
            ['GIT-101', 'Version Control dengan Git & GitHub', 'Alur kerja branch, commit, merge, dan kolaborasi repositori.', 275000, 30, 'open'],
            ['SEC-101', 'Dasar Keamanan Aplikasi Web', 'Mitigasi SQL Injection, XSS, dan pengelolaan sesi aman.', 500000, 18, 'closed'],
            ['TEST-101', 'Pengujian Perangkat Lunak Web', 'Penyusunan test case, black-box testing, dan test matrix.', 360000, 24, 'draft'],
            ['DEV-101', 'Deployment Aplikasi Laravel', 'Konfigurasi environment produksi, caching, dan server web.', 520000, 16, 'closed'],
        ];

        foreach ($courses as $i => $item) {
            Course::firstOrCreate(
                ['code' => $item[0]],
                [
                    'name'        => $item[1],
                    'description' => $item[2],
                    'fee'         => $item[3],
                    'quota'       => $item[4],
                    'start_date'  => now()->addDays(7 + ($i * 5))->toDateString(),
                    'status'      => $item[5],
                ]
            );
        }
    }
}
