# Arsitektur Sistem Website BloomCraft

## 1. Deskripsi

Arsitektur sistem merupakan gambaran mengenai susunan komponen yang terdapat dalam website BloomCraft serta hubungan antara pelanggan, admin, antarmuka website, backend, dan database.

BloomCraft merupakan website pemesanan buket berbasis web yang dirancang untuk memudahkan pelanggan dalam melihat katalog produk, melakukan pemesanan, mengajukan permintaan buket custom, melakukan pembayaran, dan melacak status pesanan.

Selain menyediakan halaman pelanggan, BloomCraft juga memiliki halaman admin yang digunakan untuk mengelola produk, stok, pesanan, pembayaran, permintaan buket custom, serta pengaturan zona dan biaya pengiriman.

Dalam implementasinya, website menggunakan HTML, CSS, dan JavaScript untuk bagian antarmuka, PHP dan MySQLi untuk proses backend, serta TiDB Cloud sebagai database dengan kompatibilitas MySQL.

## 2. Komponen Sistem

Arsitektur sistem BloomCraft terdiri dari beberapa komponen berikut.

**1. Pelanggan**

Pelanggan merupakan pengguna yang mengakses website untuk melihat katalog buket dan melakukan aktivitas pemesanan. Pelanggan tidak perlu membuat akun untuk melakukan pemesanan.

Aktivitas yang dapat dilakukan pelanggan meliputi:

- Melihat halaman beranda dan katalog buket.
- Melihat detail produk.
- Memasukkan produk ke keranjang.
- Melakukan checkout dan mengisi data pemesanan.
- Memilih wilayah pengiriman dan melihat biaya ongkir.
- Melakukan pembayaran serta mengunggah bukti pembayaran.
- Mengajukan permintaan buket custom dengan menyertakan informasi dan foto referensi.
- Memberikan respons terhadap penawaran buket custom dari admin.
- Melacak status pesanan menggunakan kode pesanan dan nomor WhatsApp.
- Melihat informasi cara pemesanan dan tentang BloomCraft.

**2. Admin**

Admin merupakan pengguna yang memiliki akses untuk mengelola data dan aktivitas pada website melalui halaman khusus admin setelah melakukan login.

Aktivitas admin meliputi:

- Melihat ringkasan informasi pada dashboard.
- Menambah, mengubah, dan menghapus produk.
- Mengatur stok dan status ketersediaan produk.
- Melihat daftar serta detail pesanan pelanggan.
- Memperbarui status pesanan.
- Memeriksa bukti pembayaran dan memperbarui status verifikasi.
- Melihat permintaan buket custom beserta foto referensinya.
- Memberikan tanggapan atau penawaran terhadap permintaan buket custom.
- Mengelola zona pengiriman dan biaya ongkir.

**3. Antarmuka Website (Frontend)**

Antarmuka website merupakan bagian yang berhubungan langsung dengan pelanggan dan admin. Bagian ini menampilkan informasi serta menyediakan fitur yang dapat digunakan oleh masing-masing pengguna.

Halaman pelanggan meliputi Beranda, Katalog, Detail Produk, Keranjang, Checkout, Pembayaran, Konfirmasi Pesanan, Lacak Pesanan, Cara Pemesanan, Tentang Kami, dan fitur pemesanan buket custom.

Sementara itu, halaman admin meliputi Login Admin, Dashboard, Kelola Produk, Kelola Pesanan, Verifikasi Pembayaran, Pengelolaan Buket Custom, serta Pengelolaan Zona Ongkir.

Antarmuka website dikembangkan menggunakan HTML, CSS, dan JavaScript agar halaman dapat menampilkan informasi dan memberikan interaksi kepada pengguna.

**4. Sistem Pengolahan (Backend)**

Backend merupakan bagian yang bertugas memproses permintaan dan aktivitas yang dilakukan pelanggan maupun admin. Pada BloomCraft, backend menggunakan PHP dengan MySQLi untuk menghubungkan aplikasi dengan database.

Beberapa proses yang ditangani backend meliputi:

- Mengambil dan menampilkan data produk.
- Memproses keranjang dan checkout.
- Menyimpan data pelanggan, pesanan, dan detail pesanan.
- Membuat kode pesanan.
- Menghitung total pesanan dan biaya pengiriman.
- Memproses pembayaran serta pengunggahan bukti pembayaran.
- Memproses permintaan dan respons buket custom.
- Mengelola data produk dan stok.
- Memperbarui status pesanan dan pembayaran.
- Mengambil data untuk kebutuhan pelacakan pesanan.
- Memproses pengelolaan zona dan biaya ongkir.

