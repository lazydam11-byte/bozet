# BOZET STORE: Requirements (v0.3)

Proyek belajar, dijalankan di localhost. PHP native, MySQL, HTML, CSS, sedikit JavaScript.

## 1. Role
- **Customer:** melihat produk dan berbelanja.
- **Admin:** mengelola toko.

## 2. Functional Requirements: Customer
- FR-01: Customer dapat mendaftar akun.
- FR-02: Customer dapat login dan logout.
- FR-03: Customer dapat melihat katalog dan detail produk.
- FR-04: Customer dapat memfilter produk berdasarkan kategori dan koleksi.
- FR-05: Customer dapat memilih varian (edisi atau ukuran) jika tersedia.
- FR-06: Customer dapat menambah, mengubah, dan menghapus isi keranjang.
- FR-07: Customer dapat melakukan checkout dengan mengisi alamat pengiriman.
- FR-08: Customer dapat membayar (penuh atau DP) lewat tombol bayar simulasi.
- FR-09: Customer dapat melunasi sisa pembayaran pre-order.
- FR-10: Customer dapat melihat status dan riwayat pesanan.
- FR-11: Customer dapat mengonfirmasi bahwa pesanan sudah diterima.

## 3. Functional Requirements: Admin
- FR-12: Admin dapat login dan logout.
- FR-13: Admin dapat mengelola produk, varian, kategori, dan koleksi.
- FR-14: Admin dapat mengelola stok.
- FR-15: Admin dapat mengatur kuota pre-order.
- FR-16: Admin dapat menandai produk pre-order sudah jadi.
- FR-17: Admin dapat melihat dan mengubah status pesanan.
- FR-18: Admin dapat menentukan barang kompensasi untuk produk cacat.

## Functional Requirements: Sistem
- FR-19: Sistem menghanguskan pesanan yang lewat batas pembayaran.
- FR-20: Sistem menandai pesanan selesai otomatis jika lewat estimasi pengiriman + 12 jam tanpa konfirmasi.
- Pengecekan FR-19 dan FR-20 dilakukan saat halaman pesanan dibuka.

## 4. Business Rules
- BR-01: Penjualan terdiri dari Ready Stock dan Pre-order.
- BR-02: Ready Stock dibayar penuh.
- BR-03: Pre-order dibayar dengan DP 60%, lalu dilunasi.
- BR-04: Pembayaran pertama paling lambat 1x24 jam sejak checkout; lewat itu pesanan hangus.
- BR-05: Pelunasan paling lambat 2x24 jam sejak produk jadi; lewat itu pesanan batal dan DP hangus.
- BR-06: Pre-order tidak dapat dibatalkan oleh Customer.
- BR-07: Pre-order memiliki kuota; kuota kembali jika pesanan hangus.
- BR-08: Stok dikurangi setelah pembayaran berhasil. Untuk simulasi, stok dianggap selalu tersedia.
- BR-09: Pesanan dikirim setelah lunas.
- BR-10: Ongkir bernilai tetap.
- BR-11: Keterlambatan pengiriman menjadi tanggung jawab ekspedisi.
- BR-12: Produk cacat produksi diberi kompensasi barang gratis yang ditentukan Admin.
- BR-13: Ready Stock tidak dapat dibatalkan manual; jika tidak dibayar, hangus setelah 1x24 jam.
- BR-14: Pesanan dikirim memiliki estimasi (misalnya 2 hari).
- BR-15: Satu pesanan hanya berisi satu jenis penjualan (Ready Stock atau Pre-order).
- BR-16: Setiap produk memiliki minimal satu varian (`Default` jika tanpa pilihan).
- BR-17: Kuota dihitung dari pesanan pre-order yang tidak hangus.
- BR-18: Satu produk pre-order hanya memiliki satu gelombang produksi.

## 5. Non-Functional Requirements
- NFR-01: Password disimpan dengan `password_hash`.
- NFR-02: Query database memakai prepared statement (PDO).
- NFR-03: Form dilindungi token CSRF.
- NFR-04: Halaman Admin hanya bisa diakses Admin.
- NFR-05: Tampilan nyaman di desktop dan HP.

## 6. Status Pesanan
`menunggu_pembayaran`, `diproses`, `menunggu_produksi`, `menunggu_pelunasan`, `dikirim`, `selesai`, `hangus`

- Ready Stock: menunggu_pembayaran → diproses → dikirim → selesai
- Pre-order: menunggu_pembayaran → menunggu_produksi → menunggu_pelunasan → dikirim → selesai
- `hangus`: dari menunggu_pembayaran atau menunggu_pelunasan