# Database Design

## Prinsip Desain Database

- Optimalkan untuk MySQL dan Laravel migration.
- Nominal uang disimpan sebagai integer rupiah.
- Stok hanya boolean `is_in_stock`, bukan quantity.
- Cart guest disimpan di database.
- Orders dan payments dipisah.
- Order items menyimpan snapshot agar histori tidak berubah.

## Daftar Tabel

### MVP

1. `users`
2. `categories`
3. `products`
4. `product_variants`
5. `orders`
6. `order_items`
7. `payments`
8. `payment_logs`
9. `promo_banners`

### Fase Berikutnya

12. `vouchers`
13. `voucher_redemptions`

## Kolom Penting per Tabel

### users

- `id`
- `name`
- `phone`
- `password`
- `role`
- `is_active`
- `last_login_at`
- `remember_token`
- `created_at`
- `updated_at`

### categories

- `id`
- `name`
- `slug`
- `description`
- `sort_order`
- `is_active`
- `created_at`
- `updated_at`

### products

- `id`
- `category_id`
- `name`
- `slug`
- `description`
- `image_path`
- `is_active`
- `sort_order`
- `created_at`
- `updated_at`

### product_variants

- `id`
- `product_id`
- `variant_label`
- `sku`
- `barcode`
- `price_amount`
- `compare_at_amount`
- `is_default`
- `is_in_stock`
- `is_active`
- `sort_order`
- `created_at`
- `updated_at`

### orders

- `id`
- `order_code`
- `access_token`
- `customer_name`
- `customer_phone`
- `customer_note`
- `fulfillment_method`
- `delivery_recipient_name`
- `delivery_phone`
- `delivery_address`
- `delivery_note`
- `delivery_area_label`
- `delivery_fee_amount`
- `payment_method`
- `payment_status`
- `status`
- `subtotal_amount`
- `discount_amount`
- `total_amount`
- `placed_at`
- `paid_at`
- `processing_at`
- `ready_at`
- `out_for_delivery_at`
- `completed_at`
- `cancelled_at`
- `expired_at`
- `cancel_reason`
- `created_at`
- `updated_at`

### order_items

- `id`
- `order_id`
- `product_id`
- `product_variant_id`
- `product_name_snapshot`
- `variant_label_snapshot`
- `sku_snapshot`
- `unit_price_amount`
- `qty`
- `line_total_amount`
- `created_at`
- `updated_at`

### payments

- `id`
- `order_id`
- `payment_code`
- `method`
- `provider`
- `status`
- `amount`
- `provider_reference`
- `provider_invoice_id`
- `provider_qr_string`
- `payment_url`
- `expired_at`
- `paid_at`
- `failed_at`
- `cash_received_by_user_id`
- `created_at`
- `updated_at`

### payment_logs

- `id`
- `payment_id`
- `event_type`
- `direction`
- `provider_reference`
- `provider_event_id`
- `http_status`
- `signature_valid`
- `payload`
- `notes`
- `created_at`

### promo_banners

- `id`
- `title`
- `subtitle`
- `image_path`
- `link_type`
- `link_target`
- `sort_order`
- `is_active`
- `starts_at`
- `ends_at`
- `created_by_user_id`
- `created_at`
- `updated_at`

## Tipe Data yang Disarankan

- PK/FK: `BIGINT UNSIGNED`
- nominal uang: `BIGINT UNSIGNED`
- jumlah item: `INT UNSIGNED`
- boolean: `BOOLEAN`
- tanggal event: `DATETIME`
- text pendek: `VARCHAR`
- payload gateway: `LONGTEXT`

## Relasi Antar Tabel

- `categories` 1:N `products`
- `products` 1:N `product_variants`
- `orders` 1:N `order_items`
- `products` 1:N `order_items`
- `product_variants` 1:N `order_items`
- `orders` 1:N `payments`
- `payments` 1:N `payment_logs`
- `users` 1:N `payments` lewat `cash_received_by_user_id`
- `users` 1:N `promo_banners` lewat `created_by_user_id`

## Index yang Wajib Dibuat

### users

- unique `phone`
- index `role`
- index `is_active`

### categories

- unique `slug`
- index `(is_active, sort_order)`

### products