**5. Database**

Database digunakan untuk menyimpan dan mengelola data yang dibutuhkan oleh website BloomCraft. Database yang digunakan adalah TiDB Cloud dengan kompatibilitas MySQL.

Data yang disimpan meliputi:

- Data admin.
- Data pelanggan.
- Data produk.
- Data pesanan.
- Data detail pesanan.
- Data pembayaran.
- Data permintaan buket custom.
- Data foto referensi buket custom.
- Data zona pengiriman dan biaya ongkir.

Dengan adanya database, informasi yang dimasukkan melalui halaman pelanggan maupun admin dapat disimpan dan digunakan kembali sesuai kebutuhan sistem.

## 3. Arsitektur Halaman Pelanggan

Halaman pelanggan menyediakan fitur yang mendukung proses pencarian produk hingga pemesanan dan pelacakan.

1. **Beranda (Homepage):** Menampilkan informasi BloomCraft, kategori buket, dan produk yang ditampilkan pada halaman utama.
2. **Katalog Buket:** Menampilkan daftar produk berdasarkan kategori, harga, dan ketersediaan.
3. **Detail Produk:** Menampilkan informasi produk, seperti nama, gambar, harga, deskripsi, dan informasi ketersediaan.
4. **Keranjang:** Menampilkan produk yang dipilih pelanggan, jumlah produk, dan total harga sementara.
5. **Checkout:** Menyediakan formulir untuk mengisi data pelanggan, alamat pengiriman, tanggal pengiriman, catatan kartu ucapan, serta informasi biaya pengiriman.
6. **Pembayaran:** Menampilkan informasi pembayaran dan menyediakan fitur untuk mengunggah bukti pembayaran.
7. **Konfirmasi Pesanan:** Menampilkan informasi bahwa pesanan berhasil dibuat beserta kode pesanan.
8. **Lacak Pesanan:** Memungkinkan pelanggan melihat informasi dan perkembangan pesanan menggunakan kode pesanan dan nomor WhatsApp.
9. **Cara Pemesanan:** Menampilkan petunjuk mengenai tahapan pemesanan buket melalui website.
10. **Tentang Kami:** Menampilkan informasi mengenai BloomCraft.
11. **Pemesanan Buket Custom:** Memungkinkan pelanggan menyampaikan kebutuhan buket sesuai keinginan dan mengunggah foto referensi.
12. **Respons Penawaran Custom:** Menyediakan alur bagi pelanggan untuk memberikan respons terhadap penawaran buket custom dari admin.

## 4. Arsitektur Halaman Admin

Halaman admin digunakan untuk mengelola data dan memantau aktivitas pemesanan pada BloomCraft.

1. **Login Admin:** Digunakan untuk membatasi akses ke halaman pengelolaan website.
2. **Dashboard Admin:** Menampilkan ringkasan informasi seperti jumlah produk, pesanan, dan pembayaran yang perlu diperiksa.
3. **Kelola Produk:** Digunakan untuk menambah, mengubah, menghapus produk, serta mengatur stok dan status ketersediaan.
4. **Kelola Pesanan:** Digunakan untuk melihat daftar pesanan, memeriksa detail transaksi, dan memperbarui status pesanan.
5. **Verifikasi Pembayaran:** Digunakan untuk melihat bukti pembayaran pelanggan dan menentukan status verifikasi pembayaran.
6. **Kelola Buket Custom:** Digunakan untuk melihat permintaan custom, memeriksa foto referensi, serta memberikan tanggapan atau penawaran kepada pelanggan.
7. **Kelola Zona Ongkir:** Digunakan untuk mengatur wilayah pengiriman dan biaya ongkir yang berlaku.

## 5. Alur Kerja Sistem

### A. Alur Pelanggan

Proses dimulai ketika pelanggan membuka website BloomCraft melalui halaman beranda. Pelanggan kemudian dapat melihat katalog, memilih produk, dan memasukkannya ke keranjang.

