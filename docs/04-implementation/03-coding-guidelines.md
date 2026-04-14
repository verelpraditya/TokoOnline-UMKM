# Coding Guidelines

## Prinsip Utama

- Pilih solusi paling sederhana yang benar.
- Jangan menambah lapisan abstraksi tanpa manfaat jelas.
- Ikuti keputusan di docs sebelum coding.
- Semua flow inti harus shared-hosting friendly.

## Controller Rules

- controller harus tipis
- validasi di Form Request
- delegasikan use case ke Action atau Service
- jangan menaruh query kompleks berulang di controller

## Service Rules

- service dipakai untuk logic lintas use case atau integrasi eksternal
- jangan buat service untuk hal yang terlalu kecil dan sekali pakai
- `PakasirGateway` harus jadi adapter tunggal untuk API payment provider

## Action Rules

- satu action untuk satu use case utama
- action boleh memakai transaction bila perlu
- action harus punya nama yang eksplisit

## Eloquent Rules

- gunakan Eloquent langsung
- jangan pakai generic repository pattern
- eager load relasi yang memang diperlukan
- hindari query N+1 di katalog dan order list

## Validation Rules

- revalidasi produk aktif dan varian `is_in_stock` saat add to cart
- revalidasi ulang item cart saat checkout
- field delivery wajib hanya jika fulfillment `delivery`
- callback payment wajib diverifikasi

## Transaction Rules

- gunakan transaction untuk create order + order items + payment intent inti
- jangan pecah create order menjadi beberapa write terpisah tanpa transaction

## Cache Rules

- cache hanya data ringan dan semi-statis
- invalidasi cache saat kategori, produk, varian, atau banner berubah
- jangan cache cart, order, atau payment status live

## UI Rules

- produk multi-varian wajib membuka bottom sheet pemilihan varian
- sticky cart harus update tanpa reload penuh
- checkout guest harus sesingkat mungkin

## Shared Hosting Rules

- jangan pakai websocket
- jangan pakai Redis wajib
- jangan buat queue worker permanen sebagai syarat aplikasi jalan
- jangan andalkan build frontend di server production

## Hal yang Dilarang

- menambah stack yang butuh VPS
- memindah state bisnis penting ke local state frontend saja
- mengubah keputusan final tanpa update docs
