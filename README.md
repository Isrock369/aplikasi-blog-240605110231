# Aplikasi Blog - UAS Pemrograman Web

## Identitas
- **Nama**: Moh. Isro' Ridzaul Karim
- **NIM**:  240605110231

## Deskripsi Aplikasi
Aplikasi Blog adalah sistem manajemen konten (CMS) berbasis Laravel yang
memungkinkan penulis terdaftar untuk mengelola artikel, kategori artikel,
dan data penulis melalui antarmuka admin yang dilindungi autentikasi.

Pada pengembangan UAS ini, ditambahkan halaman pengunjung (publik) yang
dapat diakses tanpa login, terdiri dari:
- **Halaman Utama**: menampilkan 5 artikel terbaru beserta widget kategori
  artikel yang dapat digunakan untuk menyaring artikel berdasarkan kategori.
- **Halaman Detail Artikel**: menampilkan isi lengkap artikel beserta
  daftar artikel terkait dari kategori yang sama.

## Teknologi yang Digunakan
- Laravel
- MySQL (database `db_blog`)
- Bootstrap 5
- Blade Template Engine

## Cara Menjalankan Aplikasi Secara Lokal

1. Clone repository ini:
   ```bash
   git clone https://github.com/USERNAME/aplikasi-blog-NIM.git
   cd aplikasi-blog-NIM
   ```

2. Install dependency PHP:
   ```bash
   composer install
   ```

3. Copy file environment dan sesuaikan konfigurasi database:
   ```bash
   cp .env.example .env
   ```
   Lalu sesuaikan bagian berikut di `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_blog
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Buat database `db_blog` di MySQL/phpMyAdmin, lalu import struktur dan
   data dari file `db_blog.sql` (jika disertakan) atau jalankan migrasi:
   ```bash
   php artisan migrate
   ```

6. Buat symbolic link untuk storage:
   ```bash
   php artisan storage:link
   ```

7. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```

8. Buka aplikasi di browser:
   - Halaman pengunjung: `http://127.0.0.1:8000/`
   - Halaman login CMS: `http://127.0.0.1:8000/login`

## Tautan Video Demonstrasi
https://youtu.be/NN11QfwoEAQ
