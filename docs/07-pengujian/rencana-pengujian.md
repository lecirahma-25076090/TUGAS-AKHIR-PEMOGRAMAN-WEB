# Pengujian Website BloomCraft

## 1. Deskripsi

Pada tahap ini, dilakukan pengujian terhadap website BloomCraft untuk memastikan setiap halaman dan fitur yang telah dikembangkan dapat berjalan sesuai dengan fungsinya. Pengujian dilakukan pada halaman pelanggan maupun halaman admin dengan mencoba berbagai aktivitas yang tersedia pada website.

Pengujian bertujuan untuk mengetahui apakah sistem dapat menerima masukan, memproses data, menyimpan informasi ke database, dan menampilkan hasil sesuai dengan aktivitas pengguna.

Selain menyusun rencana pengujian, pada tahap ini juga dilakukan pengujian langsung terhadap website yang telah selesai dikembangkan. Hasil pengujian dicatat sebagai bahan evaluasi untuk mengetahui fitur yang sudah berjalan dengan baik maupun bagian yang masih memerlukan pemeriksaan atau perbaikan.

## 2. Tujuan Pengujian

Pengujian website BloomCraft dilakukan dengan tujuan sebagai berikut:

1. Memastikan setiap halaman website dapat dibuka dan menampilkan informasi dengan baik.
2. Memeriksa apakah fitur pelanggan berjalan sesuai dengan fungsinya.
3. Memastikan proses pemesanan dan pembayaran dapat diproses oleh sistem.
4. Memastikan data yang dimasukkan dapat tersimpan dan ditampilkan kembali dari database.
5. Memastikan admin dapat mengelola produk, pesanan, pembayaran, dan fitur pendukung lainnya.
6. Mengetahui kesalahan atau kendala yang mungkin terjadi selama penggunaan website.
7. Memastikan hubungan antara halaman website, backend PHP, dan database TiDB Cloud berjalan sesuai kebutuhan.

## 3. Ruang Lingkup Pengujian

Pengujian dilakukan pada beberapa bagian utama website BloomCraft.

### A. Halaman Pelanggan

Pengujian halaman pelanggan meliputi:

- Beranda.
- Katalog buket.
- Detail produk.
- Keranjang.
- Checkout.
- Pembayaran dan unggah bukti pembayaran.
- Konfirmasi pesanan.
- Lacak pesanan.
- Cara Pemesanan.
- Tentang Kami.
- Pengajuan buket custom.
- Respons terhadap penawaran buket custom.

### B. Halaman Admin

Pengujian halaman admin meliputi:

- Login admin.
- Dashboard.
- Pengelolaan produk.
- Pengelolaan stok dan status produk.
- Pengelolaan pesanan.
- Verifikasi pembayaran.
- Pengelolaan buket custom.
- Pengelolaan zona dan biaya ongkir.

### C. Backend dan Database

Pengujian juga mencakup proses pengolahan data dan hubungan aplikasi dengan database, seperti:

- Penyimpanan data pelanggan.
- Penyimpanan pesanan dan detail pesanan.
- Penyimpanan informasi pembayaran.
- Pengunggahan file bukti pembayaran.
- Pengambilan data produk.
- Pembaruan status pesanan dan pembayaran.
- Pengelolaan data pendukung buket custom dan zona ongkir.

## 4. Persiapan Pengujian

Sebelum melakukan pengujian, beberapa kebutuhan yang disiapkan meliputi:

1. Website BloomCraft yang telah dikembangkan.
2. Laptop atau komputer untuk menjalankan dan mengakses website.
3. Browser untuk membuka halaman website.
4. XAMPP sebagai lingkungan server lokal untuk menjalankan aplikasi PHP.
5. Koneksi ke database TiDB Cloud.
6. Data produk dan data pelanggan untuk kebutuhan pengujian.
7. Akun admin untuk menguji fitur pengelolaan website.
8. File gambar untuk menguji proses pengunggahan bukti pembayaran dan foto referensi buket custom.

## 5. Metode Pengujian

Pengujian website BloomCraft menggunakan metode **Black Box Testing**. Metode ini dilakukan dengan mencoba fitur website berdasarkan masukan yang diberikan, kemudian memeriksa apakah keluaran atau hasil yang ditampilkan sudah sesuai dengan fungsi yang diharapkan.

Pengujian dilakukan dari sisi pengguna tanpa harus memeriksa kode program secara langsung. Setiap fitur dicoba melalui halaman website, kemudian hasilnya diamati dan dicatat.

Status hasil pengujian dibagi menjadi:

