# Entity Relationship Diagram (ERD)

## 1. Pengertian

Entity Relationship Diagram (ERD) merupakan diagram yang menggambarkan entitas, atribut, serta hubungan antarentitas dalam sebuah database. ERD pada Sistem Pemesanan Buket Berbasis Web BloomCraft digunakan untuk menjelaskan struktur data yang mendukung proses pengelolaan produk, pelanggan, pesanan, detail pesanan, pembayaran, dan aktivitas lainnya pada website.

ERD dibuat sebagai gambaran hubungan antar-data yang digunakan oleh sistem, sehingga proses penyimpanan dan pengelolaan data dapat berjalan secara terstruktur.

## 2. Entitas yang Digunakan

Database BloomCraft menggunakan beberapa tabel untuk mendukung kebutuhan sistem. Berikut enam entitas utama dalam proses pemesanan produk.

### a. Admin

Digunakan untuk menyimpan informasi akun admin yang memiliki akses untuk mengelola website.

- `id_admin` (Primary Key)
- `username`
- `password`
- `nama_admin`

### b. Pelanggan

Digunakan untuk menyimpan informasi pelanggan ketika melakukan pemesanan tanpa harus membuat akun.

- `id_pelanggan` (Primary Key)
- `nama_pelanggan`
- `no_whatsapp`
- `email`

### c. Produk

Digunakan untuk menyimpan informasi buket yang ditampilkan pada katalog website.

- `id_produk` (Primary Key)
- `nama_produk`
- `deskripsi`
- `harga`
- `stok`
- `gambar`
- `status_produk`

### d. Pesanan

Digunakan untuk menyimpan informasi pemesanan yang dilakukan pelanggan, termasuk informasi pengiriman, catatan kartu, total harga, dan status pesanan.

- `id_pesanan` (Primary Key)
- `id_pelanggan` (Foreign Key)
- `id_admin` (Foreign Key)
- `kode_pesanan`
- `tanggal_pesan`
- `tanggal_pengiriman`
- `alamat_pengiriman`
- `catatan_kartu`
- `total_harga`
- `status_pesanan`

### e. Detail Pesanan

Digunakan untuk menyimpan rincian produk yang dipesan dalam suatu pesanan, termasuk jumlah produk dan harga pada saat pemesanan.

- `id_detail` (Primary Key)
- `id_pesanan` (Foreign Key)
- `id_produk` (Foreign Key)
- `jumlah`
- `harga_saat_pesan`
- `subtotal`

### f. Pembayaran

Digunakan untuk menyimpan informasi pembayaran pesanan, termasuk metode pembayaran, nama pengirim, bukti pembayaran, tanggal pembayaran, dan status pembayaran.

- `id_pembayaran` (Primary Key)
- `id_pesanan` (Foreign Key)
- `metode_pembayaran`
- `nama_pengirim`
- `bukti_pembayaran`
- `tanggal_pembayaran`
- `status_pembayaran`

Selain enam entitas utama tersebut, database BloomCraft juga memiliki tabel pendukung untuk menangani permintaan custom bouquet, menyimpan foto referensi custom, dan mengatur zona pengiriman. Tabel pendukung tersebut meliputi `custom_bouquet`, `custom_bouquet_foto`, dan `zona_ongkir`.

## 3. Diagram ERD

Diagram berikut menggambarkan hubungan enam entitas utama dalam proses pemesanan produk BloomCraft.

```mermaid
erDiagram
    ADMIN ||--o{ PESANAN : mengelola
    PELANGGAN ||--o{ PESANAN : melakukan
    PESANAN ||--|{ DETAIL_PESANAN : memiliki
    PRODUK ||--o{ DETAIL_PESANAN : tercatat
    PESANAN ||--o| PEMBAYARAN : memiliki

    ADMIN {
        int id_admin PK
        varchar username
        varchar password
        varchar nama_admin
    }

    PELANGGAN {
        int id_pelanggan PK
        varchar nama_pelanggan
        varchar no_whatsapp
        varchar email
    }

    PRODUK {
        int id_produk PK
        varchar nama_produk
        text deskripsi
        decimal harga
        int stok
        varchar gambar
        varchar status_produk
    }

    PESANAN {
        int id_pesanan PK
        int id_pelanggan FK
        int id_admin FK
        varchar kode_pesanan
        datetime tanggal_pesan
        date tanggal_pengiriman
        text alamat_pengiriman
        text catatan_kartu
        decimal total_harga
        varchar status_pesanan
    }

    DETAIL_PESANAN {
        int id_detail PK
        int id_pesanan FK
        int id_produk FK
        int jumlah
        decimal harga_saat_pesan
        decimal subtotal
    }

    PEMBAYARAN {
        int id_pembayaran PK
        int id_pesanan FK
        varchar metode_pembayaran
        varchar nama_pengirim
        varchar bukti_pembayaran
        datetime tanggal_pembayaran
        varchar status_pembayaran
    }
```

