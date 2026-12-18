# Perancangan Database

Pada tahap ini, dilakukan perancangan database yang digunakan dalam Sistem Pemesanan Buket Berbasis Web BloomCraft. Perancangan database bertujuan untuk menentukan data yang perlu disimpan, hubungan antar-data, serta struktur tabel yang mendukung seluruh proses pada website.

Database dirancang berdasarkan kebutuhan sistem, mulai dari pengelolaan produk, penyimpanan data pelanggan dan pesanan, pencatatan detail produk yang dipesan, pengelolaan pembayaran, hingga proses pemesanan custom bouquet dan pengaturan zona pengiriman.

Dalam pengembangannya, database BloomCraft menggunakan TiDB Cloud yang kompatibel dengan MySQL. Database ini digunakan untuk menyimpan dan mengelola data agar dapat diakses oleh bagian pelanggan maupun admin melalui website.

## Tujuan Perancangan Database

Perancangan database dilakukan dengan tujuan:

- Menentukan data yang dibutuhkan dalam sistem BloomCraft.
- Menentukan tabel dan atribut yang digunakan untuk menyimpan data.
- Menentukan hubungan antar-tabel sesuai kebutuhan sistem.
- Mengurangi pengulangan data yang tidak diperlukan.
- Menjaga keteraturan dan konsistensi data.
- Menjadi dasar dalam proses pembuatan dan pengelolaan database website.

## Dokumentasi Perancangan

Dokumentasi perancangan database BloomCraft terdiri dari beberapa bagian berikut:

- **Entity Relationship Diagram (ERD):** Menggambarkan entitas yang digunakan dalam sistem serta hubungan antar-entitas.
- **Struktur Database:** Menjelaskan tabel, atribut, tipe data, primary key, dan foreign key yang digunakan dalam database.
- **Normalisasi:** Menjelaskan proses penyusunan struktur data agar lebih terorganisasi dan mengurangi pengulangan data.

Perancangan tersebut menjadi acuan dalam membangun tabel dan hubungan antar-data yang digunakan oleh website BloomCraft.

## Implementasi Database

Database BloomCraft menggunakan TiDB Cloud sebagai tempat penyimpanan data utama. Database ini digunakan untuk menyimpan berbagai data yang dibutuhkan sistem, seperti data admin, produk, pelanggan, pesanan, detail pesanan, pembayaran, permintaan custom bouquet, foto referensi custom, dan zona pengiriman.

Pengelolaan database dilakukan melalui koneksi PHP menggunakan MySQLi sehingga website dapat membaca, menambahkan, dan memperbarui data sesuai kebutuhan fitur yang tersedia.

## Tahap Selanjutnya

Hasil perancangan database digunakan sebagai acuan dalam implementasi database TiDB Cloud dan pengembangan fitur website menggunakan PHP, HTML, CSS, dan JavaScript. Struktur database yang telah dibuat kemudian digunakan untuk mendukung proses pengelolaan produk, pemesanan, pembayaran, custom bouquet, dan pengiriman pada BloomCraft.
