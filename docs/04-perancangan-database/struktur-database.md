# Struktur Database

Struktur database BloomCraft dirancang untuk mendukung proses pemesanan buket secara online, mulai dari menampilkan produk, menyimpan data pelanggan, mencatat pesanan, memproses pembayaran, hingga mengelola permintaan buket custom dan biaya pengiriman.

Database yang digunakan adalah **TiDB Cloud** dengan kompatibilitas MySQL. Database ini menyimpan data yang dibutuhkan oleh halaman pelanggan maupun halaman admin. Dalam pengembangannya, database tidak hanya menggunakan enam tabel utama, tetapi juga beberapa tabel pendukung untuk menangani fitur tambahan pada website BloomCraft.

## 1. Tabel Admin

Tabel `admin` digunakan untuk menyimpan data akun admin yang memiliki akses masuk ke halaman pengelolaan BloomCraft. Admin dapat mengelola produk, pesanan, pembayaran, permintaan custom, dan pengaturan ongkir.

| Field | Tipe Data | Keterangan |
|---|---|---|
| id_admin | INT | Primary Key, Auto Increment |
| username | VARCHAR(50) | Username untuk login admin |
| password | VARCHAR(255) | Password admin yang disimpan dalam bentuk hash |
| nama_admin | VARCHAR(100) | Nama admin |

## 2. Tabel Pelanggan

Tabel `pelanggan` digunakan untuk menyimpan informasi pelanggan ketika melakukan pemesanan. Pelanggan tidak perlu membuat akun terlebih dahulu, tetapi cukup mengisi data yang diperlukan pada halaman checkout.

| Field | Tipe Data | Keterangan |
|---|---|---|
| id_pelanggan | INT | Primary Key, Auto Increment |
| nama_pelanggan | VARCHAR(100) | Nama pelanggan |
| no_whatsapp | VARCHAR(20) | Nomor WhatsApp pelanggan |
| email | VARCHAR(100) | Email pelanggan |

## 3. Tabel Produk

Tabel `produk` digunakan untuk menyimpan informasi buket yang ditampilkan pada halaman katalog. Data produk dapat dikelola oleh admin melalui halaman pengelolaan produk, termasuk menambahkan, mengubah, menghapus, serta memperbarui stok dan status ketersediaan produk.

| Field | Tipe Data | Keterangan |
|---|---|---|
| id_produk | INT | Primary Key, Auto Increment |
| nama_produk | VARCHAR(150) | Nama produk buket |
| deskripsi | TEXT | Deskripsi produk |
| harga | DECIMAL(12,2) | Harga produk |
| stok | INT | Jumlah stok produk |
| gambar | VARCHAR(255) | Nama atau lokasi file gambar produk |
| status_produk | VARCHAR(20) | Status ketersediaan produk |

Produk pada BloomCraft dikelompokkan berdasarkan kategori, seperti Bunga Segar, Buket Uang, Buket Snack, Bunga Artifisial, dan Custom.

## 4. Tabel Pesanan

Tabel `pesanan` digunakan untuk menyimpan data transaksi yang dilakukan pelanggan. Informasi yang disimpan meliputi pelanggan yang melakukan pemesanan, admin yang menangani pesanan, kode pesanan, informasi pengiriman, catatan kartu ucapan, total harga, dan status pesanan.

| Field | Tipe Data | Keterangan |
|---|---|---|
| id_pesanan | INT | Primary Key, Auto Increment |
| id_pelanggan | INT | Foreign Key dari tabel pelanggan |
| id_admin | INT | Foreign Key dari tabel admin, dapat dikosongkan |
| kode_pesanan | VARCHAR(30) | Kode unik untuk setiap pesanan |
| tanggal_pesan | DATETIME | Tanggal dan waktu pesanan dibuat |
| tanggal_pengiriman | DATE | Tanggal pengiriman buket |
| alamat_pengiriman | TEXT | Alamat tujuan pengiriman |
| catatan_kartu | TEXT | Catatan atau pesan yang ingin disertakan pada kartu ucapan |
| total_harga | DECIMAL(12,2) | Total harga pesanan |
| status_pesanan | VARCHAR(30) | Status perkembangan pesanan |

Kode pesanan digunakan sebagai identitas transaksi dan membantu pelanggan ketika melakukan pelacakan pesanan melalui halaman Lacak Pesanan.

## 5. Tabel Detail Pesanan

Tabel `detail_pesanan` digunakan untuk menyimpan rincian produk yang terdapat dalam setiap pesanan. Tabel ini menghubungkan data pesanan dengan produk yang dibeli pelanggan.

| Field | Tipe Data | Keterangan |
|---|---|---|
| id_detail | INT | Primary Key, Auto Increment |
| id_pesanan | INT | Foreign Key dari tabel pesanan |
| id_produk | INT | Foreign Key dari tabel produk |
| jumlah | INT | Jumlah produk yang dipesan |
| harga_saat_pesan | DECIMAL(12,2) | Harga produk pada saat pemesanan |
| subtotal | DECIMAL(12,2) | Total harga berdasarkan jumlah produk |

