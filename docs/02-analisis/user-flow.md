# User Flow Sistem Pemesanan Buket BloomCraft

User Flow merupakan gambaran alur pengguna ketika berinteraksi dengan Sistem Pemesanan Buket Berbasis Web BloomCraft. User Flow ini menggambarkan langkah-langkah yang dilakukan pelanggan dalam melihat produk, melakukan pemesanan, mengajukan permintaan custom bouquet, melakukan pembayaran, dan melacak pesanan. Selain itu, terdapat alur admin dalam mengelola produk, pesanan, pembayaran, permintaan custom bouquet, serta zona pengiriman.

## 1. User Flow Pelanggan

Alur pelanggan dimulai dari halaman Beranda. Pelanggan dapat melihat katalog produk, memilih buket yang tersedia, memasukkan produk ke keranjang, kemudian melanjutkan ke proses checkout. Pelanggan mengisi data pemesanan dan pengiriman sebelum melanjutkan ke pembayaran.

Selain memesan produk yang tersedia di katalog, pelanggan juga dapat mengajukan permintaan custom bouquet sesuai keinginan.

### Diagram User Flow Pelanggan

```mermaid
flowchart TD
    A[Beranda] --> B[Katalog Buket]
    B --> C[Detail Produk]
    C --> D{Ingin Memesan?}
    D -->|Ya| E[Masukkan ke Keranjang]
    D -->|Tidak| B
    E --> F[Keranjang]
    F --> G{Lanjut Checkout?}
    G -->|Ya| H[Checkout]
    G -->|Tidak| B
    H --> I[Isi Data Pemesan dan Pengiriman]
    I --> J[Pilih Zona Pengiriman]
    J --> K[Periksa Ringkasan dan Total Pesanan]
    K --> L[Pembayaran]
    L --> M[Upload Bukti Pembayaran]
    M --> N[Konfirmasi Pesanan]
    N --> O[Lacak Pesanan]

    A --> P[Permintaan Custom Bouquet]
    P --> Q[Isi Detail Custom]
    Q --> R[Upload Foto Referensi]
    R --> S[Kirim Permintaan]
    S --> T[Menunggu Respons Admin]
    T --> U{Penawaran Admin}
    U -->|Setuju| V[Lanjut Proses Pemesanan]
    U -->|Belum Setuju atau Perlu Respons| W[Kirim Tanggapan]
    W --> T
    U -->|Tidak Melanjutkan| X[Selesai]
    V --> H
```

### Penjelasan Alur Pelanggan

1. Pelanggan membuka halaman Beranda untuk melihat informasi utama dan navigasi website BloomCraft.
2. Pelanggan masuk ke halaman Katalog Buket untuk melihat pilihan produk, kategori, harga, dan ketersediaan produk.
3. Pelanggan memilih produk yang diinginkan untuk melihat informasi lebih lengkap pada halaman Detail Produk.
4. Jika tertarik untuk membeli, pelanggan memasukkan produk ke Keranjang.
5. Pelanggan memeriksa isi keranjang, mengubah jumlah produk, atau menghapus produk yang tidak diinginkan.
6. Pelanggan melanjutkan ke halaman Checkout untuk mengisi data pemesan dan pengiriman, seperti nama, nomor WhatsApp, email jika diperlukan, alamat, tanggal pengiriman, dan catatan kartu.
7. Pelanggan menentukan zona pengiriman sesuai alamat tujuan agar sistem dapat menghitung biaya pengiriman.
8. Sistem menampilkan ringkasan pesanan yang berisi produk, jumlah, harga, biaya pengiriman, dan total pembayaran.
9. Pelanggan melanjutkan ke halaman Pembayaran untuk melihat informasi rekening atau metode pembayaran yang tersedia.
10. Setelah melakukan pembayaran, pelanggan mengunggah bukti pembayaran.
11. Sistem menampilkan konfirmasi pesanan beserta kode pesanan.
12. Pelanggan dapat menggunakan kode pesanan dan nomor WhatsApp untuk melihat perkembangan pesanan melalui halaman Lacak Pesanan.

### Alur Permintaan Custom Bouquet

1. Pelanggan membuka halaman atau fitur pemesanan custom bouquet.
2. Pelanggan mengisi detail buket yang diinginkan sesuai pilihan dan keterangan yang tersedia.
3. Pelanggan dapat mengunggah foto referensi sebagai gambaran buket yang ingin dibuat.
4. Pelanggan mengirimkan permintaan custom kepada admin.
5. Admin memeriksa permintaan dan memberikan respons atau penawaran kepada pelanggan.
6. Pelanggan melihat penawaran yang diberikan admin dan memberikan tanggapan.
7. Jika pelanggan menyetujui penawaran, permintaan dapat dilanjutkan ke proses pemesanan.
8. Jika pelanggan belum menyetujui penawaran, pelanggan dapat memberikan tanggapan kembali. Jika tidak ingin melanjutkan, proses permintaan dapat diakhiri.

## 2. User Flow Pelacakan Pesanan

Fitur pelacakan pesanan digunakan agar pelanggan dapat mengetahui perkembangan pesanannya tanpa harus membuat akun atau melakukan login. Pelanggan cukup memasukkan kode pesanan dan nomor WhatsApp yang digunakan saat checkout.

### Diagram User Flow Pelacakan Pesanan