- **Berhasil:** Fitur berjalan sesuai dengan fungsi yang diuji.
- **Belum diuji:** Belum terdapat hasil pengujian langsung yang dapat dicatat.
- **Perlu perbaikan:** Fitur sudah diuji, tetapi masih ditemukan kendala yang harus diperbaiki.

## 6. Rencana Pengujian

Rencana pengujian dibuat sebagai acuan untuk memeriksa setiap fitur yang tersedia pada website BloomCraft.

### A. Rencana Pengujian Halaman Pelanggan

| No. | Fitur yang Diuji | Hal yang Diperiksa |
|---|---|---|
| 1 | Beranda | Halaman dapat dibuka dan informasi tampil dengan baik. |
| 2 | Katalog Buket | Daftar produk, kategori, harga, dan ketersediaan dapat ditampilkan. |
| 3 | Detail Produk | Informasi nama, gambar, harga, dan deskripsi produk tampil. |
| 4 | Keranjang | Produk dapat ditambahkan dan jumlahnya dapat diubah. |
| 5 | Checkout | Formulir pemesanan dapat diisi dan dikirim. |
| 6 | Pembayaran | Informasi pembayaran ditampilkan dan bukti pembayaran dapat diunggah. |
| 7 | Konfirmasi Pesanan | Kode pesanan ditampilkan setelah pesanan berhasil dibuat. |
| 8 | Lacak Pesanan | Pelanggan dapat melihat perkembangan pesanannya. |
| 9 | Buket Custom | Pelanggan dapat mengajukan permintaan dan mengunggah foto referensi. |
| 10 | Respons Penawaran Custom | Pelanggan dapat memberikan respons terhadap penawaran admin. |
| 11 | Informasi Pengiriman | Zona pengiriman dan biaya ongkir dapat ditampilkan sesuai pilihan wilayah. |
| 12 | Cara Pemesanan dan Tentang Kami | Halaman informasi dapat dibuka dan menampilkan konten dengan baik. |

### B. Rencana Pengujian Halaman Admin

| No. | Fitur yang Diuji | Hal yang Diperiksa |
|---|---|---|
| 1 | Login Admin | Admin dapat masuk menggunakan akun yang valid. |
| 2 | Dashboard | Ringkasan informasi produk, pesanan, dan pembayaran dapat ditampilkan. |
| 3 | Kelola Produk | Admin dapat menambah, mengubah, dan menghapus produk. |
| 4 | Stok dan Status Produk | Admin dapat memperbarui stok dan status ketersediaan. |
| 5 | Kelola Pesanan | Admin dapat melihat detail dan memperbarui status pesanan. |
| 6 | Verifikasi Pembayaran | Admin dapat melihat bukti pembayaran dan memperbarui status verifikasi. |
| 7 | Kelola Buket Custom | Admin dapat melihat permintaan dan foto referensi pelanggan. |
| 8 | Respons Buket Custom | Admin dapat memberikan tanggapan atau penawaran kepada pelanggan. |
| 9 | Kelola Zona Ongkir | Admin dapat mengelola wilayah dan biaya pengiriman. |

## 7. Hasil Pengujian yang Telah Dilaksanakan

Setelah website selesai dikembangkan, dilakukan pengujian langsung terhadap beberapa fitur untuk memeriksa fungsi aplikasi dan penyimpanan data pada database.

Hasil pengujian yang telah dilaksanakan berdasarkan proses pengembangan dan pengujian website adalah sebagai berikut.

### A. Hasil Pengujian Halaman Pelanggan

| No. | Fitur yang Diuji | Hasil Pengujian | Status |
|---|---|---|---|
| 1 | Katalog Produk | Data produk yang tersimpan pada database berhasil ditampilkan pada website. | Berhasil |
| 2 | Checkout dan Pemesanan | Data pesanan pengujian berhasil diproses dan tersimpan pada database. | Berhasil |
| 3 | Pembayaran | Pelanggan dapat mengunggah bukti pembayaran pada proses pengujian. | Berhasil |
| 4 | Pembayaran Tidak Valid | Alur pembayaran yang dinyatakan tidak valid dapat dilanjutkan dengan pengunggahan ulang bukti pembayaran. | Berhasil |
| 5 | Konfirmasi Pembayaran | Informasi pembayaran dapat diproses setelah bukti pembayaran diperiksa oleh admin. | Berhasil |
| 6 | Lacak Pesanan | Kode pesanan digunakan sebagai identitas untuk proses pelacakan pesanan. | Perlu pemeriksaan ulang |
| 7 | Buket Custom | Pengajuan, pengunggahan foto referensi, dan respons penawaran perlu diperiksa berdasarkan skenario pengujian langsung. | Belum diuji |

