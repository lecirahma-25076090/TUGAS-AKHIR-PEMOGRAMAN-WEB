# Implementasi Website BloomCraft

## 1. Deskripsi

Pada tahap implementasi, rancangan sistem yang telah dibuat sebelumnya mulai diterapkan ke dalam bentuk website yang dapat digunakan oleh pelanggan dan admin. Proses ini mencakup pembuatan halaman website, pengembangan fitur, pengolahan data, serta penghubungan aplikasi dengan database.

Website BloomCraft dikembangkan sebagai sistem pemesanan buket berbasis web yang memudahkan pelanggan dalam melihat katalog produk, memilih buket, melakukan pemesanan, melakukan pembayaran, dan melacak perkembangan pesanan.

Selain pemesanan produk yang tersedia pada katalog, BloomCraft juga menyediakan fitur pemesanan buket custom. Pelanggan dapat menyampaikan kebutuhan buket dan mengunggah foto referensi, kemudian admin dapat memberikan tanggapan atau penawaran.

Pada sisi admin, website menyediakan fitur untuk mengelola produk, stok, pesanan, pembayaran, permintaan buket custom, serta zona dan biaya pengiriman.

## 2. Tujuan Implementasi

Implementasi website BloomCraft dilakukan dengan tujuan sebagai berikut:

1. Mewujudkan rancangan sistem menjadi website yang dapat digunakan oleh pelanggan dan admin.
2. Membuat halaman pelanggan dan halaman admin sesuai dengan kebutuhan sistem.
3. Menghubungkan aplikasi dengan database TiDB Cloud.
4. Mengembangkan fitur pemesanan produk dan buket custom.
5. Mengembangkan fitur pengelolaan produk, pesanan, pembayaran, dan pengiriman.
6. Memastikan setiap fitur dapat menjalankan proses sesuai dengan fungsinya.
7. Mengintegrasikan seluruh bagian website agar dapat digunakan dalam satu sistem.

## 3. Bagian yang Diimplementasikan

Implementasi website BloomCraft mencakup beberapa bagian utama berikut.

### A. Halaman Pelanggan

Halaman pelanggan digunakan untuk memberikan akses kepada pengguna dalam melihat informasi produk dan melakukan pemesanan.

Halaman dan fitur yang diimplementasikan meliputi:

- **Beranda:** Menampilkan informasi BloomCraft, kategori, dan produk yang ditampilkan pada halaman utama.
- **Katalog Buket:** Menampilkan daftar produk beserta informasi harga dan ketersediaannya.
- **Detail Produk:** Menampilkan informasi lebih lengkap mengenai produk yang dipilih.
- **Keranjang:** Menampilkan produk yang telah dipilih pelanggan sebelum melakukan checkout.
- **Checkout:** Menyediakan formulir pengisian data pelanggan, alamat, tanggal pengiriman, dan informasi pemesanan.
- **Pembayaran:** Menampilkan informasi pembayaran dan menyediakan fitur pengunggahan bukti pembayaran.
- **Konfirmasi Pesanan:** Menampilkan informasi pesanan beserta kode pesanan.
- **Lacak Pesanan:** Memungkinkan pelanggan melihat perkembangan pesanan menggunakan kode pesanan dan nomor WhatsApp.
- **Cara Pemesanan:** Menampilkan petunjuk penggunaan website untuk melakukan pemesanan.
- **Tentang Kami:** Menampilkan informasi mengenai BloomCraft.
- **Pemesanan Buket Custom:** Memungkinkan pelanggan mengajukan permintaan buket sesuai keinginan dengan menyertakan informasi dan foto referensi.
- **Respons Penawaran Custom:** Menyediakan proses bagi pelanggan untuk memberikan respons terhadap penawaran buket custom dari admin.

Pelanggan dapat melakukan pemesanan tanpa harus membuat akun terlebih dahulu.

### B. Halaman Admin

Halaman admin digunakan untuk mengelola data dan aktivitas yang berlangsung pada website BloomCraft.

Fitur yang diimplementasikan meliputi:

- **Login Admin:** Digunakan untuk mengakses halaman pengelolaan website.
- **Dashboard:** Menampilkan ringkasan informasi mengenai produk, pesanan, dan pembayaran.
- **Kelola Produk:** Digunakan untuk menambah, mengubah, dan menghapus produk.
- **Pengelolaan Stok dan Status Produk:** Digunakan untuk memperbarui jumlah stok serta status ketersediaan produk.
- **Kelola Pesanan:** Menampilkan daftar pesanan dan informasi detail transaksi pelanggan.
- **Pembaruan Status Pesanan:** Memungkinkan admin memperbarui perkembangan pesanan.
- **Verifikasi Pembayaran:** Digunakan untuk memeriksa bukti pembayaran dan memperbarui status pembayaran.
- **Kelola Buket Custom:** Digunakan untuk melihat permintaan pelanggan, memeriksa foto referensi, serta memberikan tanggapan atau penawaran.
- **Kelola Zona Ongkir:** Digunakan untuk mengelola wilayah pengiriman dan biaya ongkir.

### C. Backend

Backend dikembangkan menggunakan PHP dengan MySQLi untuk menangani proses pengolahan data pada website.

Proses backend meliputi:

