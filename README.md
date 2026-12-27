# JajanRia

Platform e-commerce kuliner kampus berbasis **Semi-Automated Direct Commerce** untuk UMKM sekitar Politeknik Negeri Batam (PBL TRPL 104).

## Fitur Utama

- **Etalase & Katalog Digital**: Pencarian kuliner, filter area kampus, kategori menu, dan rentang harga, serta halaman detail lapak UMKM lengkap dengan rating dan ulasan.
- **Autentikasi Berbasis Peran**:
  - **Pengunjung (Customer)**: Masuk menggunakan Google Sign-In (Firebase) maupun email dan kata sandi.
  - **Mitra Penjual (Seller)**: Registrasi lapak dengan verifikasi Administrator, login menggunakan email dan kata sandi.
  - **Administrator**: Login khusus pengelola platform.
- **Pemesanan Mandiri & Bukti Pembayaran**: Keranjang menu (`+` / `-` porsi), catatan pembeli, unggah bukti transfer/QRIS, dan riwayat status pesanan (`belum_bayar` -> `menunggu_verifikasi` -> `lunas` / `ditolak`).
- **Dashboard Mitra Penjual**: Pengelolaan profil lapak, CRUD menu beserta kontrol ketersediaan dan batas maksimal porsi per pesanan, pemrosesan pesanan (`diproses` -> `selesai` untuk *Self Pick-Up*), verifikasi pembayaran, dan tanggapan ulasan.
- **Panel Administrator**: Verifikasi pendaftaran mitra baru, verifikasi bukti pembayaran, pengelolaan kategori, moderasi ulasan, pengelolaan status pengguna, dan layanan Customer Support terpusat.
- **Pemicu Ulasan Terverifikasi**: Penilaian bintang dan ulasan hanya terbuka setelah pembayaran berstatus `lunas` dan pesanan diselesaikan oleh penjual.

## Kebutuhan Sistem

- PHP `^8.2`
- Composer `2.x`
- MySQL `8.0+` / MariaDB `10.4+`

## Instalasi & Menjalankan Aplikasi

```bash
git clone https://github.com/XNorealsS/Laravel_Pbl_Trpl104.git
cd Laravel_Pbl_Trpl104

composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan `APP_URL` pada file `.env`, lalu jalankan:

```bash
php artisan storage:link
php artisan migrate --seed
```

Untuk lingkungan production, aktifkan cache konfigurasi, route, dan view:

```bash
php artisan optimize
```

Untuk pengembangan lokal:

```bash
php artisan serve
```

## Akun Bawaan Seeder

Setelah menjalankan `php artisan migrate --seed`, tersedia akun berikut untuk pengujian (kata sandi default: `password`):

| Peran | Email | Keterangan |
|---|---|---|
| Administrator | `admin@jajanria.test` | Pengelola platform |
| Seller (Terverifikasi) | `seller1@jajanria.test` s.d. `seller7@jajanria.test` | 7 mitra UMKM aktif (6 sekitar kampus, 1 luar kampus) |
| Seller (Menunggu Verifikasi) | `seller8@jajanria.test` | Uji alur verifikasi mitra oleh Admin |
| Pengunjung | `pengunjung1@jajanria.test` s.d. `pengunjung3@jajanria.test` | Akun pembeli dengan riwayat pesanan dan ulasan |

> Ganti seluruh kata sandi akun bawaan sebelum digunakan pada server publik.

## Pengujian Otomatis

```bash
php artisan test
```

## Lisensi

Proyek PBL TRPL 104 Politeknik Negeri Batam.
