# Dokumentasi Project

Dokumentasi ini adalah sumber kebenaran project aplikasi web UMKM toko sembako berbasis Laravel 12. Semua keputusan penting harus tercermin di folder `docs/`.

## Ringkasan

- Platform: web app mobile-first untuk toko sembako.
- Customer bisa checkout tanpa login.
- Fulfillment mendukung `pickup` dan `delivery`.
- Payment mendukung `cash_outlet` dan `qris_pakasir`.
- Target runtime adalah shared hosting tanpa dependency VPS atau worker permanen.

## Stack Final

- Laravel 12
- Blade
- Tailwind CSS
- Alpine.js
- MySQL
- Shared hosting friendly deployment

## Urutan Baca yang Direkomendasikan

1. `00-governance/01-documentation-rules.md`
2. `00-governance/02-agent-handoff.md`
3. `01-product/01-product-summary.md`
4. `01-product/02-mvp-scope.md`
5. `02-architecture/01-app-architecture.md`
6. `02-architecture/02-database-design.md`
7. `03-ui-ux/01-mobile-ui-spec.md`
8. `04-implementation/01-roadmap-sprints.md`
9. dokumen area spesifik yang sedang dikerjakan

## Struktur Dokumen

### Governance

- `00-governance/01-documentation-rules.md`
- `00-governance/02-agent-handoff.md`

### Product

- `01-product/01-product-summary.md`
- `01-product/02-mvp-scope.md`

### Architecture

- `02-architecture/01-app-architecture.md`
- `02-architecture/02-database-design.md`
- `02-architecture/03-order-payment-lifecycle.md`
- `02-architecture/04-shared-hosting-constraints.md`

### UI/UX

- `03-ui-ux/01-mobile-ui-spec.md`
- `03-ui-ux/02-component-inventory.md`
- `03-ui-ux/03-guest-checkout-ux-rules.md`

### Implementation

- `04-implementation/01-roadmap-sprints.md`
- `04-implementation/02-laravel-file-map.md`
- `04-implementation/03-coding-guidelines.md`
- `04-implementation/04-testing-checklist.md`

### Operations

- `05-operations/01-deployment-shared-hosting.md`
- `05-operations/02-env-and-config-checklist.md`

## Aturan Maintenance Dokumentasi

1. Update docs di sesi kerja yang sama saat keputusan penting berubah.
2. Gunakan istilah yang konsisten di semua file:
   - `pickup`
   - `delivery`
   - `cash_outlet`
   - `qris_pakasir`
   - `is_in_stock`
   - `cart_token`
3. Pisahkan dengan jelas antara `MVP` dan `Fase Berikutnya`.
4. Tulis asumsi secara eksplisit jika ada.
5. Jangan menambah kompleksitas arsitektur tanpa memperbarui docs terkait.
