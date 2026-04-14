# Agent Handoff

Dokumen ini ditujukan agar model AI atau developer lain bisa melanjutkan pekerjaan dengan cepat walau context percakapan hilang.

## Snapshot Keputusan Final Saat Ini

- Project adalah aplikasi web mobile-first untuk UMKM toko sembako.
- Stack final: Laravel 12, Blade, Tailwind CSS, Alpine.js, MySQL.
- Deployment target: shared hosting.
- Customer tidak wajib login.
- Guest checkout wajib tersedia.
- Fulfillment mendukung `pickup` dan `delivery`.
- Tidak ada quantity stock. Stock hanya boolean `is_in_stock`.
- Customer tidak memakai email, cukup nama dan nomor WhatsApp.
- Admin internal login memakai nomor phone + password.
- Cart guest aktif saat ini disimpan di session Laravel.
- Produk yang punya lebih dari satu varian harus membuka bottom sheet pemilihan varian saat klik `Tambah`.
- Payment method final: `cash_outlet` dan `qris_pakasir`.

## File Paling Penting untuk Dibaca Dulu

1. `docs/01-product/01-product-summary.md`
2. `docs/02-architecture/01-app-architecture.md`
3. `docs/02-architecture/02-database-design.md`
4. `docs/03-ui-ux/01-mobile-ui-spec.md`
5. `docs/04-implementation/01-roadmap-sprints.md`

## Cara Melanjutkan Project dengan Aman

1. Tentukan fase aktif dari `docs/04-implementation/01-roadmap-sprints.md`.
2. Baca file map pada `docs/04-implementation/02-laravel-file-map.md`.
3. Baca guideline pada `docs/04-implementation/03-coding-guidelines.md`.
4. Saat membuat perubahan, pastikan tidak bertentangan dengan `02-architecture` dan `03-ui-ux`.
5. Setelah perubahan selesai, update docs yang terdampak.

## Checklist Handoff Singkat

- fitur yang sudah selesai
- fase roadmap yang sedang aktif
- keputusan baru yang belum masuk docs
- file yang sedang diubah
- testing manual yang sudah dilakukan
- blocker atau risiko baru

## Kebijakan Update Handoff

Jika ada perubahan besar, tambahkan catatan singkat di file ini pada section baru `Update Terbaru`.

## Update Terbaru

- Dokumentasi awal project dibuat sebagai fondasi sebelum coding aplikasi dimulai.
- Laravel 12 sudah di-bootstrap ke workspace root.
- Auth admin awal sudah diarahkan ke `/admin/login` dengan login via phone + password.
- Root customer sementara menggunakan shell store placeholder sebelum fase katalog dimulai.
- Verifikasi lokal saat ini memakai MySQL, bukan SQLite, karena driver `pdo_sqlite` tidak tersedia di PHP 8.2 yang aktif.
- Fase 3 sudah terimplementasi: admin CRUD kategori, produk, varian, dan banner promo.
- Upload gambar saat ini memakai `public/uploads/products` dan `public/uploads/banners`.
- Repeater varian produk di admin memakai Alpine.js pada form create/edit produk.
- Fase 4 sudah terimplementasi: katalog customer mobile, kategori horizontal, product card, sticky cart, dan mini-cart drawer.
- Selector kategori store aktif saat ini memakai bottom sheet `Semua kategori` dengan icon kategori, bukan chip horizontal penuh.
- Cart customer saat ini session-based sesuai instruksi implementasi terbaru, bukan database cart.
- Endpoint cart store tersedia di `/cart/items` dan `/cart/summary`.
- Fase 6 sudah terimplementasi: checkout guest, order creation, cash flow, QRIS page, polling status, retry payment, dan status order.
- Integrasi payment gateway saat ini memakai `PakasirGateway` stub karena credential/API Pakasir belum tersedia.
- Webhook endpoint sudah siap di `/webhooks/pakasir` dengan verifikasi signature HMAC stub.
- Fase 10 sudah terimplementasi: admin order management dengan `Admin\OrderController` (index, show, updateStatus, markCashPaid), `UpdateOrderStatusRequest`, 4 route baru di `routes/admin.php`, dan views `admin/orders/index.blade.php` + `admin/orders/show.blade.php`.
- Dashboard admin diperbarui dengan stats operasional realtime (order baru, diproses, siap/dikirim, pendapatan hari ini, cash belum bayar) dan tabel order terbaru.
- UI storefront terbaru mencakup modal konfirmasi checkout, halaman `store/info`, tombol scroll-to-top di home, top loading bar di layout store, dan empty state tambahan pada history serta kategori kosong.
- Order cash/COD sekarang diarahkan ke halaman sukses `store/orders/success.blade.php` setelah checkout. Flow QRIS tetap masuk ke halaman pembayaran QRIS terlebih dulu, lalu baru diarahkan ke success page setelah status payment `paid`.
- Konfigurasi informasi toko sekarang tersedia lewat `config/store.php` dan variabel `.env` `STORE_*`.
- Fase aktif berikutnya: Fase 11 (Hardening - cleanup cart, expire payment, rate limiting) atau integrasi real Pakasir jika credential sudah tersedia.
- Seeder default sekarang mencakup `AdminUserSeeder` dan `CatalogSeeder`, jadi local demo katalog langsung terisi setelah `migrate:fresh --seed`.
