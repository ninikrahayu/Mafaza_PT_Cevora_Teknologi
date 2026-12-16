# Mafaza

Website katalog fashion untuk pakaian dan tas, dilengkapi panel admin (CMS) untuk mengelola isi website. Pemesanan dilakukan melalui WhatsApp; tidak ada pembayaran online, keranjang, atau akun pelanggan.

## Fitur

**Halaman pelanggan**

- Beranda dengan hero, kategori, produk unggulan, dan banner yang dikelola dari CMS.
- Katalog dengan pencarian, filter kategori, dan pagination.
- Detail produk dengan galeri foto, pilihan warna/ukuran, harga, stok, dan tombol pesan WhatsApp.
- Tampilan responsive untuk desktop, tablet, dan ponsel.

**Panel admin**

- Login dan logout administrator.
- Ringkasan katalog dan stok.
- Pengelolaan produk, kategori, warna, ukuran, varian (harga dan stok), foto produk, banner, dan pengaturan toko.
- Nomor WhatsApp, kontak, dan media sosial toko dapat diubah tanpa mengubah kode.

## Teknologi

- Laravel 12 (PHP 8.2+, dikembangkan dengan PHP 8.4)
- MySQL
- Blade dan Tailwind CSS 4
- Vite

## Persyaratan

- PHP dan Composer
- Node.js dan npm
- MySQL

## Instalasi

1. `composer install`
2. `npm install`
3. Salin `.env.example` menjadi `.env`
4. `php artisan key:generate`
5. Sesuaikan koneksi database pada `.env` (buat database `fashion_store` terlebih dahulu)
6. `php artisan migrate`
7. `php artisan storage:link`
8. Opsional untuk data contoh: `php artisan db:seed`

## Membuat Akun Admin

```bash
php artisan admin:create
```

Command akan meminta nama, email, dan kata sandi (minimal 10 karakter, mengandung huruf dan angka).

## Menjalankan Aplikasi

```bash
npm run build
php artisan serve
```

Untuk pengembangan frontend, jalankan `npm run dev` dan `php artisan serve` pada terminal terpisah.

- Website: `http://127.0.0.1:8000`
- Admin: `http://127.0.0.1:8000/admin/login`

## Pengujian

```bash
php artisan test
```

## Penyimpanan Gambar

- Aset statis website: `public/assets/images/`
- Gambar hasil upload CMS: `storage/app/public` (memerlukan `php artisan storage:link`)