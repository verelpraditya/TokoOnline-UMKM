# Roadmap Sprints

## Progress Saat Ini

- Fase 1 selesai: setup Laravel 12, Blade, Tailwind, Alpine, config dasar, dan shell store/admin.
- Fase 2 selesai: auth admin berbasis phone + password dengan route `/admin/login`.
- Fase 3 selesai: admin CRUD kategori, produk, varian, banner, upload gambar, dan test dasar.
- Fase 4 selesai: katalog mobile-first, kategori horizontal, add to cart AJAX, quantity control, sticky cart, dan mini-cart drawer.
- Cart aktif saat ini diimplementasikan dengan session Laravel sesuai instruksi terbaru.
- Fase 6 sampai 9 baseline selesai: checkout guest, order creation, payment cash, QRIS polling page, status order, dan webhook-ready adapter stub.
- Fase 10 selesai: admin order management - daftar order, filter status/fulfillment/search, detail order, update status dengan transisi, mark cash paid, dan dashboard operasional dengan stats realtime.
- UI polish storefront terbaru selesai: modal konfirmasi checkout, halaman info toko, scroll-to-top di home, loading bar atas, order success page untuk order cash/COD, dan empty state tambahan pada home serta riwayat pesanan.
- Fase aktif berikutnya: Fase 11 (Hardening) dan Fase 12 (Deployment), atau integrasi real Pakasir jika credential tersedia.

## Fase 1 - Setup Project

### Tujuan

Menyiapkan fondasi Laravel, Blade, Tailwind, Alpine, config awal, dan struktur dokumen.

### File yang Dibuat atau Diubah

- `composer.json`
- `.env.example`
- `config/*` dasar
- `resources/views/layouts/*`
- `resources/css/app.css`
- `resources/js/app.js`
- `routes/web.php`

### Fitur

- bootstrap project
- asset pipeline
- layout store dan admin dasar
- config shared hosting friendly

### Dependency

- tidak ada

### Cara Testing Manual

- buka halaman store
- buka halaman login admin
- cek asset termuat

### Definition of Done

- app bisa jalan lokal tanpa error

## Fase 2 - Auth Admin

### Tujuan

Membuat login admin internal dengan phone dan password.

### File yang Dibuat atau Diubah

- migration `users`
- model `User`
- login controller atau auth flow admin
- middleware role admin
- blade login admin

### Fitur

- login admin
- logout admin
- proteksi route admin

### Dependency

- fase 1

### Cara Testing Manual

- login sukses
- login gagal
- akses admin tanpa login ditolak

### Definition of Done

- admin bisa login logout aman

## Fase 3 - Kategori, Produk, Varian, Banner

### Tujuan

Menyediakan master data toko untuk katalog customer.

### File yang Dibuat atau Diubah

- migration kategori, produk, varian, banner
- model terkait
- controller admin CRUD
- request admin
- blade CRUD admin

### Fitur

- CRUD kategori
- CRUD produk
- CRUD varian
- toggle aktif dan stok habis
- upload gambar
- CRUD banner

### Dependency

- fase 2

### Cara Testing Manual

- buat kategori dan produk
- edit varian
- set varian habis
- upload gambar

### Definition of Done

- admin bisa mengelola katalog inti

## Fase 4 - Katalog Mobile

### Tujuan

Membangun halaman landing dan katalog mobile-first customer.

### File yang Dibuat atau Diubah

- `Store/HomeController`
- `Store/CatalogController`
- views store home dan catalog
- components product card dan category nav

### Fitur

- landing toko
- kategori sticky
- pencarian
- product grid
- badge stok dan harga mulai dari

### Dependency

- fase 3

### Cara Testing Manual

- browse kategori
- cari produk
- cek responsif mobile

### Definition of Done

- katalog mobile siap dipakai user

## Fase 5 - Guest Cart

### Tujuan

Membangun cart guest yang persisten dan cepat terasa.

### File yang Dibuat atau Diubah

- migration guest carts dan guest cart items
- model cart
- cart controller
- action cart
- views sticky cart, cart drawer, variant sheet

### Fitur

- cookie `cart_token`
- add to cart
- update qty
- remove item
- sticky cart
- cart drawer
- variant sheet untuk multi-varian

