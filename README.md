# Toko Online Sederhana

Aplikasi web **Toko Online Sederhana** yang dibangun menggunakan **Laravel 13**, **PHP 8.3+**, **MySQL**, dan **Blade** dengan template **AdminLTE v3.2**. Aplikasi ini mendukung dua peran pengguna (`admin` dan `pelanggan`) dengan autentikasi manual, manajemen produk dan kategori, keranjang belanja, proses checkout berbasis transaksi database, unggah bukti pembayaran, verifikasi admin, serta cetak invoice dan laporan pesanan dalam format PDF.

## Fitur Utama

### Admin
- **Dashboard Ringkasan**: Menampilkan total kategori, total produk, pesanan yang perlu diverifikasi, total pesanan, dan daftar pesanan terbaru.
- **Master Data Kategori & Produk**: CRUD menggunakan modal form (`updateOrCreate`), DataTables (`#table2`), notifikasi SweetAlert2, serta upload gambar produk ke `storage/app/public`.
- **Verifikasi Pembayaran & Status Pesanan**: Memeriksa bukti pembayaran yang diunggah pelanggan dan memperbarui status pesanan (`menunggu_pembayaran`, `menunggu_verifikasi`, `diproses`, `dikirim`, `selesai`).
- **Cetak PDF**: Mencetak invoice per pesanan dan laporan daftar pesanan menggunakan `barryvdh/laravel-dompdf`.

### Pelanggan
- **Katalog Produk**: Melihat daftar produk, mencari berdasarkan nama, dan menyaring berdasarkan kategori.
- **Keranjang Belanja**: Menambah produk, mengubah jumlah (`qty`), dan menghapus item dari keranjang (`carts`).
- **Checkout & Pembayaran**: Proses checkout atomik menggunakan `DB::transaction` (menyimpan ke `orders` & `order_items` sekaligus mengurangi stok produk), mengunggah bukti transfer, dan memantau status pesanan.

## Prasyarat

- PHP >= 8.3
- Composer
- MySQL / MariaDB
- Ekstensi PHP standar Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)

## Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/rizqyhisyam/tokoonlinemms.git
   cd tokoonlinemms
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin dan atur file environment**
   ```bash
   cp .env.example .env
   ```
   Buka file `.env`, lalu sesuaikan konfigurasi database MySQL Anda (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Pastikan database tersebut sudah dibuat di MySQL.

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migration dan seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage** (untuk menampilkan gambar produk dan bukti pembayaran)
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

## Akun Login Contoh (Seeder)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat masuk menggunakan akun berikut:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@admin.com` | `admin123` |
| **Pelanggan** | `pelanggan@toko.com` | `pelanggan123` |

> Pelanggan juga dapat mendaftar akun baru secara langsung melalui halaman `/register`.
