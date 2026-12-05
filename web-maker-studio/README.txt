=====================================
WEB MAKER STUDIO - DOKUMENTASI PROJEK
=====================================

1. DESKRIPSI SINGKAT
Web Maker Studio adalah website company profile jasa pembuatan website
dengan fokus utama pada sisi back-end (autentikasi, seed data, dan CRUD)
serta dilengkapi fitur front-end dasar yang responsif.

2. CARA INSTALASI & MENJALANKAN
- Letakkan folder projek ke dalam direktori web server lokal (misalnya htdocs atau www).
- Jalankan layanan web server dan database MySQL.
- Buka phpMyAdmin (atau klien MySQL), lalu jalankan / import file database/seed.sql
  untuk membuat database, tabel, akun awal, dan data layanan awal.
- Sesuaikan konfigurasi koneksi database pada file config/db.php jika diperlukan.
- Akses website melalui browser (contoh: http://localhost/web-maker-studio/index.php).

3. AKUN AWAL (SEED DATA)
- Email    : admin@webmaker.studio
- Password : password

4. DAFTAR FITUR
Back-End:
- Authentication: Registrasi akun baru (Sign Up), login dengan session, dan logout.
- Seed Data: Data awal akun dan daftar layanan pada database/seed.sql.
- CRUD Layanan: Tambah (Create), lihat (Read), ubah (Update), dan hapus (Delete) data layanan,
  serta melihat pesan masuk dari formulir Contact Us.

Front-End:
- Navbar & Footer Section
- Hero Section
- Carousel / Image Slider
- Form Contact Us dengan validasi input
- Tata letak responsif