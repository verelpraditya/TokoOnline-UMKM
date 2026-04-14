# Order and Payment Lifecycle

## Prinsip Utama

- Pisahkan `order status` dan `payment status`.
- Payment adalah entitas terpisah dari order.
- Satu order bisa punya lebih dari satu attempt payment, tetapi hanya satu payment aktif pada satu waktu.
- Semua perubahan status penting harus sinkron dan bisa diaudit.

## Order Lifecycle

Status order final:

- `placed`
- `processing`
- `ready_for_pickup`
- `out_for_delivery`
- `completed`
- `cancelled`
- `expired`

## Aturan Transisi Order

Transisi yang diizinkan:

- `placed -> processing`
- `processing -> ready_for_pickup`
- `processing -> out_for_delivery`
- `ready_for_pickup -> completed`
- `out_for_delivery -> completed`
- `placed -> cancelled`
- `placed -> expired`
- `processing -> cancelled`

Transisi yang ditolak:

- `completed -> processing`
- `cancelled -> completed`
- `expired -> processing`

## Payment Lifecycle

Status payment final:

- `unpaid`
- `pending`
- `paid`
- `failed`
- `expired`

## Flow Cash di Outlet

1. Customer checkout dengan `cash_outlet`.
2. Order dibuat dengan `status = placed`.
3. Payment dibuat dengan `method = cash_outlet`, `provider = manual`, `status = unpaid`.
4. Admin memproses order.
5. Saat customer membayar, staff menandai payment `paid`.
6. Sistem mengisi `cash_received_by_user_id` dan `paid_at`.

## Flow QRIS Pakasir

1. Customer checkout dengan `qris_pakasir`.
2. Order dibuat dengan `status = placed`.
3. Payment dibuat dan request invoice ke Pakasir dikirim sinkron.
4. Sistem menyimpan `provider_reference`, `provider_invoice_id`, payload penting, dan `expired_at`.
5. User melihat halaman QRIS atau instruksi pembayaran.
6. Callback Pakasir mengubah status payment.
7. Jika sukses, order `payment_status` ikut menjadi `paid`.
8. Jika expired, order `payment_status` ikut menjadi `expired`.

## Status Implementasi Saat Ini

- Flow checkout dan payment QRIS sudah dibangun end-to-end.
- Adapter payment provider saat ini masih berupa `PakasirGateway` stub.
- QRIS page, countdown, polling status, retry payment, dan webhook-ready flow sudah tersedia.
- Saat credential/API Pakasir tersedia, integrasi real difokuskan di adapter `PakasirGateway` dan mapping payload webhook.

## Status Sinkronisasi Order dan Payment

- Jika payment `paid`, order `payment_status` harus `paid`.
- Jika QRIS `pending`, order `payment_status` harus `pending`.
- Jika QRIS `expired`, order `payment_status` harus `expired`.
- Order status operasional tidak otomatis menjadi `completed` hanya karena payment `paid`.

## Callback dan Reconcile

- Callback wajib diverifikasi signature-nya.
- Callback harus idempotent.
- Payload callback disimpan di `payment_logs`.
- Sediakan reconcile berbasis cron untuk payment pending yang butuh sinkronisasi ulang.

## Edge Cases Penting

- item yang tadinya tersedia bisa menjadi habis sebelum checkout final
- callback duplikat dari gateway
- payment gateway timeout saat create invoice
- order cash dibayar manual oleh staff yang berbeda
- QRIS expired tetapi user masih membuka halaman lama

## Aturan Operasional

- Jangan ubah total order setelah payment dibuat.
- Jika perlu retry payment, buat attempt payment baru.
- Jangan hapus payment logs.
- Semua aksi mark paid manual harus tercatat siapa pelakunya.
