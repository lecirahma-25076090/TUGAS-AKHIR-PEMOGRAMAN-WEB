**Ruang Lingkup**

Sistem Pemesanan Buket Berbasis Web BloomCraft dikembangkan untuk membantu pelanggan dalam melihat produk dan melakukan pemesanan buket secara online, serta membantu penjual dalam mengelola produk, pesanan, pembayaran, dan permintaan buket custom. Sistem ini memiliki dua bagian utama, yaitu halaman pelanggan dan halaman admin yang saling terhubung melalui database.
Adapun ruang lingkup sistem yang dikembangkan adalah sebagai berikut.

**A. Ruang Lingkup Halaman Pelanggan**

1.	Beranda
Menampilkan halaman utama website yang berisi informasi mengenai BloomCraft, produk unggulan, serta navigasi untuk memudahkan pelanggan mengakses halaman lainnya.

3.	Katalog Buket
Menampilkan daftar produk buket yang tersedia beserta gambar, nama produk, harga, kategori, dan informasi lainnya. Pelanggan dapat melihat berbagai pilihan buket berdasarkan kategori yang disediakan.

5.	Detail Produk
Menampilkan informasi lebih lengkap mengenai produk yang dipilih, seperti nama produk, gambar, harga, deskripsi, dan informasi ketersediaan produk sebelum pelanggan melakukan pemesanan.

7.	Keranjang
Menampilkan produk yang telah dipilih pelanggan, jumlah produk, harga, dan total harga pesanan. Pelanggan dapat mengatur jumlah produk atau menghapus produk dari keranjang sebelum melanjutkan ke checkout.

9.	Checkout
Menyediakan formulir pemesanan yang harus diisi pelanggan, meliputi nama, nomor WhatsApp, email (opsional), alamat pengiriman, tanggal pengiriman, serta catatan tambahan jika diperlukan. Pada tahap ini pelanggan dapat memeriksa kembali detail pesanan dan informasi biaya pengiriman sebelum menyelesaikan pemesanan.

11.	Pemesanan Buket Custom
Menyediakan fasilitas bagi pelanggan yang ingin memesan buket sesuai keinginan atau kebutuhan tertentu. Pelanggan dapat mengirimkan informasi permintaan custom beserta foto referensi apabila diperlukan. Permintaan tersebut selanjutnya dapat ditinjau dan ditanggapi oleh admin melalui halaman pengelolaan.

13.	Pembayaran
Menampilkan informasi pembayaran berdasarkan pesanan yang dibuat pelanggan serta menyediakan fasilitas untuk mengunggah bukti pembayaran. Bukti pembayaran yang dikirimkan pelanggan akan diperiksa terlebih dahulu oleh admin sebelum dinyatakan valid.

15.	Konfirmasi Pesanan
Menampilkan informasi setelah pelanggan berhasil membuat pesanan, termasuk kode pesanan yang digunakan sebagai identitas pesanan dan untuk melakukan pelacakan.

17.	Lacak Pesanan
Menyediakan fasilitas bagi pelanggan untuk melihat perkembangan pesanan dengan memasukkan kode pesanan dan nomor WhatsApp yang digunakan saat pemesanan. Informasi yang ditampilkan meliputi detail dan status pesanan sesuai proses yang sedang berlangsung.

19.	Cara Pemesanan
Menampilkan panduan mengenai tahapan pemesanan melalui website BloomCraft agar pelanggan dapat memahami proses pemesanan, pembayaran, dan pelacakan pesanan.

21.	Tentang Kami
Menampilkan informasi mengenai BloomCraft sebagai website pemesanan buket.

**B. Ruang Lingkup Halaman Admin**
1.	Login Admin
Menyediakan halaman login sebagai akses bagi admin sebelum masuk ke halaman pengelolaan website. Admin harus menggunakan akun yang telah terdaftar untuk mengakses fitur pengelolaan.

3.	Dashboard Admin
Menampilkan ringkasan informasi pengelolaan website, seperti jumlah produk, pesanan, serta informasi pembayaran yang memerlukan perhatian admin.

5.	Kelola Produk
Menyediakan fasilitas bagi admin untuk melihat, menambahkan, dan mengubah informasi produk buket. Informasi yang dikelola meliputi nama produk, kategori, harga, stok, deskripsi, gambar, dan status ketersediaan produk.

7.	Kelola Pesanan
Menampilkan data pesanan pelanggan yang masuk melalui website. Admin dapat melihat detail pesanan, memeriksa informasi pelanggan dan pengiriman, serta memperbarui status pesanan sesuai proses pengerjaan.

9.	Verifikasi Pembayaran
Menampilkan informasi pembayaran beserta bukti pembayaran yang telah diunggah pelanggan. Admin dapat memeriksa bukti pembayaran dan menentukan hasil verifikasi sesuai kondisi pembayaran. Hasil verifikasi akan memengaruhi pembaruan status pembayaran dan pesanan.

11.	Kelola Pemesanan Custom
Menyediakan fasilitas bagi admin untuk melihat dan menangani permintaan buket custom dari pelanggan. Admin dapat meninjau permintaan, memberikan respons atau penawaran, serta mengelola proses persetujuan sesuai permintaan yang diajukan pelanggan.

13.	Kelola Zona dan Biaya Pengiriman
Menyediakan fasilitas bagi admin untuk mengelola informasi zona pengiriman dan biaya pengiriman yang digunakan dalam proses pemesanan. Informasi tersebut menjadi acuan dalam perhitungan biaya pengiriman pelanggan.

**C. Batasan Pengembangan Sistem**
1.	Website berfokus pada pemesanan buket, pengelolaan produk, pembayaran, dan pengelolaan pesanan secara online.
2.	Pelanggan tidak perlu membuat akun atau melakukan login untuk melihat produk dan melakukan pemesanan melalui website.
3.	Data pelanggan yang diperlukan dalam proses pemesanan meliputi nama, nomor WhatsApp, alamat pengiriman, tanggal pengiriman, serta email apabila pelanggan ingin mengisinya.
4.	Pelacakan pesanan dilakukan menggunakan kode pesanan dan nomor WhatsApp yang digunakan pelanggan saat melakukan pemesanan.
5.	Pembayaran dilakukan melalui metode pembayaran yang disediakan pada website. Pelanggan mengunggah bukti pembayaran untuk diperiksa dan diverifikasi oleh admin.
6.	Website tidak menggunakan proses pembayaran otomatis melalui payment gateway. Pemeriksaan pembayaran dilakukan oleh admin berdasarkan bukti pembayaran yang dikirimkan pelanggan.
7.	Pemesanan buket custom dilakukan melalui pengajuan permintaan pelanggan dan ditangani oleh admin melalui proses respons, penawaran, serta persetujuan sesuai fitur yang tersedia.
8.	Perhitungan biaya pengiriman mengikuti zona dan ketentuan biaya pengiriman yang telah dikelola melalui halaman admin.
9.	Pengelolaan produk, pesanan, pembayaran, permintaan custom, dan zona pengiriman dilakukan melalui halaman admin yang hanya dapat diakses setelah admin berhasil login.
10.	Website dikembangkan menggunakan PHP sebagai bahasa pemrograman backend, serta HTML, CSS, dan JavaScript untuk membangun tampilan dan interaksi halaman website.
11.	Database menggunakan TiDB Cloud dengan kompatibilitas MySQL untuk menyimpan data produk, pelanggan, pesanan, pembayaran, dan data pendukung lainnya.
12.	Selama proses pengembangan dan pengujian, website dijalankan menggunakan lingkungan lokal XAMPP, sedangkan database dihubungkan dengan TiDB Cloud.