**Catatan:** Diagram di atas menggambarkan entitas utama pemesanan. Tabel custom bouquet, foto referensi custom, dan zona pengiriman merupakan tabel pendukung yang juga digunakan dalam implementasi database. Untuk menampilkan seluruh hubungan dan atribut tabel tersebut secara akurat, diagram lengkap perlu dicocokkan dengan struktur tabel aktual di TiDB Cloud.

## 4. Penjelasan Hubungan Antarentitas

1. **Admin dan Pesanan**  
   Admin dapat mengelola banyak pesanan. Informasi admin yang menangani pesanan dapat disimpan pada tabel Pesanan melalui `id_admin`.

2. **Pelanggan dan Pesanan**  
   Satu pelanggan dapat melakukan lebih dari satu pesanan, sedangkan satu pesanan hanya dimiliki oleh satu pelanggan.

3. **Pesanan dan Detail Pesanan**  
   Satu pesanan dapat memiliki satu atau lebih detail pesanan yang berisi informasi produk, jumlah, harga saat pemesanan, dan subtotal.

4. **Produk dan Detail Pesanan**  
   Satu produk dapat tercatat dalam banyak detail pesanan, sedangkan setiap detail pesanan mengacu pada satu produk.

5. **Pesanan dan Pembayaran**  
   Data pembayaran terhubung dengan pesanan melalui `id_pesanan`. Hubungan ini digunakan untuk menyimpan informasi pembayaran dan memudahkan admin melakukan verifikasi.

## 5. Kesesuaian ERD dengan Fitur BloomCraft

Rancangan ERD mendukung beberapa proses utama pada website BloomCraft, yaitu:

- **Halaman Beranda dan Katalog:** menggunakan data pada tabel Produk untuk menampilkan buket yang tersedia.
- **Halaman Detail Produk:** menampilkan informasi produk berdasarkan data pada tabel Produk.
- **Halaman Keranjang:** menampung pilihan produk dan jumlah produk yang akan dipesan sebelum checkout.
- **Halaman Checkout:** menggunakan data Pelanggan dan menyimpan informasi pemesanan pada tabel Pesanan.
- **Halaman Pembayaran:** menggunakan tabel Pembayaran untuk menyimpan metode pembayaran, nama pengirim, bukti pembayaran, dan status pembayaran.
- **Halaman Konfirmasi Pesanan:** menampilkan informasi pesanan yang tersimpan pada tabel Pesanan dan Detail Pesanan.
- **Halaman Pelacakan Pesanan:** menggunakan kode pesanan dan nomor WhatsApp pelanggan untuk membantu menampilkan informasi serta status pesanan.
- **Fitur Custom Bouquet:** didukung oleh tabel custom bouquet dan foto referensi untuk menyimpan data permintaan buket sesuai keinginan pelanggan.
- **Pengaturan Pengiriman:** didukung oleh tabel zona pengiriman untuk menyimpan informasi zona dan biaya pengiriman.

## 6. Implementasi Database

ERD digunakan sebagai gambaran hubungan data dalam proses perancangan dan pengembangan database BloomCraft. Dalam implementasinya, database menggunakan TiDB Cloud yang kompatibel dengan MySQL.

Website menggunakan PHP dan MySQLi untuk mengakses database tersebut. Data yang tersimpan digunakan oleh halaman pelanggan maupun admin sesuai dengan kebutuhan masing-masing fitur.

## 7. Kesimpulan

Entity Relationship Diagram (ERD) BloomCraft menggambarkan hubungan antarentitas yang digunakan untuk mendukung proses pemesanan buket berbasis web. Entitas utama terdiri dari Admin, Pelanggan, Produk, Pesanan, Detail Pesanan, dan Pembayaran. Selain itu, terdapat tabel pendukung untuk menangani permintaan custom bouquet, foto referensi, serta pengaturan zona pengiriman.

Rancangan ERD menjadi acuan dalam memahami struktur dan hubungan data yang digunakan pada database TiDB Cloud serta mendukung pengembangan fitur website BloomCraft.
