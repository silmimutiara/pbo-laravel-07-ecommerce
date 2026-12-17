# E-Commerce Marketplace

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

# E-Commerce Marketplace

## 1. Deskripsi Aplikasi

E-Commerce Marketplace adalah aplikasi website jual beli online berbasis Laravel 12 dan MySQL. Aplikasi ini dibuat untuk memenuhi Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO).

Website ini memungkinkan pengguna untuk melihat produk, memilih kategori, menambahkan produk ke keranjang, melakukan checkout, melakukan pembayaran, melihat pesanan, dan memberikan ulasan produk.

Aplikasi juga menyediakan halaman Admin untuk mengelola produk, kategori, pesanan, serta memantau aktivitas marketplace.

## 2. Identitas Mahasiswa

- **Nama:** Silmi Mutiara Nabila
- **NPM:** 2025606601007
- **Kelas:** A
- **Program Studi:** Sistem dan Teknologi Informasi
- **Fakultas:** Ilmu Komputer

## 3. Teknologi yang Digunakan

- PHP 8.2.12
- Laravel 12
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap
- Visual Studio Code
- XAMPP

## 4. Fitur Aplikasi

### Fitur User
- Registrasi akun
- Login dan logout
- Mengelola profil
- Melihat daftar produk
- Melihat detail produk
- Melihat kategori produk
- Menambahkan produk ke keranjang
- Checkout produk
- Melakukan pembayaran
- Melihat riwayat pesanan
- Memberikan ulasan produk
- Mengunduh produk digital

### Fitur Admin
- Login sebagai Admin
- Dashboard Admin
- Mengelola kategori
- Menambahkan produk
- Mengedit produk
- Menghapus produk
- Mengelola pesanan
- Memantau data marketplace

## 5. Penerapan 14 Konsep PBO

Berikut penerapan konsep Pemrograman Berorientasi Objek pada aplikasi E-Commerce Marketplace.

| No. | Konsep PBO | File / Lokasi Implementasi |
|---|---|---|
| 1 | Class dan Object | `app/Domain/Products/` |
| 2 | Class dan Object | `app/Domain/Products/PhysicalProduct.php` |
| 3 | Property dan Method | `app/Domain/Products/Product.php` |
| 4 | Constructor | `app/Services/CheckoutService.php` |
| 5 | Encapsulation | `app/Domain/Products/Product.php` |
| 6 | Inheritance | `app/Domain/Products/PhysicalProduct.php` dan `DigitalProduct.php` |
| 7 | Polymorphism | `app/Domain/Products/PhysicalProduct.php` dan `DigitalProduct.php` |
| 8 | Abstraction | `app/Domain/Products/Product.php` |
| 9 | Interface | `app/Interfaces/CheckoutInterface.php` |
| 10 | Static, Final, dan Trait | `app/Traits/FormatCurrencyTrait.php` |
| 11 | Exception Handling | `app/Exceptions/` |
| 12 | Object dan Database Relations | `app/Models/` |
| 13 | MVC dan Service Layer | `app/Http/Controllers/`, `app/Services/`, `app/Models/`, `resources/views/` |
| 14 | Testing dan Publication | `tests/`, GitHub Repository, dan README.md |

**Catatan:** Cocokkan kembali setiap konsep dengan kode yang benar-benar ada di project sebelum dikumpulkan. Pastikan bagian Static, Final, Constructor, dan Encapsulation memang terlihat pada implementasi kelas yang kamu gunakan.

## 6. Cara Instalasi Aplikasi

### A. Persiapan
Pastikan perangkat sudah memiliki:
- XAMPP
- PHP
- Composer
- Laravel
- MySQL
- Visual Studio Code

### B. Clone Repository

```bash
git clone https://github.com/USERNAME/pbo-laravel-01-ecommerce-marketplace.git
```

Masuk ke folder project:

```bash
cd pbo-laravel-01-ecommerce-marketplace
```

### C. Install Dependency

```bash
composer install
```

### D. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Kemudian atur konfigurasi database:

```env
APP_NAME="E-Commerce Marketplace"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_marketplace
DB_USERNAME=root
DB_PASSWORD=
```

### E. Generate Application Key

```bash
php artisan key:generate
```

### F. Buat Database

Buat database dengan nama:

```text
ecommerce_marketplace
```

### G. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

### H. Buat Storage Link

```bash
php artisan storage:link
```

### I. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

## 7. Screenshot Aplikasi

Tambahkan screenshot tampilan aplikasi pada bagian ini.

Contoh:
- Halaman Login
- Halaman Register
- Halaman Dashboard Admin
- Halaman Dashboard User
- Halaman Beranda Marketplace
- Halaman Detail Produk
- Halaman Keranjang
- Halaman Checkout
- Halaman Pesanan
- Halaman Pengelolaan Produk

## 8. Video Demonstrasi

Link video demonstrasi aplikasi:

**YouTube:** [Masukkan link video YouTube di sini]

Video berisi penjelasan fitur aplikasi, penerapan 14 konsep PBO, demonstrasi source code, dan repository GitHub.

## 9. Penutup

Aplikasi E-Commerce Marketplace ini dibuat sebagai bentuk penerapan materi Pemrograman Berorientasi Objek menggunakan framework Laravel. Melalui proyek ini, diharapkan dapat memahami penerapan konsep PBO dalam pengembangan aplikasi berbasis web secara terstruktur.

---

**Dibuat oleh:** Silmi Mutiara Nabila  
**NPM:** 2025606601007  
**Kelas:** A

HALAMAN LOGIN
<img width="943" height="441" alt="Screenshot 2026-12-16 151647" src="https://github.com/user-attachments/assets/f1e5bf77-fbea-4027-b46f-a84d05b47cab" />

HALAMAN BERANDA
<img width="944" height="451" alt="Screenshot 2026-12-16 151704" src="https://github.com/user-attachments/assets/6268d7db-1a70-4a5c-ab5b-f299f5d5f289" />

HALAMAN DASHBOARD ADMINISTRATOR
<img width="949" height="419" alt="Screenshot 2026-12-16 151616" src="https://github.com/user-attachments/assets/3301bed7-cff5-4834-be6b-8db0b24b891a" />

