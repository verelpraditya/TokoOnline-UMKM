# MVP Scope

## In Scope

- katalog produk mobile-first
- kategori horizontal yang mudah dijangkau
- produk dengan atau tanpa varian
- bottom sheet pilihan varian
- sticky cart summary
- guest cart session-based
- checkout guest tanpa login
- pickup dan delivery
- payment cash di outlet
- payment QRIS Pakasir
- halaman status order guest
- admin auth internal
- admin CRUD kategori, produk, varian, banner, order

## Out of Scope

- login customer
- loyalty point
- multi outlet
- warehouse inventory quantity
- redis wajib
- websocket atau real-time server
- SPA frontend penuh
- background worker permanen yang wajib hidup

## Keputusan Produk yang Sudah Final

- cart guest aktif saat ini memakai session Laravel
- stok hanya boolean `is_in_stock`
- customer cukup `nama + nomor WhatsApp`
- admin login memakai `phone + password`
- fulfillment mendukung `pickup` dan `delivery`
- produk multi-varian harus membuka bottom sheet saat klik `Tambah`

## Prioritas MVP

1. browsing katalog yang cepat di mobile
2. cart yang terasa instan
3. checkout guest sesingkat mungkin
4. cash flow payment yang stabil lebih dulu
5. QRIS Pakasir setelah flow cash stabil
