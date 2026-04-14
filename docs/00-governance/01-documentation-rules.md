# Documentation Rules

Dokumen ini mengatur bagaimana dokumentasi project harus dipakai dan dipelihara.

## Tujuan

- Menjaga kontinuitas kerja lintas sesi.
- Memudahkan handoff ke model AI lain atau developer lain.
- Menjaga agar implementasi tidak melenceng dari keputusan final.

## Prinsip Utama

1. Dokumentasi adalah sumber kebenaran, bukan pelengkap.
2. Implementasi harus mengikuti dokumen yang sudah final.
3. Perubahan penting pada implementasi wajib diikuti update docs.
4. Jika ada keputusan baru, dokumentasikan sebelum atau bersamaan dengan implementasi besar.
5. Docs harus cukup jelas untuk dipahami tanpa context chat sebelumnya.

## Scope yang Wajib Terdokumentasi

- keputusan produk
- scope MVP dan non-MVP
- arsitektur aplikasi
- desain database
- lifecycle order dan payment
- aturan UI/UX penting
- roadmap implementasi
- deployment dan operasi shared hosting

## Format Penulisan

- Gunakan bahasa Indonesia.
- Gunakan heading pendek dan jelas.
- Tulis keputusan tegas, bukan daftar opsi yang menggantung.
- Jika ada asumsi, tulis dalam section `Asumsi`.
- Gunakan istilah yang konsisten antar file.

## Konvensi Istilah

- fulfillment: `pickup`, `delivery`
- payment method: `cash_outlet`, `qris_pakasir`
- stock: `is_in_stock`
- cart identifier: `cart_token`
- customer number: `phone` atau `customer_phone`

## Aturan Update

Wajib update dokumentasi jika ada perubahan pada:

- status atau flow checkout
- tabel, kolom, atau enum database
- file map utama Laravel
- integrasi payment
- aturan shared hosting
- pola UI utama customer atau admin

## Minimum Update Setelah Pekerjaan Besar

Setelah pekerjaan besar selesai, update minimal:

1. file plan atau roadmap yang terdampak
2. file arsitektur atau database jika ada perubahan struktur
3. file handoff jika ada keputusan penting baru

## Resolusi Konflik Antar Dokumen

Jika ada konflik isi:

1. ikuti dokumen governance
2. lalu dokumen product
3. lalu dokumen architecture
4. lalu dokumen UI/UX
5. lalu dokumen implementation
6. lalu dokumen operations

Jika konflik tidak bisa diputuskan, tambahkan catatan eksplisit di docs sebelum lanjut implementasi besar.