Setelah memilih produk, pelanggan melanjutkan ke halaman checkout untuk mengisi informasi pemesanan, alamat, tanggal pengiriman, serta informasi lain yang diperlukan. Sistem memproses data tersebut dan menghitung total harga beserta biaya pengiriman berdasarkan zona yang dipilih.

Setelah pesanan dibuat, pelanggan melanjutkan ke proses pembayaran dan mengunggah bukti pembayaran. Data pesanan dan pembayaran diproses oleh backend dan disimpan ke database. Selanjutnya, pelanggan dapat menggunakan kode pesanan dan nomor WhatsApp untuk melihat perkembangan pesanannya.

### B. Alur Pemesanan Buket Custom

Pelanggan dapat mengajukan permintaan buket custom melalui fitur yang tersedia pada website. Pelanggan menyampaikan kebutuhan buket dan mengunggah foto referensi apabila diperlukan.

Permintaan tersebut diterima oleh sistem dan dapat diperiksa oleh admin melalui halaman pengelolaan buket custom. Admin kemudian memberikan tanggapan atau penawaran berdasarkan permintaan pelanggan.

Pelanggan dapat memberikan respons terhadap penawaran tersebut. Apabila penawaran disetujui, proses selanjutnya mengikuti alur pemesanan yang telah disediakan oleh sistem.

### C. Alur Admin

Admin memulai aktivitas dengan masuk melalui halaman login. Setelah berhasil masuk, admin dapat melihat ringkasan aktivitas pada dashboard.

Admin kemudian dapat mengelola produk, memeriksa pesanan yang masuk, melihat bukti pembayaran, serta memperbarui status pembayaran dan pesanan. Selain itu, admin juga dapat menangani permintaan buket custom dan mengelola zona serta biaya pengiriman.

Setiap perubahan data yang dilakukan admin diproses oleh backend dan disimpan ke database sehingga informasi pada website dapat diperbarui sesuai kondisi terbaru.

## 6. Gambaran Arsitektur Sistem

Secara umum, hubungan antara pengguna, antarmuka website, backend, dan database BloomCraft dapat digambarkan sebagai berikut.

```text
                    WEBSITE BLOOMCRAFT
                            |
              +-------------+-------------+
              |                           |
          PELANGGAN                      ADMIN
              |                           |
       HALAMAN PELANGGAN             HALAMAN ADMIN
              |                           |
       1. Beranda                    1. Login Admin
       2. Katalog                    2. Dashboard
       3. Detail Produk              3. Kelola Produk
       4. Keranjang                  4. Kelola Pesanan
       5. Checkout                   5. Verifikasi Pembayaran
       6. Pembayaran                 6. Kelola Buket Custom
       7. Konfirmasi Pesanan         7. Kelola Zona Ongkir
       8. Lacak Pesanan
       9. Cara Pemesanan
      10. Tentang Kami
      11. Buket Custom
              |                           |
              +-------------+-------------+
                            |
                    ANTARMUKA WEBSITE
                   (HTML, CSS, JavaScript)
                            |
                            |
                    BACKEND APLIKASI
                     (PHP + MySQLi)
                            |
                            |
                       DATABASE
                       (TiDB Cloud)
                            |
              +-------------+-------------+
              |             |             |
            Produk       Pelanggan      Pesanan
              |             |             |
          Pembayaran   Detail Pesanan   Admin
              |
       Tabel Pendukung
       - custom_bouquet
       - custom_bouquet_foto
       - zona_ongkir
```

Alur komunikasi sistem berlangsung dua arah. Pelanggan dan admin mengirimkan permintaan melalui antarmuka website. Backend memproses permintaan tersebut, kemudian mengambil atau menyimpan data ke database. Hasil pemrosesan selanjutnya ditampilkan kembali melalui halaman website.

## 7. Tujuan Arsitektur Sistem

Perancangan arsitektur sistem bertujuan untuk memberikan gambaran mengenai susunan komponen, pembagian fungsi, dan hubungan antara pengguna dengan bagian-bagian aplikasi BloomCraft.

Dengan adanya arsitektur sistem, proses pengembangan website menjadi lebih terarah karena setiap bagian memiliki fungsi yang jelas. Selain itu, rancangan ini membantu dalam memahami alur pemesanan pelanggan, pengelolaan admin, proses backend, dan penyimpanan data pada database.

Arsitektur ini juga menjadi pedoman dalam proses implementasi, pengujian, dan pengembangan website BloomCraft selanjutnya.
