# Mobile UI Spec

## Prinsip UI/UX

- Semua halaman utama dioptimalkan untuk mobile portrait.
- UI harus terasa seperti web app mobile, bukan website desktop yang dikecilkan.
- Aksi utama harus mudah dijangkau ibu jari.
- Fokus pada kecepatan browse, tambah ke cart, dan checkout.
- Gunakan Blade untuk render utama dan Alpine.js untuk interaksi ringan.

## Halaman Landing Toko

Struktur utama:

- top app bar ringkas
- search bar utama
- promo banner horizontal
- category chips di area atas
- produk unggulan atau kategori populer
- sticky cart bar di bawah jika cart berisi item

Aturan:

- banner tidak boleh mendominasi layar awal
- kategori dan search harus terlihat cepat tanpa scroll jauh
- tampilkan status toko buka atau tutup secara singkat

## Halaman Katalog

Struktur utama:

- sticky header
- sticky category navigation
- product grid
- sticky cart bar

Aturan:

- gunakan grid 2 kolom untuk mobile normal
- produk aktif saja yang tampil
- pergantian kategori terasa cepat tanpa reload penuh

## Navigasi Kategori

- gunakan selector kategori mobile yang mudah dijangkau
- implementasi aktif saat ini memakai tombol `Semua kategori` yang membuka bottom sheet daftar kategori
- tiap kategori ditampilkan sebagai item card dengan icon dan jumlah produk
- setelah kategori dipilih, bottom sheet menutup dan daftar produk kategori aktif tampil

## Kartu Produk

Isi minimal:

- gambar
- nama produk
- harga
- tombol aksi di bawah

Aturan perilaku:

- produk tanpa multi-varian: klik `Tambah` langsung masuk cart
- produk multi-varian: klik `Tambah` membuka bottom sheet pilih varian
- jika stok habis, tombol aksi nonaktif

Aturan visual aktif saat ini:

- card katalog dibuat sesederhana mungkin agar cepat dipindai di mobile
- di katalog hanya tampil `gambar`, `nama`, `harga`, lalu area aksi
- informasi varian dan status stok detail tidak ditampilkan sebagai badge terpisah pada card default

## Bottom Sheet Varian

Digunakan untuk produk dengan lebih dari 1 varian.

Struktur:

- drag handle
- gambar produk
- nama dan harga
- daftar pilihan varian model radio card vertical
- quantity stepper
- sticky footer CTA `Tambah Pesanan`

Aturan:

- bottom sheet tinggi besar, sekitar 85 sampai 92 persen viewport
- varian harus dipilih dulu sebelum CTA aktif
- qty default 1
- total harga pada CTA update realtime

## Sticky Cart Bar

Konten:

- jumlah item
- total harga
- CTA buka keranjang

Aturan:

- muncul hanya saat ada item di cart
- fixed di bawah dengan safe area yang aman
- update angka dan total secara halus

## Cart Drawer

Format terbaik: bottom drawer.

Isi:

- daftar item
- stepper qty
- tombol hapus
- subtotal
- CTA `Lanjut Checkout`

Aturan:

- bisa ditutup dari overlay atau tombol close
- perubahan qty harus langsung update subtotal dan sticky cart

## Halaman Checkout

Struktur:

- ringkasan order compact
- selector fulfillment `pickup` atau `delivery`
- data customer
- field delivery kondisional
- selector metode pembayaran
- total biaya
- sticky CTA bawah

Aturan:

- label field harus selalu terlihat
- pickup hanya butuh field minimum
- delivery hanya tampilkan field yang benar-benar perlu
- sebelum submit final, tampilkan modal konfirmasi ringkas berisi total, fulfillment, dan metode pembayaran agar user bisa cek ulang

## Halaman Pilih Metode Pembayaran

Gunakan payment card besar untuk:

- `cash_outlet`
- `qris_pakasir`

Aturan:

- tampilkan perbedaan flow pembayaran dengan singkat
- CTA utama berubah sesuai metode yang dipilih

## Halaman Status Order

Konten utama:

- status order besar
- order code
- ringkasan item
- metode fulfillment
- metode pembayaran
- status pembayaran
- CTA hubungi WhatsApp toko

Aturan:

- untuk QRIS pending tampilkan countdown expiry
- untuk pickup tampilkan instruksi ambil
- untuk delivery tampilkan status pengantaran
- tampilkan layout order code yang rapi dan mudah disalin tanpa merusak card header

## Halaman Info Toko

Konten utama:

- nama toko dan tagline
- deskripsi singkat toko
- jam operasional
- alamat outlet
- CTA WhatsApp toko
- link Google Maps jika tersedia

Aturan:

- data diambil dari konfigurasi `STORE_*`
- halaman harus ringkas, mobile-first, dan mudah dipindai
- CTA kontak dan arah lokasi harus mudah dijangkau jempol

## Empty, Loading, dan Error States

### Empty

- kategori kosong
- kategori ada tetapi produknya kosong
- hasil pencarian kosong
- cart kosong
- order tidak ditemukan
- state awal halaman riwayat pesanan sebelum user melakukan pencarian

### Loading

- skeleton banner
- skeleton kategori
- skeleton product card
- loading button untuk add to cart dan checkout
- loading bar tipis di atas layar saat halaman store berpindah atau reload

### Error

- toast ringan untuk error cart
- inline error untuk form checkout
- pesan ramah untuk payment gagal atau order tidak ditemukan

## Microinteraction

- tombol `Tambah` morph menjadi stepper untuk produk tanpa multi-varian
- sticky cart slide up saat item pertama masuk
- bottom sheet varian slide up dengan overlay fade
- category chip aktif berpindah halus
- total cart update dengan fade singkat
- tombol submit punya state loading yang jelas
- copy order code memunculkan toast singkat
- tombol scroll-to-top muncul setelah user scroll cukup jauh di halaman home
- order cash/COD boleh memakai success page singkat sebelum user masuk ke detail pesanan

## Design Tokens

### Spacing

- `4px`
- `8px`
- `12px`
- `16px`
- `20px`
- `24px`
- `32px`

### Radius

- `8px` untuk badge dan input kecil
- `12px` untuk chip dan button
- `16px` untuk card
- `20px` untuk panel penting
- `24px` untuk drawer

### Shadow

- shadow sangat lembut
- gunakan shadow kecil untuk card
- gunakan shadow sedang untuk sticky cart dan drawer

### Font Hierarchy

- heading hero: 24 sampai 28
- heading halaman: 20 sampai 22
- title section: 16 sampai 18
- nama produk: 14 sampai 16
- body utama: 14
- caption: 12
- harga utama: 16 sampai 18 bold

### Warna Utama

- primary: hijau emerald modern
- primary soft: hijau muda lembut
- accent: amber hangat
- background: abu sangat muda
- surface: putih
- border: abu tipis
- text primary: gelap pekat
- text secondary: abu slate

### Warna Status

- success
- warning
- danger
- info
- paid badge
- unpaid badge
- out of stock badge

## Responsive Rules

- `<360px`: boleh turun ke 1 kolom produk jika perlu
- `360px-430px`: default 2 kolom
- `430px-639px`: tetap pola mobile
- `640px-768px`: gunakan centered mobile shell, jangan melebar seperti desktop

## Aturan Visual Final

- app shell maksimal sekitar 480 sampai 560 px
- CTA utama selalu mudah dijangkau di bawah
- jangan gunakan dropdown HTML biasa untuk memilih varian
- jangan gunakan checkbox untuk single choice variant
