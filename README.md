# TechTest - Aplikasi Manajemen Produk dan Transaksi

## Deskripsi

Aplikasi ini merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel. Aplikasi memiliki fitur utama untuk mengelola data produk dan transaksi, mulai dari menambahkan, melihat, mengubah, menghapus data, hingga melakukan pencarian dan pagination.

# Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL
- Tailwind CSS
- Flowbite
- Composer
- NPM


# Fitur Aplikasi

## Autentikasi
- Login
- Register
- Logout

## Manajemen Produk
- Menampilkan daftar produk
- Menambahkan produk
- Mengubah data produk
- Menghapus produk
- Melihat detail produk
- Pencarian produk
- Pagination

## Manajemen Transaksi
- Menampilkan daftar transaksi
- Menambahkan transaksi
- Mengubah data transaksi
- Menghapus transaksi
- Melihat detail transaksi
- Pencarian transaksi
- Pagination


# Panduan Instalasi

## 1. Ekstrak Project

Silakan ekstrak file project (.zip) ke dalam folder web server.

Contoh apabila menggunakan Laragon:

```
C:\laragon\www\
```

Sehingga struktur folder menjadi:

```
C:\laragon\www\techTest
```

---

## 2. Buka Project

Masuk ke folder project menggunakan Command Prompt atau Terminal.

Contoh:

```bash
cd C:\laragon\www\techTest
```

---

## 3. Install Dependency PHP

Jalankan perintah berikut:

```bash
composer install
```

Perintah ini digunakan untuk mengunduh seluruh library Laravel yang dibutuhkan agar aplikasi dapat berjalan.

---

## 4. Install Dependency Frontend

Jalankan:

```bash
npm install
```

Perintah ini akan mengunduh seluruh library frontend seperti Tailwind CSS.

---

## 5. Membuat File Konfigurasi

Salin file

```
.env.example
```

menjadi

```
.env
```

Apabila menggunakan Windows dapat menggunakan perintah:

```bash
copy .env.example .env
```

File `.env` digunakan sebagai tempat konfigurasi aplikasi seperti koneksi database.

---

## 6. Konfigurasi Database

Buat database baru di MySQL dengan nama:

```
tech_test
```

Kemudian buka file `.env` dan sesuaikan konfigurasi berikut:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tech_test
DB_USERNAME=root
DB_PASSWORD=
```

Silakan sesuaikan username dan password apabila berbeda dengan konfigurasi MySQL yang digunakan.

---

## 7. Generate Application Key

Jalankan:

```bash
php artisan key:generate
```

Perintah ini digunakan untuk membuat Application Key yang dibutuhkan Laravel.

---

## 8. Membuat Struktur Database

Jalankan:

```bash
php artisan migrate
```

Perintah ini akan membuat seluruh tabel yang dibutuhkan aplikasi secara otomatis.

---

## 9. Mengisi Data Contoh

Jalankan:

```bash
php artisan db:seed
```

Perintah ini akan mengisi database dengan beberapa data contoh sehingga aplikasi dapat langsung digunakan.

---

## 10. Menjalankan Frontend

Jalankan:

```bash
npm run dev
```

Perintah ini digunakan agar file CSS dan JavaScript dapat dikompilasi selama aplikasi dijalankan.

---

## 11. Menjalankan Aplikasi

Terakhir jalankan:

```bash
php artisan serve
```

Apabila berhasil, aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

---

# Struktur Database

Aplikasi menggunakan tiga tabel utama:

- users
- products
- transactions

Relasi yang digunakan:

```
Product (1)
      |
      |
      |------< Transaction (N)
```

Artinya, satu produk dapat memiliki banyak transaksi.


# Catatan

- Data contoh akan otomatis dibuat setelah menjalankan Seeder.
- Seluruh fitur CRUD dapat langsung dicoba setelah proses instalasi selesai.
- Fitur pencarian tersedia pada halaman Produk maupun Transaksi.
- Pagination digunakan untuk mempermudah tampilan data dalam jumlah banyak.


# Pengembang

Anggoro