- Mengambil dan menampilkan data produk dari database.
- Memproses keranjang dan checkout.
- Menyimpan data pelanggan, pesanan, dan detail pesanan.
- Membuat kode pesanan.
- Menghitung total harga dan biaya pengiriman.
- Memproses pembayaran dan pengunggahan bukti pembayaran.
- Memproses permintaan serta respons buket custom.
- Mengelola data produk dan stok.
- Memperbarui status pesanan dan pembayaran.
- Mengambil data untuk proses pelacakan pesanan.
- Mengelola data zona dan biaya pengiriman.

### D. Database

Database digunakan untuk menyimpan seluruh data yang diperlukan dalam operasional website BloomCraft.

Database yang digunakan adalah TiDB Cloud dengan kompatibilitas MySQL. Data yang dikelola meliputi:

- Data admin.
- Data pelanggan.
- Data produk.
- Data pesanan.
- Data detail pesanan.
- Data pembayaran.
- Data permintaan buket custom.
- Data foto referensi buket custom.
- Data zona pengiriman dan biaya ongkir.

Melalui koneksi database, data yang dimasukkan pelanggan dapat diproses dan ditampilkan kembali pada halaman admin sesuai kebutuhan pengelolaan website.

## 4. Teknologi yang Digunakan

Teknologi yang digunakan dalam proses pengembangan website BloomCraft meliputi:

- **HTML:** Digunakan untuk membuat struktur halaman website.
- **CSS:** Digunakan untuk mengatur tampilan, tata letak, dan desain halaman pelanggan maupun admin.
- **JavaScript:** Digunakan untuk menambahkan interaksi dan mendukung fungsi pada halaman website.
- **PHP:** Digunakan sebagai bahasa pemrograman backend untuk mengolah data dan menjalankan proses aplikasi.
- **MySQLi:** Digunakan sebagai penghubung antara aplikasi PHP dengan database yang kompatibel dengan MySQL.
- **TiDB Cloud:** Digunakan sebagai database untuk menyimpan dan mengelola data website secara online.
- **XAMPP:** Digunakan sebagai lingkungan server lokal untuk menjalankan aplikasi PHP selama proses pengembangan dan pengujian.
- **Git dan GitHub:** Digunakan untuk mengelola versi kode program, menyimpan repositori proyek, serta mencatat perubahan yang dilakukan selama pengembangan.

## 5. Tahapan Implementasi

Dalam proses pengembangan website BloomCraft, terdapat beberapa tahapan yang dilakukan sebagai berikut:

1. **Menyiapkan Struktur Proyek**

   Membuat folder dan file proyek serta mengatur pembagian kode program berdasarkan fungsi, seperti halaman pelanggan, halaman admin, proses backend, konfigurasi, dan aset website.

2. **Mengembangkan Halaman Pelanggan**

   Membuat tampilan halaman beranda, katalog, detail produk, keranjang, checkout, pembayaran, konfirmasi pesanan, pelacakan pesanan, dan halaman informasi lainnya.

3. **Mengembangkan Halaman Admin**

   Membuat halaman login dan dashboard serta fitur untuk mengelola produk, pesanan, pembayaran, buket custom, dan zona ongkir.

4. **Membuat dan Menyiapkan Database**

   Menyiapkan database TiDB Cloud beserta tabel yang dibutuhkan untuk menyimpan data aplikasi.

5. **Menghubungkan Aplikasi dengan Database**

   Mengatur koneksi PHP menggunakan MySQLi agar aplikasi dapat mengambil, menyimpan, dan memperbarui data pada database.

6. **Mengembangkan Proses Backend**

   Membuat proses pengolahan data untuk mendukung aktivitas pelanggan dan admin, termasuk pemesanan, pembayaran, pengelolaan produk, buket custom, dan pengiriman.

7. **Mengintegrasikan Fitur Website**

   Menghubungkan halaman pelanggan, halaman admin, proses backend, dan database agar setiap bagian dapat bekerja sesuai fungsinya.

8. **Melakukan Pengujian**

   Menjalankan website melalui lingkungan lokal untuk memeriksa fungsi halaman, proses pemesanan, penyimpanan data, pembayaran, dan pengelolaan oleh admin.

9. **Mengelola Kode Program**

   Menggunakan Git dan GitHub untuk menyimpan perubahan kode program serta mendukung kerja sama antaranggota kelompok selama proses pengembangan.

## 6. Hasil Implementasi

Melalui tahap implementasi, rancangan website berhasil dikembangkan menjadi sistem pemesanan buket BloomCraft yang memiliki halaman pelanggan dan halaman admin.

Pelanggan dapat melihat produk, melakukan pemesanan, mengunggah bukti pembayaran, mengajukan permintaan buket custom, serta melacak pesanan. Sementara itu, admin dapat mengelola produk, memeriksa pesanan, melakukan verifikasi pembayaran, menangani permintaan custom, dan mengatur biaya pengiriman.

Aplikasi juga telah dihubungkan dengan database TiDB Cloud sehingga data yang diperlukan oleh sistem dapat disimpan dan dikelola secara terpusat.

Hasil implementasi ini menjadi dasar untuk melanjutkan ke tahap pengujian guna memastikan setiap fitur dapat berjalan sesuai kebutuhan dan alur penggunaan website BloomCraft.
