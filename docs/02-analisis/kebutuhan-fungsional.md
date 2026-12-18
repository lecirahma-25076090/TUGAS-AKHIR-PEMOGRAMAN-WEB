# Analisis Kebutuhan Fungsional

Kebutuhan fungsional merupakan kebutuhan yang menjelaskan fungsi-fungsi yang tersedia dan dapat dijalankan oleh Sistem Pemesanan Buket Berbasis Web BloomCraft. Kebutuhan ini disusun berdasarkan fitur yang telah dikembangkan pada website, baik dari sisi pelanggan maupun admin. Setiap fungsi disesuaikan dengan proses penggunaan website, mulai dari melihat produk, melakukan pemesanan, pembayaran, hingga pengelolaan pesanan oleh admin.

## 1. Kebutuhan Fungsional Pelanggan

| Kode | Halaman | Kebutuhan Fungsional |
|---|---|---|
| KF-01 | Beranda | Sistem menampilkan halaman utama yang berisi informasi mengenai BloomCraft, produk unggulan, dan navigasi menuju halaman lainnya. |
| KF-02 | Katalog Buket | Sistem menampilkan daftar produk buket berdasarkan kategori beserta gambar, nama produk, harga, dan informasi ketersediaannya. |
| KF-03 | Detail Produk | Sistem menampilkan informasi lebih lengkap mengenai produk yang dipilih, meliputi gambar, nama produk, harga, deskripsi, dan informasi ketersediaan. |
| KF-04 | Keranjang | Sistem menampilkan produk yang telah dipilih pelanggan, jumlah produk, harga, dan total harga pesanan. |
| KF-05 | Keranjang | Sistem memungkinkan pelanggan mengubah jumlah produk atau menghapus produk dari keranjang. |
| KF-06 | Checkout | Sistem menyediakan formulir untuk memasukkan data pelanggan, seperti nama, nomor WhatsApp, email (opsional), alamat pengiriman, tanggal pengiriman, dan catatan tambahan. |
| KF-07 | Checkout | Sistem menampilkan ringkasan produk, jumlah pesanan, total harga, serta informasi biaya pengiriman sebelum pesanan dikonfirmasi. |
| KF-08 | Checkout | Sistem memungkinkan pelanggan melakukan pemesanan tanpa harus membuat akun atau login. |
| KF-09 | Pemesanan Custom | Sistem menyediakan fasilitas bagi pelanggan untuk mengajukan permintaan buket custom sesuai kebutuhan dan keinginan. |
| KF-10 | Pemesanan Custom | Sistem memungkinkan pelanggan mengisi informasi permintaan custom dan mengunggah foto referensi buket apabila diperlukan. |
| KF-11 | Pemesanan Custom | Sistem menampilkan informasi tanggapan atau penawaran dari admin terkait permintaan buket custom. |
| KF-12 | Pemesanan Custom | Sistem menyediakan fasilitas bagi pelanggan untuk memberikan respons atau persetujuan terhadap penawaran yang diberikan admin sesuai proses pemesanan. |
| KF-13 | Pembayaran | Sistem menampilkan informasi pembayaran berdasarkan pesanan yang harus diselesaikan pelanggan. |
| KF-14 | Pembayaran | Sistem menyediakan fasilitas bagi pelanggan untuk mengunggah bukti pembayaran melalui website. |
| KF-15 | Pembayaran | Sistem memberikan informasi mengenai status pembayaran agar pelanggan dapat mengetahui apakah pembayaran masih menunggu verifikasi atau telah dinyatakan valid. |
| KF-16 | Konfirmasi Pesanan | Sistem menampilkan informasi setelah pesanan berhasil dibuat, termasuk kode pesanan sebagai identitas pesanan pelanggan. |
| KF-17 | Lacak Pesanan | Sistem menyediakan formulir untuk memasukkan kode pesanan dan nomor WhatsApp yang digunakan saat pemesanan. |
| KF-18 | Lacak Pesanan | Sistem menampilkan informasi detail dan perkembangan status pesanan apabila data yang dimasukkan sesuai. |
| KF-19 | Lacak Pesanan | Sistem menampilkan pemberitahuan apabila kode pesanan atau nomor WhatsApp tidak sesuai atau pesanan tidak ditemukan. |
| KF-20 | Cara Pemesanan | Sistem menampilkan informasi mengenai tahapan pemesanan buket melalui website BloomCraft. |
| KF-21 | Tentang Kami | Sistem menampilkan informasi mengenai BloomCraft sebagai website pemesanan buket. |