### Dependency

- fase 4

### Cara Testing Manual

- tambah item non-varian
- tambah item multi-varian
- refresh halaman dan cek cart tetap ada

### Definition of Done

- guest cart stabil dan tanpa reload penuh

## Fase 6 - Checkout Guest

### Tujuan

Membuat flow checkout guest untuk pickup dan delivery.

### File yang Dibuat atau Diubah

- migration orders dan order items
- model order
- checkout controller
- checkout request
- checkout service
- blade checkout

### Fitur

- form guest checkout
- fulfillment pickup dan delivery
- validasi field kondisional
- snapshot order item

### Dependency

- fase 5

### Cara Testing Manual

- checkout pickup
- checkout delivery
- checkout gagal jika item habis

### Definition of Done

- guest bisa membuat order valid

## Fase 7 - Payment Cash

### Tujuan

Menyelesaikan payment cash di outlet end-to-end.

### File yang Dibuat atau Diubah

- migration payments
- model payment
- payment service
- action create cash payment
- halaman status order

### Fitur

- payment cash status unpaid
- order status awal
- instruksi bayar di outlet

### Dependency

- fase 6

### Cara Testing Manual

- checkout cash pickup
- checkout cash delivery
- cek payment row terbentuk

### Definition of Done

- flow cash berjalan penuh

## Fase 8 - QRIS Pakasir

### Tujuan

Menambahkan QRIS Pakasir dengan create invoice, callback, dan audit log.

### File yang Dibuat atau Diubah

- migration payment logs
- `PakasirGateway`
- webhook controller
- action create payment dan handle callback
- view QRIS

### Fitur

- create QRIS payment
- payment page
- callback idempotent
- update payment dan order status
- log payload gateway

### Dependency

- fase 7

### Cara Testing Manual

- checkout QRIS
- callback sukses
- callback invalid
- QRIS expired

### Definition of Done

- QRIS berjalan dengan status sinkron

## Fase 9 - Status Order Guest

### Tujuan

Menyediakan tracking order guest tanpa login.

### File yang Dibuat atau Diubah

- order tracking controller
- halaman status order
- komponen status badge dan status card

### Fitur

- lihat status order
- lihat status payment
- copy order code
- CTA WhatsApp toko

### Dependency

- fase 7 dan 8

### Cara Testing Manual

- buka order cash unpaid
- buka order QRIS pending dan paid
- akses invalid ditolak

### Definition of Done

- customer bisa cek order tanpa login

## Fase 10 - Admin Order Management

### Tujuan

Memberi admin alat operasional untuk memproses order.

### File yang Dibuat atau Diubah

- `Admin/OrderController`
- request update status
- dashboard admin
- views daftar dan detail order

### Fitur

- daftar order
- filter status
- detail order
- update status order
- mark cash paid

### Dependency

- fase 7 sampai 9

### Cara Testing Manual

- ubah order ke processing
- ubah ke ready for pickup atau out for delivery
- tandai cash paid

### Definition of Done

- admin bisa mengelola order harian

## Fase 11 - Hardening

### Tujuan

Menyiapkan aplikasi agar stabil untuk produksi shared hosting.

### File yang Dibuat atau Diubah

- artisan commands cleanup
- config logging
- rate limiting
- exception bisnis
- cache invalidation hooks

### Fitur

- cleanup guest cart
- expire payment
- reconcile pending payment
- hardening validation dan logging

### Dependency

- semua fase inti

### Cara Testing Manual

- callback duplikat
- payment expired
- cart expired
- produk tiba-tiba habis

### Definition of Done

- flow penting aman terhadap error umum

## Fase 12 - Deployment Shared Hosting

### Tujuan

Menyiapkan deployment end-to-end di shared hosting.

### File yang Dibuat atau Diubah

- dokumen deployment
- env checklist
- config final cache session filesystem

### Fitur

- build asset production
- migrate production
- cron schedule
- upload public assets

### Dependency

- semua fase selesai

### Cara Testing Manual

- deploy ke hosting atau staging serupa
- uji katalog, cart, checkout, payment, admin

### Definition of Done

- aplikasi jalan penuh di shared hosting