Penyimpanan `harga_saat_pesan` diperlukan agar harga pada rincian transaksi tetap sesuai dengan harga ketika pelanggan melakukan pemesanan.

## 6. Tabel Pembayaran

Tabel `pembayaran` digunakan untuk menyimpan informasi pembayaran pelanggan. BloomCraft menggunakan proses pembayaran secara manual, sehingga pelanggan perlu mengunggah bukti pembayaran dan admin melakukan pemeriksaan sebelum pembayaran dinyatakan valid.

| Field | Tipe Data | Keterangan |
|---|---|---|
| id_pembayaran | INT | Primary Key, Auto Increment |
| id_pesanan | INT | Foreign Key dari tabel pesanan |
| metode_pembayaran | VARCHAR(50) | Metode pembayaran yang digunakan |
| nama_pengirim | VARCHAR(100) | Nama pemilik rekening atau pengirim pembayaran |
| bukti_pembayaran | VARCHAR(255) | Nama atau lokasi file bukti pembayaran |
| tanggal_pembayaran | DATETIME | Tanggal dan waktu pembayaran |
| status_pembayaran | VARCHAR(30) | Status pembayaran, seperti menunggu verifikasi atau valid |

Admin dapat memeriksa bukti pembayaran dan memperbarui status pembayaran. Apabila bukti pembayaran dinyatakan tidak valid, pelanggan dapat melakukan pengunggahan ulang sesuai alur yang tersedia pada website.

## 7. Tabel Pendukung

Selain enam tabel utama, database BloomCraft memiliki tabel pendukung yang digunakan untuk menangani fitur pemesanan buket custom dan pengaturan biaya pengiriman.

### a. Tabel `custom_bouquet`

Tabel `custom_bouquet` digunakan untuk menyimpan data permintaan buket custom dari pelanggan. Melalui fitur ini, pelanggan dapat menyampaikan kebutuhan buket sesuai keinginan, kemudian admin dapat memberikan tanggapan atau penawaran berdasarkan permintaan tersebut.

### b. Tabel `custom_bouquet_foto`

Tabel `custom_bouquet_foto` digunakan untuk menyimpan informasi file foto referensi yang diunggah pelanggan ketika mengajukan permintaan buket custom. Foto tersebut membantu admin memahami model atau desain buket yang diinginkan pelanggan.

### c. Tabel `zona_ongkir`

Tabel `zona_ongkir` digunakan untuk menyimpan data zona atau wilayah pengiriman beserta biaya ongkir yang ditetapkan. Data ini digunakan dalam proses pemesanan agar biaya pengiriman dapat disesuaikan dengan wilayah tujuan pelanggan.

## 8. Hubungan Antar Tabel

Hubungan antar tabel pada database BloomCraft digunakan agar data pelanggan, produk, pesanan, pembayaran, dan fitur pendukung dapat saling terhubung.

Beberapa hubungan tabel utama meliputi:

- `admin` berhubungan dengan `pesanan` untuk mencatat admin yang menangani pesanan.
- `pelanggan` berhubungan dengan `pesanan` karena setiap pesanan dilakukan oleh pelanggan.
- `pesanan` berhubungan dengan `detail_pesanan` untuk menyimpan rincian produk dalam pesanan.
- `produk` berhubungan dengan `detail_pesanan` untuk mencatat produk yang dibeli pelanggan.
- `pesanan` berhubungan dengan `pembayaran` untuk menyimpan informasi pembayaran dari suatu pesanan.
- `custom_bouquet` berhubungan dengan proses permintaan buket custom yang diajukan pelanggan.
- `custom_bouquet_foto` digunakan untuk menyimpan informasi foto referensi yang berkaitan dengan permintaan buket custom.
- `zona_ongkir` digunakan sebagai data pendukung dalam penentuan biaya pengiriman pesanan.

## 9. Catatan Perancangan dan Implementasi

Pada tahap awal, database dirancang berdasarkan kebutuhan sistem dan ERD yang telah dibuat. Selama proses pengembangan website, terdapat penyesuaian dan penambahan tabel untuk mendukung fitur yang digunakan pada BloomCraft, terutama fitur pemesanan buket custom dan pengaturan zona ongkir.

Database kemudian diimplementasikan menggunakan TiDB Cloud dengan kompatibilitas MySQL dan dihubungkan ke aplikasi PHP menggunakan MySQLi. Dengan demikian, data yang dimasukkan melalui halaman pelanggan dapat tersimpan dan digunakan kembali pada halaman admin.

Struktur database ini menjadi bagian penting dalam mendukung proses pengelolaan produk, transaksi pemesanan, pembayaran, permintaan buket custom, dan pengiriman pada website BloomCraft.
