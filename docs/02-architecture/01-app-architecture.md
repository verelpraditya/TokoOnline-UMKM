# App Architecture

## Prinsip Arsitektur

- Gunakan Laravel monolith penuh.
- Frontend customer menggunakan Blade + Tailwind CSS + Alpine.js.
- Hindari SPA penuh.
- Interaksi cepat dicapai dengan AJAX ringan dan state Alpine, bukan websocket.
- Arsitektur harus tetap sederhana untuk tim kecil UMKM.
- Semua keputusan harus kompatibel dengan shared hosting.

## Struktur Module

Module utama yang dipakai:

- `Catalog`
- `Cart`
- `Checkout`
- `Orders`
- `Payments`
- `Admin`

## Struktur Folder yang Direkomendasikan

```text
app/
  Actions/
    Cart/
    Checkout/
    Orders/
    Payments/
  DTOs/
  Enums/
  Http/
    Controllers/
      Store/
      Admin/
      Webhooks/
    Requests/
      Store/
      Admin/
  Models/
  Services/
    Cart/
    Payments/
    Images/
  Support/
    GuestCart/
    Money/

resources/
  views/
    store/
    admin/
    components/

routes/
  web.php
  admin.php
  webhooks.php
```

## Pola Coding

Keputusan final:

- Controller tipis.
- Validasi di Form Request.
- Use case bisnis per aksi di `Actions`.
- Integrasi eksternal atau logic lintas use case di `Services`.
- Eloquent dipakai langsung sebagai akses data utama.
- Jangan pakai generic repository pattern.

## Session vs Database

### Session

Pakai session hanya untuk:

- auth admin
- flash message
- CSRF/session bawaan Laravel

### Database

Pakai database untuk:

- orders
- order items
- payments
- payment logs
- banner dan katalog

## Strategi Guest Cart

Keputusan implementasi aktif: `session-based guest cart`.

Flow:

1. Saat guest menambah item, cart disimpan ke session Laravel.
2. Session menyimpan pasangan `variant_id => qty`.
3. Ringkasan cart dihitung server-side dari session dan data variant/product di database.
4. Sticky cart dan mini-cart drawer update via endpoint AJAX ringan.

Alasan:

- implementasi lebih cepat dan sederhana untuk fase katalog saat ini
- cukup ringan untuk interaksi cart dasar di shared hosting
- tidak menambah tabel cart sebelum checkout phase dibangun penuh

## Strategi Katalog

- Produk aktif berasal dari `products.is_active = true`.
- Varian yang bisa dibeli harus `is_active = true` dan `is_in_stock = true`.
- Produk multi-varian menampilkan harga `mulai dari`.
- Produk multi-varian membuka bottom sheet pilihan varian saat klik `Tambah`.

## Strategi Checkout

- Checkout guest harus sesingkat mungkin.
- Data minimum customer: `customer_name`, `customer_phone`.
- Jika `pickup`, field delivery tidak wajib.
- Jika `delivery`, field `delivery_recipient_name`, `delivery_phone`, dan `delivery_address` wajib.
- Perhitungan total selalu dilakukan di server.

## Strategi Caching

Keputusan final: pakai file cache bawaan Laravel.

Yang boleh di-cache:

- kategori aktif
- banner aktif
- daftar produk aktif per kategori
- setting toko ringan

Yang tidak boleh di-cache:

- guest cart
- checkout
- order status live
- payment status live

## Strategi Upload Gambar

Keputusan final: simpan gambar produk dan banner di `public/uploads/*`.

Alasan:

- lebih kompatibel dengan shared hosting
- tidak bergantung pada symlink `storage:link`

Aturan:

- gunakan nama file unik
- resize ke ukuran wajar untuk mobile
- format utama `jpg`, `png`, atau `webp`
- hapus file lama saat gambar diganti

## Logging dan Error Handling

- Logging utama menggunakan `daily` log Laravel.
- Audit payment gateway disimpan di `payment_logs`.
- Error teknis tidak boleh ditampilkan mentah ke user.
- Gunakan business exception yang jelas untuk kasus seperti item tidak tersedia atau payment callback invalid.

## Package yang Dipakai

- `laravel/breeze` untuk auth admin
- `intervention/image` untuk olah gambar

## Hal yang Dihindari

- repository generic
- websocket server
- Redis sebagai dependency wajib
- queue worker permanen untuk flow inti
- SPA penuh
- status bisnis yang terlalu banyak dan membingungkan
