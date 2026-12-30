# BengTix - Ticketing App

Aplikasi web pemesanan tiket event berbasis Laravel.

## Fitur Utama

- Autentikasi user dan admin (Laravel Breeze)
- Katalog event dengan filter kategori
- Detail event, pemilihan jumlah tiket, tipe pembayaran, dan checkout
- Riwayat pesanan user
- Panel admin untuk kelola kategori, event, tiket, tipe pembayaran, dan riwayat transaksi

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## Akun Default (Seeder)

- Admin: `admin@gmail.com` / `password`
- User: `user@gmail.com` / `password`
