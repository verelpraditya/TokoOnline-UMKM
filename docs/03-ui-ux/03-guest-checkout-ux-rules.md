# Guest Checkout UX Rules

## Tujuan

Checkout guest harus sesingkat mungkin tanpa mengorbankan data penting untuk fulfillment dan payment.

## Prinsip

- jangan wajibkan login
- jangan minta email
- field wajib sesedikit mungkin
- tampilkan satu CTA utama yang jelas per langkah
- simpan state form jika user kembali dari halaman payment

## Field Minimum

Selalu wajib:

- `customer_name`
- `customer_phone`
- `fulfillment_method`
- `payment_method`

Jika delivery:

- `delivery_recipient_name`
- `delivery_phone`
- `delivery_address`

## Rule Fulfillment

- default fulfillment boleh `pickup` jika itu yang paling umum
- saat `pickup`, field delivery disembunyikan
- saat `delivery`, field penting delivery langsung muncul tanpa langkah tambahan

## Rule Payment

- tampilkan hanya 2 metode: `cash_outlet` dan `qris_pakasir`
- jelaskan kapan customer membayar dalam 1 kalimat singkat
- jika QRIS gagal, user harus bisa retry tanpa isi ulang checkout

## Rule Variant

- jika produk punya lebih dari 1 varian, user harus memilih varian di bottom sheet
- jangan otomatis memilih varian terakhir tanpa konfirmasi
- gunakan single choice selection untuk variant standar product_variants

## Rule Validasi

- tampilkan error inline dekat field
- nomor phone harus dibersihkan dari spasi yang tidak perlu
- saat submit, tombol harus loading dan disabled

## Rule Recovery

- jika add to cart gagal, tampilkan toast
- jika payment pending, status order tetap bisa dibuka lagi
- jika payment expired, user harus melihat info jelas dan opsi retry yang aman
