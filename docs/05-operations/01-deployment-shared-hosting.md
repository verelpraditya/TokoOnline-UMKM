# Deployment Shared Hosting

## Requirement Hosting

- PHP sesuai kebutuhan Laravel 12
- MySQL
- akses tulis ke `storage` dan `public/uploads`
- cron tersedia

## Strategi Deploy

- build asset di lokal atau CI
- upload source code dan asset hasil build
- jalankan migrate di server
- aktifkan cache config, route, dan view

## Langkah Deploy

1. siapkan `.env` production
2. upload project
3. import atau siapkan database
4. jalankan `php artisan migrate --force`
5. jalankan `php artisan optimize`
6. pastikan folder upload bisa ditulis
7. set cron untuk `php artisan schedule:run`

## Upload Strategy

- gambar produk dan banner masuk ke `public/uploads`
- cek permission write

## Cron Jobs

Cron minimal digunakan untuk:

- cleanup guest cart expired
- expire pending payments
- reconcile pending QRIS payments

## Post Deploy Checklist

- katalog tampil
- cart guest berjalan
- checkout cash berhasil
- checkout QRIS sandbox berhasil
- admin login berhasil
- status order bisa dibuka

## Larangan Saat Deploy

- jangan bergantung pada worker permanen
- jangan mengaktifkan debug di production
- jangan build frontend langsung di shared hosting jika tidak perlu
