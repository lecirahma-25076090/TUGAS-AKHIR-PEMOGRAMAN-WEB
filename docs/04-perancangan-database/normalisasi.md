# Normalisasi Database

Normalisasi database merupakan proses penyusunan data agar lebih terstruktur, mengurangi pengulangan data, dan menjaga konsistensi informasi. Pada Sistem Pemesanan Buket Berbasis Web BloomCraft, normalisasi digunakan untuk memisahkan data pelanggan, produk, pesanan, detail pesanan, pembayaran, serta data pendukung lainnya sesuai dengan kebutuhan sistem.

Proses normalisasi dilakukan melalui beberapa tahapan, yaitu Unnormalized Form (UNF), First Normal Form (1NF), Second Normal Form (2NF), dan Third Normal Form (3NF). Tahapan ini digunakan sebagai dasar dalam menyusun struktur tabel database BloomCraft.

## 1. Bentuk Data Awal (UNF)

Sebelum data dipisahkan ke dalam beberapa tabel, informasi pemesanan dapat dicatat dalam satu tabel yang berisi data pelanggan, pesanan, dan produk yang dibeli.

Contoh data awal pemesanan dapat dilihat pada tabel berikut.

| Kode Pesanan | Nama Pelanggan | WhatsApp | Produk | Jumlah | Harga |
|---|---|---|---|---|---|
| PB001 | Rani | 08xxxx | Buket Mawar | 1 | 100000 |
| PB001 | Rani | 08xxxx | Buket Snack | 2 | 150000 |
| PB002 | Dinda | 08xxxx | Buket Tulip | 1 | 120000 |

Pada bentuk data awal tersebut, informasi pelanggan dan pesanan dapat muncul berulang ketika satu pesanan berisi beberapa produk. Data pelanggan, produk, dan transaksi juga masih tercampur dalam satu tabel sehingga perlu disusun kembali agar lebih terorganisasi.

## 2. First Normal Form (1NF)

Pada tahap First Normal Form (1NF), setiap kolom harus berisi satu nilai atau bersifat atomik. Setiap baris juga harus dapat dibedakan dari baris lainnya.

Produk yang dipesan dicatat dalam baris terpisah sehingga tidak ada beberapa produk yang digabung dalam satu kolom.

| Kode Pesanan | Nama Pelanggan | WhatsApp | Produk | Jumlah | Harga |
|---|---|---|---|---|---|
| PB001 | Rani | 08xxxx | Buket Mawar | 1 | 100000 |
| PB001 | Rani | 08xxxx | Buket Snack | 2 | 150000 |
| PB002 | Dinda | 08xxxx | Buket Tulip | 1 | 120000 |

Pada tahap ini, setiap produk dalam pesanan sudah dicatat secara terpisah. Namun, informasi pelanggan dan pesanan masih berulang apabila satu transaksi memiliki lebih dari satu produk. Oleh karena itu, data perlu dipisahkan lebih lanjut pada tahap berikutnya.

## 3. Second Normal Form (2NF)

Pada tahap Second Normal Form (2NF), tabel harus memenuhi ketentuan 1NF dan setiap atribut non-kunci harus bergantung sepenuhnya pada kunci utama tabel.

Data mulai dipisahkan berdasarkan fungsi dan ketergantungannya. Informasi pelanggan, produk, pesanan, dan rincian produk yang dipesan tidak lagi disimpan dalam satu tabel yang sama.

Pemisahan data dilakukan menjadi beberapa tabel berikut.

### Tabel Pelanggan

| id_pelanggan | nama_pelanggan | no_whatsapp | email |
|---|---|---|---|
| 1 | Rani | 08xxxx | rani@email.com |
| 2 | Dinda | 08xxxx | dinda@email.com |

Tabel Pelanggan digunakan untuk menyimpan informasi pelanggan yang melakukan pemesanan.

### Tabel Produk

| id_produk | nama_produk | harga |
|---|---|---|
| 1 | Buket Mawar | 100000 |
| 2 | Buket Snack | 150000 |
| 3 | Buket Tulip | 120000 |

Tabel Produk digunakan untuk menyimpan informasi produk yang tersedia pada katalog website.

### Tabel Pesanan

