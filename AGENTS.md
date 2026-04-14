# Agent Handoff Rules

Dokumen ini adalah titik masuk utama untuk agent coding atau model AI lain yang melanjutkan pekerjaan di project ini.

## Tujuan

- Menjadikan dokumentasi sebagai sumber kebenaran project.
- Memastikan pekerjaan bisa diteruskan walau context percakapan hilang.
- Memaksa setiap perubahan penting ikut memperbarui dokumentasi.

## Aturan Wajib

1. Baca `docs/README.md` sebelum membuat perubahan besar.
2. Untuk keputusan produk, arsitektur, database, UI/UX, atau flow transaksi, cek file docs terkait terlebih dulu.
3. Jika implementasi mengubah keputusan yang sudah tertulis, update dokumen yang relevan pada sesi kerja yang sama.
4. Jangan membuat asumsi baru jika docs sudah punya keputusan tegas.
5. Jika ada konflik antar file docs, ikuti prioritas berikut:
   1. `docs/00-governance/01-documentation-rules.md`
   2. `docs/01-product/*`
   3. `docs/02-architecture/*`
   4. `docs/03-ui-ux/*`
   5. `docs/04-implementation/*`
   6. `docs/05-operations/*`
6. Jangan menambah stack baru yang bertentangan dengan shared hosting tanpa memperbarui docs dan menjelaskan alasannya.
7. Setelah menyelesaikan pekerjaan penting, lakukan update minimal pada:
   - dokumen aturan atau plan yang terdampak
   - status roadmap jika fase berubah
   - file handoff jika ada keputusan penting baru

## Urutan Baca Saat Context Hilang

1. `docs/README.md`
2. `docs/00-governance/01-documentation-rules.md`
3. `docs/00-governance/02-agent-handoff.md`
4. `docs/01-product/01-product-summary.md`
5. `docs/02-architecture/01-app-architecture.md`
6. `docs/02-architecture/02-database-design.md`
7. `docs/03-ui-ux/01-mobile-ui-spec.md`
8. `docs/04-implementation/01-roadmap-sprints.md`
9. dokumen lain sesuai area kerja

## Current Project Direction

- Stack: Laravel 12, Blade, Tailwind CSS, Alpine.js, MySQL.
- Runtime target: shared hosting.
- Customer mayoritas mobile.
- Guest checkout wajib tersedia.
- Fulfillment: pickup dan delivery.
- Stok: boolean `tersedia / habis`, bukan quantity inventory.
- Payment: `cash_outlet` dan `qris_pakasir`.
- Cart guest: session-based guest cart.
- UI utama: mobile-first seperti web app pemesanan mobile modern.

## Kapan Harus Update Dokumentasi

Wajib update docs jika ada perubahan pada:

- scope fitur
- flow checkout
- status order atau payment
- struktur tabel atau kolom
- controller/service/action utama
- pola UI penting
- aturan deployment/shared hosting

## Larangan

- Jangan anggap docs opsional.
- Jangan menunda update docs ke sesi berikutnya untuk perubahan penting.
- Jangan mengganti keputusan final tanpa jejak perubahan di docs.
