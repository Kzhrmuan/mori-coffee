# Mori Coffee ☕

**Sistem Manajemen Cafe Berbasis Web**

Mori Coffee merupakan aplikasi berbasis web yang dirancang untuk membantu pengelolaan operasional cafe, mulai dari pengelolaan kategori menu, produk, pelanggan, hingga transaksi pemesanan. Aplikasi ini dikembangkan menggunakan Laravel dan MySQL dengan tampilan antarmuka yang mengusung tema kopi yang sederhana, modern, dan responsif.

## 📌 Tentang Proyek

Mori Coffee dibuat sebagai proyek tugas mata kuliah untuk menerapkan konsep pengembangan aplikasi web menggunakan framework Laravel. Sistem ini bertujuan untuk mempermudah pengelolaan data cafe secara terstruktur, mengurangi kesalahan pencatatan manual, dan membantu proses pengelolaan pesanan.

## ✨ Fitur Utama

- **Login & Logout** — Autentikasi pengguna untuk mengakses sistem.
- **Dashboard** — Halaman utama yang menampilkan tampilan dan informasi sistem.
- **Manajemen Kategori** — Mengelola kategori produk cafe.
- **Manajemen Produk** — Menambah, melihat, mengubah, dan menghapus produk, termasuk harga, deskripsi, kategori, serta status ketersediaan.
- **Manajemen Customer** — Mengelola data pelanggan.
- **Manajemen Pesanan (Orders)** — Membuat dan mengelola pesanan pelanggan.
- **Detail Pesanan (Order Items)** — Menyimpan detail produk dalam setiap pesanan beserta jumlah dan harga.
- **Profil Pengguna** — Mengubah nama dan password akun.
- **Validasi Formulir** — Memastikan data yang dimasukkan sesuai aturan.
- **Keamanan Formulir** — Menggunakan CSRF protection dari Laravel.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel | Framework pengembangan web |
| MySQL | Database |
| Blade | Template halaman web |
| Bootstrap | Styling dan responsive interface |
| HTML & CSS | Struktur dan tampilan web |
| JavaScript | Interaksi antarmuka |
| Git & GitHub | Version control dan kolaborasi |

## 📂 Struktur Aplikasi

```text
mori-coffee/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       ├── categories/
│       ├── customers/
│       ├── orders/
│       ├── products/
│       ├── profile/
│       └── layouts/
├── routes/
│   └── web.php
├── public/
│   └── images/
├── .env.example
└── README.md
```

## ⚙️ Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/Kzhrmuan/mori-coffee.git
```

### 2. Masuk ke Folder Proyek

```bash
cd mori-coffee
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Salin File Environment

Salin `.env.example` menjadi `.env`.

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buat database MySQL dengan nama:

```text
mori_coffee
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mori_coffee
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password database dengan konfigurasi komputer masing-masing.

### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini digunakan untuk membuat tabel database dan mengisi data awal yang telah disediakan oleh seeder.

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 👥 Tim Pengembang

| Nama | Kontribusi |
|---|---|
| Muhammad Anis | Pengembangan aplikasi, integrasi fitur, database, antarmuka, dan pengelolaan repository |
| Gilang | Pengembangan fitur sesuai pembagian tugas kelompok |
| Anggota lainnya | Sesuaikan dengan anggota dan kontribusi aktual |

## 🎓 Tujuan Pengembangan

Proyek Mori Coffee bertujuan untuk:

1. Menerapkan framework Laravel dalam pengembangan aplikasi berbasis web.
2. Memahami konsep MVC (Model, View, Controller).
3. Menerapkan operasi CRUD (Create, Read, Update, Delete).
4. Mengimplementasikan autentikasi dan validasi data.
5. Mengelola database relasional menggunakan MySQL.
6. Menerapkan kolaborasi pengembangan menggunakan Git dan GitHub.

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan pembelajaran dan tugas akademik.