| id_pesanan | id_pelanggan | kode_pesanan | total_harga |
|---|---|---|---|
| 1 | 1 | PB001 | 400000 |
| 2 | 2 | PB002 | 120000 |

Tabel Pesanan digunakan untuk menyimpan informasi transaksi yang dilakukan pelanggan.

### Tabel Detail Pesanan

| id_detail | id_pesanan | id_produk | jumlah | harga_saat_pesan | subtotal |
|---|---|---|---|---|---|
| 1 | 1 | 1 | 1 | 100000 | 100000 |
| 2 | 1 | 2 | 2 | 150000 | 300000 |
| 3 | 2 | 3 | 1 | 120000 | 120000 |

Tabel Detail Pesanan digunakan untuk menyimpan rincian produk yang terdapat dalam setiap transaksi.

Dengan pemisahan tersebut, informasi pelanggan dan produk dapat disimpan pada tabel masing-masing. Sementara itu, hubungan antara pesanan dan produk dicatat melalui tabel Detail Pesanan. Harga produk saat dipesan juga disimpan agar nilai transaksi tetap sesuai dengan harga ketika pemesanan dilakukan.

## 4. Third Normal Form (3NF)

Pada tahap Third Normal Form (3NF), tabel harus memenuhi ketentuan 2NF dan tidak memiliki ketergantungan transitif pada atribut non-kunci. Setiap atribut non-kunci harus bergantung pada kunci utama tabelnya.

Pada database BloomCraft, data disusun berdasarkan fungsi masing-masing tabel agar informasi tidak tercampur dan lebih mudah dikelola.

Berikut tabel utama yang digunakan:

| Nama Tabel | Fungsi |
|---|---|
| Admin | Menyimpan informasi akun admin yang mengelola website. |
| Pelanggan | Menyimpan informasi pelanggan saat melakukan pemesanan. |
| Produk | Menyimpan informasi buket yang ditampilkan pada katalog. |
| Pesanan | Menyimpan informasi transaksi, pelanggan, pengiriman, dan status pesanan. |
| Detail Pesanan | Menyimpan rincian produk, jumlah, harga saat pemesanan, dan subtotal. |
| Pembayaran | Menyimpan informasi metode pembayaran, nama pengirim, bukti pembayaran, dan status pembayaran. |

Selain tabel utama tersebut, database BloomCraft juga memiliki tabel pendukung untuk memenuhi kebutuhan fitur lainnya, yaitu:

| Nama Tabel | Fungsi |
|---|---|
| custom_bouquet | Menyimpan informasi permintaan custom bouquet dari pelanggan. |
| custom_bouquet_foto | Menyimpan informasi foto referensi yang diunggah untuk permintaan custom bouquet. |
| zona_ongkir | Menyimpan informasi zona pengiriman dan biaya pengiriman. |

Pemisahan tabel tersebut membantu pengelolaan data produk, pelanggan, transaksi, pembayaran, permintaan custom, dan pengiriman agar lebih terstruktur. Setiap tabel memiliki identitas data melalui primary key, sedangkan hubungan antar-tabel menggunakan foreign key sesuai struktur database.

## 5. Hasil Normalisasi

Berdasarkan proses penyusunan data dari bentuk awal hingga pemisahan tabel, database BloomCraft menggunakan enam tabel utama dan beberapa tabel pendukung untuk memenuhi kebutuhan sistem.

Tabel utama terdiri dari Admin, Pelanggan, Produk, Pesanan, Detail Pesanan, dan Pembayaran. Sementara itu, tabel pendukung terdiri dari custom_bouquet, custom_bouquet_foto, dan zona_ongkir.

Struktur tabel tersebut digunakan untuk mendukung berbagai proses pada website, mulai dari menampilkan katalog, menyimpan data pelanggan, menerima pemesanan tanpa akun, mencatat rincian produk, mengelola pembayaran, menangani permintaan custom bouquet, hingga mengatur biaya pengiriman.

Hasil perancangan ini menjadi acuan dalam pengelolaan database BloomCraft yang diimplementasikan menggunakan TiDB Cloud. Dengan pemisahan data berdasarkan fungsi masing-masing tabel, informasi dapat dikelola secara lebih terstruktur dan mendukung kebutuhan fitur website.