### B. Hasil Pengujian Halaman Admin

| No. | Fitur yang Diuji | Hasil Pengujian | Status |
|---|---|---|---|
| 1 | Login Admin | Akun admin berhasil digunakan untuk masuk ke halaman admin. | Berhasil |
| 2 | Dashboard | Halaman dashboard telah dikembangkan untuk menampilkan ringkasan informasi website. | Perlu pemeriksaan ulang |
| 3 | Kelola Produk | Data produk yang ditambahkan melalui akun pengguna lain berhasil terlihat pada akun yang terhubung ke database yang sama. | Berhasil |
| 4 | Kelola Pesanan | Data pesanan hasil pengujian tersimpan dan dapat diperiksa melalui database. | Berhasil |
| 5 | Verifikasi Pembayaran | Admin berhasil memeriksa bukti pembayaran dan mengubah status pembayaran menjadi valid. | Berhasil |
| 6 | Pembaruan Status Pesanan | Setelah pembayaran dinyatakan valid, status pesanan berhasil diperbarui menjadi diproses. | Berhasil |
| 7 | Kelola Buket Custom | Perlu pemeriksaan langsung terhadap proses pengelolaan permintaan dan penawaran custom. | Belum diuji |
| 8 | Kelola Zona Ongkir | Perlu pemeriksaan langsung terhadap proses penambahan dan perubahan data zona ongkir. | Belum diuji |

### C. Hasil Pengujian Backend dan Database

| No. | Bagian yang Diuji | Hasil Pengujian | Status |
|---|---|---|---|
| 1 | Koneksi Database | Aplikasi berhasil terhubung dengan database TiDB Cloud. | Berhasil |
| 2 | Penyimpanan Pesanan | Data pesanan pengujian berhasil tersimpan pada database. | Berhasil |
| 3 | Penyimpanan Pembayaran | Data pembayaran dan statusnya berhasil diperiksa pada database. | Berhasil |
| 4 | Pembaruan Status | Perubahan status pembayaran dan pesanan berhasil tersimpan. | Berhasil |
| 5 | Penyimpanan Bukti Pembayaran | Proses pengunggahan bukti pembayaran berhasil dilakukan pada pengujian. | Berhasil |
| 6 | Pemeriksaan Sintaks PHP | File `proses_pembayaran.php` berhasil melewati pemeriksaan sintaks PHP tanpa kesalahan. | Berhasil |

Berdasarkan pengujian transaksi yang pernah dilakukan, salah satu pesanan uji berhasil melewati proses pembayaran, pemeriksaan bukti oleh admin, hingga perubahan status pesanan menjadi diproses. Hal ini menunjukkan bahwa alur pembayaran dan pembaruan status telah berhasil diuji pada skenario tersebut.

## 8. Evaluasi Hasil Pengujian

Berdasarkan pengujian yang telah dilaksanakan, beberapa fungsi utama BloomCraft telah berhasil dijalankan, terutama proses koneksi database, penyimpanan pesanan, pengunggahan bukti pembayaran, serta verifikasi pembayaran oleh admin.

Pengujian juga menunjukkan bahwa perubahan data pada database TiDB Cloud dapat digunakan oleh aplikasi yang terhubung ke database tersebut.

Meskipun demikian, pengujian perlu mencakup seluruh fitur yang tersedia agar setiap bagian website dapat diperiksa secara menyeluruh. Fitur yang belum memiliki catatan pengujian langsung perlu diuji kembali, terutama proses buket custom, pengaturan zona ongkir, dan seluruh halaman informasi pelanggan.

Apabila ditemukan kesalahan selama pengujian, perbaikan dilakukan pada bagian yang bermasalah, kemudian fitur tersebut diuji kembali untuk memastikan hasilnya sudah sesuai.

## 9. Kesimpulan Pengujian

Pengujian website BloomCraft dilakukan untuk memeriksa kesesuaian fungsi sistem dengan kebutuhan yang telah ditentukan. Berdasarkan hasil pengujian yang telah dilaksanakan, beberapa proses utama seperti koneksi database, penyimpanan pesanan, pengunggahan bukti pembayaran, dan verifikasi pembayaran telah berhasil dijalankan.

Hasil tersebut menjadi bukti bahwa bagian utama sistem telah dapat bekerja sesuai dengan skenario yang diuji. Pengujian terhadap fitur lainnya tetap perlu dilakukan agar seluruh fungsi website BloomCraft dapat dipastikan berjalan dengan baik.
