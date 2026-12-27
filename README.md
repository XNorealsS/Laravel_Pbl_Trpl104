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

## Akun & Data Uji Bawaan Seeder

Setelah menjalankan `php artisan migrate --seed`, seluruh data uji telah tersedia (kata sandi default: `password`):

| Peran | Email | Skenario Siap Uji |
|---|---|---|
| Administrator | `admin@jajanria.test` | Verifikasi mitra baru (`Seblak Teh Rani`), verifikasi bukti transfer (`menunggu_verifikasi` + sampel struk), moderasi ulasan (tampil & disembunyikan), serta tiket Customer Support terbuka |
| Seller Utama (Terverifikasi) | `seller1@jajanria.test` | Warung Bu Tris: menu tersedia & habis (`Paket Ayam Bakar Madu`), pesanan `belum_bayar`, `menunggu_verifikasi`, `lunas + diproses` (siap klik **Selesai**), dan riwayat ulasan |
| Seller Lainnya (Terverifikasi) | `seller2@jajanria.test` s.d. `seller7@jajanria.test` | 5 area kampus lainnya + 1 lapak luar kampus (`Warung Sate Cak Har`, Nagoya) serta menu lintas 3 rentang harga (`Hemat`, `Sedang`, `Spesial > Rp 25.000`) |
| Seller (Menunggu Verifikasi) | `seller8@jajanria.test` | Uji penolakan login sebelum verifikasi & persetujuan mitra oleh Admin |
| Pengunjung Utama | `pengunjung1@jajanria.test` | Riwayat pesanan lengkap: `belum_bayar` (uji upload struk), `menunggu_verifikasi`, `lunas + diproses`, `lunas + selesai` belum diulas (tombol **Beri Penilaian** langsung aktif), dan `selesai` sudah diulas |
| Pengunjung Lainnya | `pengunjung2@jajanria.test`, `pengunjung3@jajanria.test` | Termasuk pesanan berstatus `ditolak` beserta catatan alasan untuk uji unggah ulang bukti bayar |

> Ganti seluruh kata sandi akun bawaan sebelum digunakan pada server publik.

## Pengujian Otomatis

```bash
php artisan test
```

## Lisensi

Proyek PBL TRPL 104 Politeknik Negeri Batam.
