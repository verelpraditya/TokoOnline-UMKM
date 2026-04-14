# Product Summary

## Ringkasan Produk

Project ini adalah aplikasi web mobile-first untuk UMKM toko sembako. Customer bisa melihat katalog, memilih produk, menambah item ke keranjang, lalu checkout dengan cepat tanpa wajib login.

Pengalaman pengguna harus terasa seperti web app mobile modern, mirip aplikasi pemesanan makanan atau belanja mobile, tetapi tetap dibangun dengan stack sederhana yang aman untuk shared hosting.

## Target User

- Customer mobile yang ingin belanja kebutuhan sehari-hari dengan cepat.
- Owner toko yang membutuhkan sistem sederhana dan mudah dikelola.
- Staff outlet yang butuh daftar order dan status pembayaran yang jelas.

## Core User Flow

1. Customer membuka halaman toko dari HP.
2. Customer memilih kategori dan melihat daftar produk.
3. Customer klik `Tambah`.
4. Jika produk punya 1 varian, item langsung masuk cart.
5. Jika produk punya lebih dari 1 varian, muncul bottom sheet pilih varian.
6. Sticky cart di bawah update tanpa reload penuh.
7. Customer lanjut ke checkout guest.
8. Customer memilih `pickup` atau `delivery`.
9. Customer memilih metode bayar `cash_outlet` atau `qris_pakasir`.
10. Customer melihat status order tanpa perlu login.

## Fitur MVP

- landing toko mobile-first
- kategori produk
- daftar produk per kategori
- pencarian produk sederhana
- kartu produk modern dan ringkas
- sticky cart summary di bawah
- bottom sheet varian untuk produk multi-varian
- guest cart berbasis database
- guest checkout
- fulfillment `pickup` dan `delivery`
- payment `cash_outlet`
- payment `qris_pakasir`
- halaman status order tamu
- admin kelola kategori, produk, varian, banner, dan order

## Fitur Fase Berikutnya

- voucher/promo diskon
- pengaturan ongkir lebih canggih
- repeat order
- histori order customer
- laporan penjualan lebih lengkap
- multi outlet

## Asumsi Final

- MVP untuk `1 toko / 1 outlet`.
- Customer mayoritas 100 persen memakai mobile.
- Shared hosting adalah target deploy utama.
- Tidak ada quantity stock. Hanya status tersedia atau habis.
- Customer tidak perlu email.
