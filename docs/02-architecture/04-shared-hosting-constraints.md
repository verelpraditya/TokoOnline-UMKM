# Shared Hosting Constraints

## Batasan Teknis

- Tidak bisa mengandalkan process manager permanen.
- Tidak aman menjadikan websocket server sebagai dependency utama.
- Redis tidak boleh menjadi syarat wajib runtime.
- Queue worker permanen tidak boleh menjadi fondasi flow inti.
- Resource CPU, RAM, dan I/O terbatas.

## Keputusan Arsitektur Karena Shared Hosting

- Gunakan Laravel monolith.
- Gunakan Blade, bukan frontend SPA berat.
- Gunakan file cache.
- Gunakan request sinkron untuk flow penting checkout dan payment.
- Gunakan cron hanya untuk cleanup dan reconcile.

## Strategi Runtime

- Flow inti checkout harus tetap jalan tanpa queue worker.
- Create payment QRIS dilakukan sinkron.
- Cart dan order status disimpan di database.
- Session admin menggunakan driver yang aman untuk hosting sederhana.

## Strategi Cache

- Gunakan `file` cache driver.
- Cache hanya untuk data ringan dan tidak sensitif.
- Lakukan invalidasi saat produk, kategori, atau banner berubah.

## Strategi Cron

Cron digunakan untuk:

- cleanup guest cart expired
- expire payment yang masih pending
- reconcile payment pending ke gateway

Cron tidak digunakan untuk:

- membuat order
- menghitung total checkout inti
- membuat payment inti jika user sedang menunggu hasil

## Strategi Filesystem

- Simpan upload ke `public/uploads`.
- Jangan bergantung pada symlink jika tidak perlu.
- Optimalkan ukuran gambar sebelum atau saat upload.

## Strategi Build Asset

- Build Tailwind/Vite saat development atau CI.
- Upload asset hasil build ke hosting.
- Jangan mengandalkan proses build frontend di server shared hosting.

## Risiko dan Mitigasi

- Risiko timeout API payment: buat logging lengkap dan tampilkan pesan retry yang jelas.
- Risiko asset besar: kompres gambar dan minimalkan JS.
- Risiko session/cart hilang: gunakan database cart + cookie token.
- Risiko callback gagal: simpan logs dan sediakan reconcile cron.

## Larangan Teknis

- websocket
- Redis wajib
- Node backend terpisah
- Docker-only runtime
- proses daemon wajib hidup
