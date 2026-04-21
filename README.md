# Chapter 4 - Building Dynamic Web Applications

## Penerangan Ringkas
Projek ini ialah hands-on activity yang telah dijalankan bersama pelajar DIT5A untuk subjek Full Stack Web Development (Chapter 4).

Fokus utama projek adalah membina aplikasi web dinamik menggunakan PHP, MySQL, dan Bootstrap dengan konsep:
- User authentication (register dan login)
- Password hashing dan verification
- Session management asas
- Paparan data pengguna secara dinamik dari database
- Integrasi front-end dan back-end dalam aplikasi berbilang halaman

## Objektif Pembelajaran
Melalui aktiviti ini, pelajar dapat:
- Membina borang pendaftaran dan log masuk
- Menggunakan prepared statement untuk query database yang lebih selamat
- Melaksanakan password_hash dan password_verify
- Mengurus akses halaman menggunakan session
- Memaparkan rekod pengguna dalam dashboard

## Struktur Fail Utama
- config.php: Konfigurasi sambungan database MySQL
- register.php: Proses pendaftaran pengguna baharu
- login.php: Proses pengesahan login pengguna
- dashboard.php: Paparan data pengguna selepas login

## Teknologi Digunakan
- PHP (native)
- MySQL
- Bootstrap 5 (CDN)
- Laragon (local development environment)

## Ringkasan Aliran Sistem
1. Pengguna daftar akaun melalui halaman register.
2. Kata laluan disimpan dalam bentuk hash.
3. Pengguna log masuk melalui halaman login.
4. Session dicipta untuk akses ke dashboard.
5. Dashboard memaparkan senarai pengguna dan role (Admin/User).

## Nota
Projek ini dibina untuk tujuan pembelajaran di dalam kelas. Kod boleh dijadikan asas untuk penambahbaikan seperti validasi lebih lengkap, logout, kawalan role yang lebih ketat, dan pengendalian ralat yang lebih baik.
