# Titik Main

Aplikasi yang dikembangkan bernama Titik Main, yaitu platform pemesanan lapangan olahraga berbasis web yang menyediakan layanan reservasi lapangan secara online. Aplikasi ini dikembangkan sebagai proyek kelompok mata kuliah Penerapan Teknologi Internet menggunakan framework Laravel.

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
- JavaScript
- Vite

## Fitur Aplikasi

### Autentikasi dan Hak Akses
- Registrasi akun pengguna.
- Login dan logout.
- Pembagian hak akses Administrator dan Pemain.
- Middleware untuk membatasi akses halaman administrator.

### Pengelolaan Kategori Olahraga
- Menampilkan kategori olahraga.
- Menambahkan kategori.
- Mengedit kategori.
- Menghapus kategori.
- Relasi kategori dengan lapangan.

### Pengelolaan Lapangan
- Menampilkan daftar lapangan.
- Menambahkan lapangan beserta kategori olahraga.
- Mengedit informasi lapangan.
- Menghapus lapangan.
- Mengatur fasilitas, harga per jam, dan ketersediaan lapangan.

### Reservasi Lapangan
- Pemain dapat membuat reservasi lapangan.
- Menampilkan jadwal ketersediaan lapangan.
- Validasi tanggal dan waktu reservasi.
- Mencegah bentrok jadwal reservasi.
- Menghitung total biaya berdasarkan durasi pemakaian.
- Pemain dapat melihat dan membatalkan reservasi miliknya.
- Administrator dapat mengelola data reservasi.

### Pembayaran
- Simulasi pembayaran menggunakan QRIS.
- Simulasi pembayaran menggunakan Virtual Account.
- Batas waktu pembayaran selama 90 detik.
- Pengelolaan status reservasi berdasarkan proses pembayaran.

### Kategori Olahraga

- Basketball
- Futsal
- Badminton

## Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/raden-10124051/Titik-Main.git
cd Titik-Main
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
copy .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=titik_main
DB_USERNAME=root
DB_PASSWORD=
```

Buat database MySQL dengan nama `titik_main` terlebih dahulu.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migration

```bash
php artisan migrate
```

Perintah tersebut akan membuat tabel-tabel yang dibutuhkan aplikasi berdasarkan file migration yang tersedia.

### 6. Buat Akun Administrator

```bash
php artisan db:seed --class=AdminSeeder
```

### 7. Build Assets

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

http://127.0.0.1:8000

## Akun Administrator

Akun administrator untuk lingkungan pengembangan lokal:

| Keterangan | Informasi |
|---|---|
| Email | admin@titikmain.com |
| Password | admin12345 |
| Role | admin |

## Catatan

- Pembayaran QRIS dan Virtual Account pada aplikasi ini merupakan simulasi untuk kebutuhan proyek.
- Akun pemain dapat dibuat melalui halaman registrasi.
- Pastikan database sudah dibuat dan konfigurasi `.env` sudah sesuai sebelum menjalankan migration.
