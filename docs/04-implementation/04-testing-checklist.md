# Testing Checklist

## Setup dan Auth

- app bisa dibuka lokal
- asset CSS dan JS termuat
- admin login sukses
- admin login gagal saat kredensial salah

## Catalog

- kategori tampil sesuai urutan
- produk nonaktif tidak tampil
- varian habis diberi status benar
- pencarian bekerja

## Guest Cart

- add produk non-varian langsung masuk cart
- add produk multi-varian membuka bottom sheet
- qty bisa bertambah dan berkurang
- cart tetap ada setelah refresh
- produk habis tidak bisa ditambah

## Variant Sheet

- CTA disabled sebelum varian dipilih
- harga berubah sesuai varian
- qty default satu
- submit sukses menutup sheet dan update sticky cart

## Checkout Pickup

- customer bisa checkout hanya dengan data minimum
- order dan order item tersimpan
- total sesuai cart

## Checkout Delivery

- field delivery wajib muncul
- checkout gagal jika alamat kosong
- data delivery tersimpan benar

## Payment Cash

- payment row cash dibuat saat checkout
- status awal unpaid
- status order guest bisa dibuka

## Payment QRIS

- invoice QRIS berhasil dibuat
- callback sukses mengubah status payment menjadi paid
- callback invalid ditolak dan dilog
- expired mengubah status dengan benar

## Order Tracking

- guest bisa buka status order valid
- guest tidak bisa akses order dengan token salah
- order code bisa disalin

## Admin Order Management

- admin bisa lihat daftar order
- admin bisa ubah status valid
- transisi invalid ditolak
- admin bisa menandai cash paid

## Negative Cases

- item menjadi habis sebelum checkout
- callback duplikat
- cart kosong saat checkout
- payment gateway timeout
- guest cart expired
