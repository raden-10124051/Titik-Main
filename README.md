# Titik Main

Titik Main adalah aplikasi berbasis web untuk pengelolaan dan reservasi lapangan olahraga. Aplikasi ini dikembangkan sebagai proyek kelompok mata kuliah Penerapan Teknologi Internet dengan menggunakan Laravel.

## Anggota Kelompok

| Nama | NIM | Kelas |
|---|---|---|
| Raden Rama Feryl Alfaro | 10124051 | IF-2 |
| Fazri Hariri | 10124070 | IF-2 |

## Teknologi

- PHP 8.3
- Laravel 13
- MySQL / MariaDB
- Bootstrap 5
- Blade Template
- JavaScript dan Vite

## Fitur

Fitur yang telah dikembangkan:
- Registrasi dan login pengguna.
- Pembagian hak akses admin dan user.
- Middleware untuk membatasi akses administrator.
- Pengelolaan kategori olahraga.
- Struktur data lapangan dan relasi dengan kategori.

Kategori olahraga:
- Basketball
- Futsal
- Badminton

## Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone <URL_REPOSITORY>
   cd Titik-Main
   ```

2. Install dependency:

   ```bash
   composer install
   npm install
   ```

3. Buat file konfigurasi:

   ```bash
   copy .env.example .env
   ```

4. Buat database MySQL dengan nama `titik_main`, lalu sesuaikan konfigurasi database pada file `.env`.

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Jalankan migration:

   ```bash
   php artisan migrate
   ```

7. Buat akun administrator:

   ```bash
   php artisan db:seed --class=AdminSeeder
   ```

8. Jalankan aplikasi:

   ```bash
   npm run build
   php artisan serve
   ```

9. Buka aplikasi melalui:

   http://127.0.0.1:8000

## Akun Administrator

Untuk lingkungan pengembangan lokal:

- Email: admin@titikmain.com
- Password: admin12345
