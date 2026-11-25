-- Pertemuan 13: Seed minimal 21+ data Course (24 record) dengan variasi status open, closed, draft
-- Jalankan opsional jika mengisi database via phpMyAdmin (alternatif php artisan db:seed --class=CourseSeeder)

USE kursusku;

INSERT IGNORE INTO courses (code, name, description, fee, quota, start_date, status, created_at, updated_at) VALUES
('WEB-101', 'Web Dasar', 'Pengenalan struktur dokumen HTML5 dan styling CSS dasar.', 300000, 25, '2026-11-30', 'open', NOW(), NOW()),
('PHP-101', 'PHP Fundamental', 'Sintaks dasar PHP, variabel, percabangan, perulangan, dan fungsi.', 400000, 25, '2026-12-05', 'open', NOW(), NOW()),
('LRV-101', 'Laravel Dasar', 'Konsep MVC, routing, controller, dan Blade templating pada Laravel.', 500000, 20, '2026-12-10', 'open', NOW(), NOW()),
('SQL-101', 'MySQL Dasar', 'Perancangan tabel relasional, tipe data, dan query SQL dasar.', 350000, 30, '2026-12-15', 'open', NOW(), NOW()),
('UI-101', 'Bootstrap UI', 'Membangun antarmuka web responsif menggunakan sistem grid Bootstrap 5.', 300000, 25, '2026-12-20', 'draft', NOW(), NOW()),
('JS-101', 'JavaScript Dasar', 'Manipulasi DOM, event handling, dan logika interaktif di sisi klien.', 400000, 20, '2026-12-25', 'open', NOW(), NOW()),
('AJAX-101', 'jQuery dan Ajax', 'Request asinkron tanpa reload halaman menggunakan jQuery Ajax.', 450000, 20, '2026-12-30', 'draft', NOW(), NOW()),
('API-101', 'REST API Dasar', 'Perancangan endpoint JSON dan pertukaran data antar layanan web.', 550000, 18, '2027-01-04', 'closed', NOW(), NOW()),
('WEB-102', 'HTML & CSS Lanjutan', 'Flexbox, CSS Grid, animasi transisi, dan tata letak modern.', 325000, 25, '2027-01-09', 'open', NOW(), NOW()),
('WEB-103', 'Web Modern dengan Laravel & Bootstrap', 'Integrasi komponen UI modern dengan backend Laravel.', 475000, 22, '2027-01-14', 'open', NOW(), NOW()),
('WEB-104', 'Desain Web Responsif', 'Teknik mobile-first design dan pengujian lintas ukuran layar.', 310000, 28, '2027-01-19', 'open', NOW(), NOW()),
('PHP-102', 'PHP Berorientasi Objek (OOP)', 'Class, object, inheritance, interface, dan namespace di PHP.', 450000, 20, '2027-01-24', 'open', NOW(), NOW()),
('PHP-103', 'Keamanan Form & Validasi PHP', 'Sanitasi input, proteksi CSRF, dan validasi data server-side.', 420000, 20, '2027-01-29', 'closed', NOW(), NOW()),
('LRV-102', 'Laravel Eloquent & Relasi', 'Pemodelan relasi 1:M, M:N, eager loading, dan query builder.', 525000, 20, '2027-02-03', 'open', NOW(), NOW()),
('LRV-103', 'Laravel Pagination & Search', 'Optimasi penelusuran data besar dengan query string dan pagination.', 480000, 24, '2027-02-08', 'open', NOW(), NOW()),
('LRV-104', 'Laravel Autentikasi & Middleware', 'Manajemen login, hak akses pengguna, dan proteksi route.', 550000, 18, '2027-02-13', 'draft', NOW(), NOW()),
('SQL-102', 'Optimasi Query & Indexing MySQL', 'Analisis performa query dan penggunaan indeks pada tabel besar.', 460000, 20, '2027-02-18', 'open', NOW(), NOW()),
('SQL-103', 'Administrasi Database MySQL', 'Backup, restore, manajemen hak akses user, dan integritas data.', 430000, 15, '2027-02-23', 'closed', NOW(), NOW()),
('JS-102', 'JavaScript ES6+ Modern', 'Arrow function, destructuring, promise, dan async/await.', 440000, 22, '2027-02-28', 'open', NOW(), NOW()),
('UI-102', 'Prototyping Antarmuka dengan Figma', 'Perancangan wireframe dan desain sistem sebelum implementasi kode.', 350000, 25, '2027-03-05', 'draft', NOW(), NOW()),
('GIT-101', 'Version Control dengan Git & GitHub', 'Alur kerja branch, commit, merge, dan kolaborasi repositori.', 275000, 30, '2027-03-10', 'open', NOW(), NOW()),
('SEC-101', 'Dasar Keamanan Aplikasi Web', 'Mitigasi SQL Injection, XSS, dan pengelolaan sesi aman.', 500000, 18, '2027-03-15', 'closed', NOW(), NOW()),
('TEST-101', 'Pengujian Perangkat Lunak Web', 'Penyusunan test case, black-box testing, dan test matrix.', 360000, 24, '2027-03-20', 'draft', NOW(), NOW()),
('DEV-101', 'Deployment Aplikasi Laravel', 'Konfigurasi environment produksi, caching, dan server web.', 520000, 16, '2027-03-25', 'closed', NOW(), NOW());
