# Perancangan Sistem

## 1. Deskripsi

Pada tahap ini, dilakukan perancangan sistem untuk menggambarkan susunan dan cara kerja website BloomCraft sebelum dan selama proses pengembangan program. Perancangan mencakup struktur folder, arsitektur sistem, serta hubungan antara pengguna, aplikasi, dan database agar proses pengembangan website lebih terarah dan terorganisir.

BloomCraft merupakan website pemesanan buket berbasis web yang menyediakan layanan pemesanan produk secara online. Melalui website ini, pelanggan dapat melihat katalog produk, memilih buket, melakukan pemesanan, mengunggah bukti pembayaran, mengajukan permintaan buket custom, serta melacak perkembangan pesanan.

Selain halaman pelanggan, BloomCraft juga menyediakan halaman admin yang digunakan untuk mengelola produk, stok, pesanan, pembayaran, permintaan buket custom, dan pengaturan biaya pengiriman.

Sistem dikembangkan menggunakan PHP sebagai bahasa pemrograman backend, HTML, CSS, dan JavaScript untuk membangun tampilan serta interaksi halaman, dan TiDB Cloud sebagai database dengan kompatibilitas MySQL.

## 2. Tujuan Perancangan Sistem

Perancangan sistem dilakukan dengan tujuan sebagai berikut:

1. Menentukan susunan folder dan file yang digunakan dalam proyek website BloomCraft.
2. Menjelaskan hubungan antara pelanggan, admin, aplikasi, dan database.
3. Menggambarkan pembagian proses antara halaman pelanggan, halaman admin, dan backend.
4. Mempermudah proses pengembangan, pengujian, dan pemeliharaan website.
5. Memberikan gambaran mengenai alur pemesanan produk, pembayaran, pengelolaan pesanan, dan fitur buket custom.
6. Menjadi pedoman dalam proses implementasi dan pengembangan sistem.

## 3. Gambaran Umum Sistem

Website BloomCraft memiliki dua jenis pengguna utama, yaitu pelanggan dan admin.

### A. Pelanggan

Pelanggan dapat mengakses website tanpa harus membuat akun terlebih dahulu. Fitur yang tersedia bagi pelanggan meliputi:

- Melihat halaman Beranda.
- Melihat katalog dan detail produk buket.
- Menambahkan produk ke keranjang.
- Melakukan checkout dengan mengisi informasi pemesanan.
- Memilih informasi pengiriman dan melihat biaya ongkir berdasarkan zona yang tersedia.
- Melakukan pembayaran dan mengunggah bukti pembayaran.
- Mengajukan permintaan buket custom dengan menyampaikan kebutuhan dan foto referensi.
- Memberikan respons terhadap penawaran buket custom dari admin.
- Melacak pesanan menggunakan kode pesanan dan nomor WhatsApp.
- Melihat informasi mengenai cara pemesanan dan BloomCraft.

### B. Admin

Admin memiliki akses melalui halaman login untuk mengelola berbagai aktivitas pada website. Fitur yang tersedia meliputi:

- Melihat dashboard dan ringkasan informasi website.
- Menambahkan, mengubah, dan menghapus produk.
- Mengatur stok dan status ketersediaan produk.
- Melihat daftar pesanan dan detail transaksi.
- Memperbarui status pesanan.
- Memeriksa bukti pembayaran dan memperbarui status verifikasi.
- Melihat dan mengelola permintaan buket custom.
- Memberikan tanggapan atau penawaran terhadap permintaan buket custom.
- Mengelola zona pengiriman dan biaya ongkir.

### C. Backend dan Database

Backend bertugas memproses aktivitas yang dilakukan pelanggan maupun admin. Proses tersebut meliputi pengambilan data produk, penyimpanan pesanan, pengelolaan keranjang dan checkout, pemrosesan pembayaran, pengunggahan file, serta pembaruan status transaksi.

Database TiDB Cloud digunakan untuk menyimpan data yang dibutuhkan sistem, seperti data admin, pelanggan, produk, pesanan, detail pesanan, pembayaran, permintaan buket custom, foto referensi, dan zona ongkir.

Dengan adanya pembagian tersebut, halaman pelanggan dan admin dapat menggunakan data yang sama sesuai dengan fungsi dan hak akses masing-masing.

## 4. Arsitektur Sistem

Secara umum, arsitektur BloomCraft terdiri dari tiga bagian utama, yaitu:

1. **Frontend:** Bagian website yang berinteraksi langsung dengan pengguna, baik pelanggan maupun admin. Bagian ini menggunakan HTML, CSS, dan JavaScript.
2. **Backend:** Bagian yang memproses permintaan pengguna, menjalankan logika aplikasi, melakukan validasi, serta menghubungkan aplikasi dengan database menggunakan PHP dan MySQLi.
3. **Database:** Bagian yang menyimpan dan menyediakan data aplikasi menggunakan TiDB Cloud dengan kompatibilitas MySQL.

Alur kerja sistem dimulai ketika pelanggan atau admin mengakses halaman website. Permintaan tersebut diproses oleh backend PHP sesuai dengan aktivitas yang dilakukan. Jika membutuhkan data, backend akan berkomunikasi dengan database TiDB Cloud, kemudian hasilnya ditampilkan kembali melalui halaman website.

## 5. Isi Dokumentasi

Dokumentasi pada tahap perancangan sistem terdiri dari beberapa bagian berikut:

- **struktur-folder.md** – Menjelaskan susunan folder dan fungsi masing-masing folder dalam proyek BloomCraft, termasuk pemisahan halaman pelanggan, halaman admin, proses backend, konfigurasi, aset, dan dokumentasi.
- **arsitektur-sistem.md** – Menjelaskan komponen sistem, hubungan antara frontend, backend, dan database, serta alur kerja pelanggan dan admin dalam menggunakan website.

## 6. Hasil Perancangan Sistem

Melalui tahap perancangan sistem, diperoleh gambaran mengenai susunan proyek, pembagian fungsi setiap bagian aplikasi, dan hubungan antara pengguna dengan database.

Rancangan ini kemudian digunakan sebagai pedoman dalam proses implementasi website BloomCraft. Selama pengembangan, terdapat penyesuaian dan penambahan fitur sesuai kebutuhan sistem, sehingga hasil akhir website mencakup pengelolaan produk, pemesanan, pembayaran, buket custom, pengaturan ongkir, dan pelacakan pesanan.

Dengan adanya perancangan sistem ini, proses pengembangan dan pengelolaan website BloomCraft menjadi lebih terarah serta memudahkan proses pengujian dan pemeliharaan sistem.
