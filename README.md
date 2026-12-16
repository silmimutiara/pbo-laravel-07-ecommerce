# pbo-laravel-07-ecommerce

## 👩‍🎓 Identitas Mahasiswa

| Keterangan | Data |
|---|---|
| Nama | Silmi Mutiara Nabila |
| NPM | 2025606601007 |
| Fakultas | Ilmu Komputer |
| Program Studi | Sistem dan Teknologi Informasi |
| Kelas | A |
| Mata Kuliah | Pemrograman Berorientasi Objek (PBO) |

## 📌 Deskripsi Proyek

E-Commerce Marketplace merupakan aplikasi website jual beli online yang dikembangkan menggunakan framework Laravel. Aplikasi ini dibuat sebagai pemenuhan Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO).

Website ini memungkinkan pengguna untuk melihat produk, memasukkan produk ke keranjang, melakukan checkout, dan melihat riwayat pesanan. Selain itu, terdapat halaman admin untuk mengelola produk, kategori, dan pesanan.

## ✨ Fitur Aplikasi

### Admin
- Login Admin
- Dashboard Admin
- Mengelola kategori produk
- Menambah, mengedit, dan menghapus produk
- Mengelola pesanan

### User
- Registrasi dan Login
- Melihat daftar produk
- Melihat detail produk
- Menambahkan produk ke keranjang
- Checkout
- Melakukan pembayaran
- Melihat riwayat pesanan
- Memberikan ulasan produk

### Jenis Produk
- Produk Fisik
- Produk Digital

## 🛠️ Teknologi yang Digunakan

- PHP 8.2
- Laravel 12
- MySQL
- HTML
- CSS
- Bootstrap 5
- JavaScript

## 📚 Penerapan Konsep PBO

1. Class & Object
2. Property & Method
3. Constructor
4. Encapsulation
5. Inheritance
6. Polymorphism
7. Abstraction
8. Interface
9. Static, Final, & Trait
10. Exception Handling
11. Relasi Objek & Database
12. MVC & Service Layer
13. Testing & Publikasi

## ⚙️ Cara Instalasi

1. Clone repository:

```bash
git clone URL_REPOSITORY_GITHUB
```

2. Masuk ke folder proyek:

```bash
cd ecommerce-marketplace
```

3. Install dependency:

```bash
composer install
```

4. Salin file konfigurasi:

```bash
cp .env.example .env
```

5. Buat application key:

```bash
php artisan key:generate
```

6. Buat database MySQL dengan nama `ecommerce_marketplace`.

7. Sesuaikan konfigurasi database pada file `.env`.

8. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

9. Buat symbolic link storage:

```bash
php artisan storage:link
```

10. Jalankan aplikasi:

```bash
php artisan serve
```

## 🧪 Pengujian

Pengujian aplikasi dilakukan menggunakan PHPUnit/Pest dengan perintah:

```bash
php artisan test
```

## 👩‍💻 Pengembang

**Silmi Mutiara Nabila**

Program Studi Sistem dan Teknologi Informasi  
Fakultas Ilmu Komputer

Dibuat untuk memenuhi Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO).
