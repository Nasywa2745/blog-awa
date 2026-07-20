# Blog Awa — Aplikasi Blog Pribadi

Project Individu Mata Kuliah Pemrograman Web Lanjut (IF-3204) — Teknik Informatika, Universitas Malikussaleh.

## 📖 Deskripsi Aplikasi

Blog Awa adalah aplikasi blog pribadi berbasis Laravel yang memungkinkan seorang penulis (setelah login) untuk membuat, mengedit, dan menghapus artikel miliknya sendiri, sementara pengunjung umum dapat membaca artikel yang sudah dipublikasikan tanpa perlu login.

### Fitur Utama
- **Autentikasi**: Register, login, logout (menggunakan Laravel Breeze)
- **Manajemen Artikel (CRUD)**: Tambah, lihat, edit, hapus artikel milik sendiri — lengkap dengan upload thumbnail, slug otomatis, dan status draft/published
- **Manajemen Kategori (CRUD)**: Tambah, lihat, edit, hapus kategori milik sendiri
- **Halaman Publik**: Beranda menampilkan artikel published, halaman detail artikel, pencarian berdasarkan judul, filter berdasarkan kategori
- **Otorisasi**: Setiap pengguna hanya bisa mengedit/menghapus artikel dan kategori miliknya sendiri
- **Fitur Bonus — Komentar**: Pengunjung (tanpa login) dapat meninggalkan komentar di halaman detail artikel

### Teknologi yang Digunakan
- Laravel 10
- MySQL / MariaDB
- Blade Templating Engine
- Laravel Breeze (autentikasi)
- Tailwind CSS

## 🚀 Cara Instalasi

1. **Clone repository ini**
   ```bash
   git clone <url-repository-ini>
   cd blog-awa
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Install dependency JavaScript & build asset**
   ```bash
   npm install
   npm run build
   ```

4. **Salin file environment**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi database**

   Buka file `.env`, sesuaikan bagian berikut dengan database lokal kamu (contoh menggunakan MySQL via Laragon/XAMPP):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blog_awa
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan sudah membuat database kosong bernama `blog_awa` (atau nama lain sesuai `.env`) di MySQL/phpMyAdmin sebelum lanjut ke langkah berikutnya.

7. **Buat symbolic link untuk storage** (supaya gambar/thumbnail bisa diakses lewat browser)
   ```bash
   php artisan storage:link
   ```

## 🗄️ Menjalankan Migration & Seeder

Untuk membuat seluruh tabel database sekaligus mengisinya dengan data contoh (1 user demo, 3 kategori, 9 artikel):

```bash
php artisan migrate:fresh --seed
```

> Perintah ini akan menghapus seluruh tabel yang ada (jika sebelumnya sudah pernah migrate) lalu membuatnya ulang dari awal, kemudian mengisi data contoh secara otomatis.

## ▶️ Menjalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses: `http://127.0.0.1:8000`

## 👤 Akun Demo

Untuk mencoba fitur yang membutuhkan login (dashboard, kelola artikel, kelola kategori), gunakan akun berikut:

| Email | Password |
|---|---|
| demo@example.com | password |

Pengunjung publik dapat langsung mengakses beranda (`/`) dan halaman detail artikel tanpa perlu login.

## 📚 Referensi

- [Dokumentasi Laravel](https://laravel.com/docs)
- [Dokumentasi Laravel Breeze](https://laravel.com/docs/starter-kits#breeze)
- [Dokumentasi Tailwind CSS](https://tailwindcss.com/docs)