```mermaid
flowchart TD
    A[Lacak Pesanan] --> B[Masukkan Kode Pesanan]
    B --> C[Masukkan Nomor WhatsApp]
    C --> D{Data Sesuai?}
    D -->|Ya| E[Tampilkan Detail Pesanan]
    E --> F[Tampilkan Status Pesanan]
    D -->|Tidak| G[Pesanan Tidak Ditemukan]
    G --> A
```

### Penjelasan Alur Pelacakan Pesanan

1. Pelanggan membuka halaman Lacak Pesanan.
2. Pelanggan memasukkan kode pesanan yang diperoleh setelah melakukan pemesanan.
3. Pelanggan memasukkan nomor WhatsApp yang digunakan saat checkout.
4. Sistem memeriksa kesesuaian kode pesanan dan nomor WhatsApp dengan data yang tersimpan di database.
5. Jika data sesuai, sistem menampilkan detail pesanan beserta status terbarunya.
6. Jika data tidak sesuai atau pesanan tidak ditemukan, sistem menampilkan pesan kesalahan.
7. Pelanggan dapat mengulangi pencarian dengan memasukkan data yang benar.

## 3. User Flow Admin

Admin merupakan pengguna yang bertugas mengelola data dan aktivitas pada website BloomCraft. Admin harus melakukan login terlebih dahulu menggunakan akun yang telah tersedia untuk mengakses dashboard dan fitur pengelolaan sistem.

### Diagram User Flow Admin

```mermaid
flowchart TD
    A[Login Admin] --> B{Login Berhasil?}
    B -->|Ya| C[Dashboard Admin]
    B -->|Tidak| D[Pesan Kesalahan]
    D --> A

    C --> E[Kelola Produk]
    C --> F[Kelola Pesanan]
    C --> G[Kelola Pembayaran]
    C --> H[Kelola Custom Bouquet]
    C --> I[Kelola Zona Pengiriman]

    E --> J[Lihat Daftar Produk]
    J --> K[Tambah Produk]
    J --> L[Edit Produk]
    J --> M[Atur Stok dan Status Produk]
    J --> N[Hapus Produk]

    F --> O[Lihat Daftar Pesanan]
    O --> P[Lihat Detail Pesanan]
    P --> Q[Update Status Pesanan]

    G --> R[Lihat Bukti Pembayaran]
    R --> S{Verifikasi Pembayaran}
    S -->|Valid| T[Perbarui Status Pembayaran]
    S -->|Tidak Valid| U[Informasikan Pembayaran Tidak Valid]

    H --> V[Lihat Permintaan Custom]
    V --> W[Lihat Detail dan Foto Referensi]
    W --> X[Berikan Respons atau Penawaran]
    X --> Y[Proses Tanggapan Pelanggan]

    I --> Z[Lihat Daftar Zona Pengiriman]
    Z --> AA[Tambah atau Edit Zona dan Biaya]
```

### Penjelasan Alur Admin

1. Admin membuka halaman Login Admin dan memasukkan username serta password.
2. Sistem memeriksa data login. Jika berhasil, admin diarahkan ke Dashboard Admin. Jika gagal, sistem menampilkan pesan kesalahan dan admin dapat mencoba kembali.
3. Pada Dashboard Admin, admin dapat melihat ringkasan informasi produk, pesanan, dan pembayaran.
4. Pada menu Kelola Produk, admin dapat melihat daftar produk, menambahkan produk baru, mengedit informasi produk, mengatur stok dan status ketersediaan produk, serta menghapus produk yang tidak lagi dijual.
5. Pada menu Kelola Pesanan, admin dapat melihat daftar pesanan, membuka detail pesanan, memeriksa informasi pelanggan dan pengiriman, serta memperbarui status pesanan.
6. Pada menu Kelola Pembayaran, admin dapat melihat bukti pembayaran yang diunggah pelanggan dan melakukan verifikasi pembayaran.
7. Jika pembayaran dinyatakan valid, sistem memperbarui status pembayaran dan status pesanan sesuai proses yang berlaku. Jika pembayaran tidak valid, pelanggan dapat memperbaiki atau mengunggah ulang bukti pembayaran.
8. Pada menu Kelola Custom Bouquet, admin dapat melihat permintaan custom, memeriksa detail dan foto referensi, serta memberikan respons atau penawaran kepada pelanggan.
9. Admin dapat memproses permintaan custom berdasarkan tanggapan dan persetujuan pelanggan.
10. Pada menu Kelola Zona Pengiriman, admin dapat melihat dan mengatur zona pengiriman beserta biaya pengiriman yang berlaku.

## 4. Kesimpulan User Flow

User Flow BloomCraft menggambarkan hubungan antara aktivitas pelanggan dan admin dalam menggunakan sistem pemesanan buket berbasis web. Pelanggan dapat melihat produk, melakukan pemesanan, mengajukan custom bouquet, melakukan pembayaran, serta melacak pesanan tanpa harus membuat akun.

Sementara itu, admin bertugas mengelola produk, termasuk menambah, mengedit, dan menghapus produk, memproses pesanan, memverifikasi pembayaran, menangani permintaan custom bouquet, serta mengatur zona dan biaya pengiriman.

User Flow ini menjadi gambaran alur penggunaan sistem yang dikembangkan. Dengan adanya alur tersebut, proses pengembangan dan pengujian website dapat dilakukan berdasarkan aktivitas yang tersedia pada BloomCraft.