- unique `slug`
- index `category_id`
- index `(category_id, is_active, sort_order)`

### product_variants

- unique `sku`
- unique nullable `barcode`
- index `product_id`
- index `(product_id, is_active, sort_order)`
- index `(product_id, is_default)`
- index `(is_active, is_in_stock)`

### orders

- unique `order_code`
- unique `access_token`
- index `customer_phone`
- index `(status, created_at)`
- index `(payment_status, created_at)`
- index `(payment_method, payment_status)`
- index `(fulfillment_method, status)`

### payments

- unique `payment_code`
- unique nullable `provider_reference`
- unique nullable `provider_invoice_id`
- index `order_id`
- index `(order_id, status)`
- index `(method, status)`
- index `(status, expired_at)`

### payment_logs

- index `payment_id`
- index `(payment_id, created_at)`
- index `provider_reference`
- index `provider_event_id`

## Enum Status

### users.role

- `owner`
- `admin`
- `staff`

### orders.fulfillment_method

- `pickup`
- `delivery`

### orders.payment_method

- `cash_outlet`
- `qris_pakasir`

### orders.payment_status

- `unpaid`
- `pending`
- `paid`
- `failed`
- `expired`

### orders.status

- `placed`
- `processing`
- `ready_for_pickup`
- `out_for_delivery`
- `completed`
- `cancelled`
- `expired`

### payments.method

- `cash_outlet`
- `qris_pakasir`

### payments.provider

- `manual`
- `pakasir`

### payments.status

- `unpaid`
- `pending`
- `paid`
- `failed`
- `expired`

## Field Audit Pembayaran yang Wajib

### orders

- `order_code`
- `customer_phone`
- `payment_method`
- `payment_status`
- `subtotal_amount`
- `delivery_fee_amount`
- `discount_amount`
- `total_amount`
- `placed_at`
- `paid_at`
- `expired_at`

### payments

- `payment_code`
- `order_id`
- `method`
- `provider`
- `status`
- `amount`
- `provider_reference`
- `provider_invoice_id`
- `expired_at`
- `paid_at`
- `failed_at`
- `cash_received_by_user_id`

### payment_logs

- `payment_id`
- `event_type`
- `direction`
- `provider_reference`
- `provider_event_id`
- `http_status`
- `signature_valid`
- `payload`
- `notes`
- `created_at`

## Field yang Sebaiknya Nullable

- `categories.description`
- `products.description`
- `products.image_path`
- `product_variants.variant_label`
- `product_variants.barcode`
- `product_variants.compare_at_amount`
- semua field delivery di orders kecuali jika fulfillment delivery dipilih
- semua timestamp status order selain `placed_at`
- field provider di payment yang belum tersedia sebelum invoice dibuat

## Konvensi Penamaan

- nominal uang pakai suffix `_amount`
- jumlah item pakai suffix `_qty`
- boolean pakai prefix `is_`
- token pakai suffix `_token`
- kode pakai suffix `_code`
- snapshot order item pakai suffix `_snapshot`

## Urutan Migration

### MVP

1. `create_users_table`
2. `create_categories_table`
3. `create_products_table`
4. `create_product_variants_table`
5. `create_orders_table`
6. `create_order_items_table`
7. `create_payments_table`
8. `create_payment_logs_table`
9. `create_promo_banners_table`

### Fase Berikutnya

12. `create_vouchers_table`
13. `create_voucher_redemptions_table`

## ERD Teks

```text
users
  |--< payments.cash_received_by_user_id
  '--< promo_banners.created_by_user_id

categories
  '--< products.category_id

products
  |--< product_variants.product_id
  '--< order_items.product_id

product_variants
  '--< order_items.product_variant_id

orders
  |--< order_items.order_id
  '--< payments.order_id

payments
  '--< payment_logs.payment_id
```

## Aturan Bisnis yang Harus Dijaga

- produk hanya bisa dibeli jika produk aktif dan varian aktif serta `is_in_stock = true`
- satu produk minimal memiliki satu varian
- maksimal satu varian default per produk
- cart guest aktif saat ini session-based sehingga tidak memiliki tabel khusus di database
- `order_items` tidak boleh diubah setelah order dibuat
- payment callback harus idempotent
- produk dan varian yang pernah dipakai order tidak boleh dihapus keras