## 2. Kebutuhan Fungsional Admin

| Kode | Halaman | Kebutuhan Fungsional |
|---|---|---|
| KF-22 | Login Admin | Sistem menyediakan halaman login agar admin dapat masuk ke halaman pengelolaan website menggunakan akun yang telah terdaftar. |
| KF-23 | Dashboard Admin | Sistem menampilkan ringkasan informasi pengelolaan, seperti jumlah produk, pesanan, dan informasi pembayaran yang memerlukan perhatian admin. |
| KF-24 | Kelola Produk | Sistem menampilkan daftar produk buket yang tersimpan di dalam database. |
| KF-25 | Kelola Produk | Sistem memungkinkan admin menambahkan produk baru beserta informasi nama produk, kategori, harga, stok, deskripsi, dan gambar. |
| KF-26 | Kelola Produk | Sistem memungkinkan admin mengubah informasi produk yang telah tersedia. |
| KF-27 | Kelola Produk | Sistem memungkinkan admin mengatur stok dan status ketersediaan produk. |
| KF-28 | Kelola Pesanan | Sistem menampilkan daftar pesanan pelanggan yang masuk melalui website. |
| KF-29 | Kelola Pesanan | Sistem memungkinkan admin melihat detail pesanan, termasuk informasi pelanggan, produk yang dipesan, dan informasi pengiriman. |
| KF-30 | Kelola Pesanan | Sistem memungkinkan admin memperbarui status pesanan sesuai proses pengerjaan. |
| KF-31 | Verifikasi Pembayaran | Sistem menampilkan informasi pembayaran beserta bukti pembayaran yang telah diunggah pelanggan. |
| KF-32 | Verifikasi Pembayaran | Sistem memungkinkan admin memeriksa bukti pembayaran dan menentukan hasil verifikasi pembayaran. |
| KF-33 | Verifikasi Pembayaran | Sistem memperbarui status pembayaran dan status pesanan berdasarkan hasil verifikasi yang dilakukan admin. |
| KF-34 | Kelola Custom | Sistem menampilkan daftar permintaan buket custom yang diajukan oleh pelanggan. |
| KF-35 | Kelola Custom | Sistem memungkinkan admin melihat detail permintaan custom dan foto referensi yang dikirimkan pelanggan. |
| KF-36 | Kelola Custom | Sistem memungkinkan admin memberikan respons dan penawaran terhadap permintaan buket custom. |
| KF-37 | Kelola Custom | Sistem memungkinkan admin mengelola proses permintaan custom berdasarkan respons dan persetujuan pelanggan. |
| KF-38 | Kelola Zona Pengiriman | Sistem menampilkan data zona pengiriman yang digunakan dalam proses pemesanan. |
| KF-39 | Kelola Zona Pengiriman | Sistem memungkinkan admin mengelola informasi zona dan biaya pengiriman yang menjadi acuan perhitungan biaya pengiriman pelanggan. |

## 3. Kebutuhan Fungsional Tambahan

1. Sistem menyimpan data produk, pelanggan, pesanan, detail pesanan, dan pembayaran ke dalam database agar dapat digunakan kembali sesuai kebutuhan proses pemesanan.
2. Sistem menghasilkan kode pesanan sebagai identitas setiap pesanan yang dibuat pelanggan.
3. Sistem menghubungkan data pesanan dengan informasi pelanggan yang dimasukkan saat checkout.
4. Sistem menyimpan informasi pembayaran dan bukti pembayaran yang dikirimkan pelanggan untuk diperiksa oleh admin.
5. Sistem memungkinkan pelanggan mengunggah kembali bukti pembayaran apabila bukti sebelumnya dinyatakan tidak valid, sesuai ketentuan sistem.
6. Sistem menyimpan dan memperbarui status pesanan serta status pembayaran agar informasi perkembangan transaksi dapat ditampilkan kepada pelanggan dan admin.
7. Sistem menghitung biaya pengiriman berdasarkan informasi zona dan ketentuan biaya yang telah dikelola oleh admin.
8. Sistem menghubungkan proses permintaan custom dengan respons, penawaran, dan persetujuan pelanggan.
9. Sistem menghubungkan halaman pelanggan dan halaman admin melalui database yang sama sehingga perubahan data dapat digunakan oleh kedua bagian sistem.
10. Sistem menyediakan navigasi antarhalaman untuk membantu pelanggan dan admin menjalankan fungsi website sesuai hak akses masing-masing.
