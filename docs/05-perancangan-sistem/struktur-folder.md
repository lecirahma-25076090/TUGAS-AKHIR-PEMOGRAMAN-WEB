# Struktur Folder Website BloomCraft

## 1. Deskripsi

Struktur folder merupakan susunan tempat penyimpanan file dan dokumen yang digunakan dalam proyek website BloomCraft. Struktur ini dibuat agar setiap file memiliki tempat masing-masing sesuai dengan fungsinya sehingga lebih mudah ditemukan, dikelola, dan dikembangkan.

Website BloomCraft dikembangkan menggunakan PHP, HTML, CSS, dan JavaScript. File program utama ditempatkan di dalam folder `src/`, sedangkan dokumentasi proyek disimpan di dalam folder `docs/`.

Pembagian folder juga dilakukan untuk memisahkan halaman pelanggan, halaman admin, komponen website, konfigurasi database, proses backend, dan aset pendukung tampilan.

## 2. Struktur Folder Proyek

Berikut merupakan gambaran struktur folder utama proyek BloomCraft:

```text
TUGAS-AKHIR-PEMOGRAMAN-WEB/
│
├── README.md
│
├── docs/
│   ├── 01-perencanaan/
│   ├── 02-analisis/
│   ├── 03-wireframe/
│   ├── 04-perancangan-database/
│   ├── 05-perancangan-sistem/
│   ├── 06-implementasi/
│   ├── 07-pengujian/
│   └── 08-penyelesaian/
│
├── database/
│
└── src/
    │
    ├── index.php
    │
    ├── admin/
    │
    ├── pages/
    │
    ├── proses/
    │
    ├── components/
    │
    ├── config/
    │
    └── assets/
        ├── css/
        ├── js/
        └── images/
```

Struktur di atas merupakan gambaran pengelompokan folder proyek. Rincian file di dalam setiap folder dapat berkembang mengikuti kebutuhan implementasi website.

## 3. Penjelasan Fungsi Folder dan File

**1. README.md**

Digunakan untuk memberikan informasi umum mengenai proyek BloomCraft, seperti deskripsi website, teknologi yang digunakan, dan informasi lain yang diperlukan untuk memahami proyek.

**2. docs/**

Digunakan untuk menyimpan seluruh dokumentasi proyek, mulai dari tahap perencanaan, analisis kebutuhan, wireframe, perancangan database, perancangan sistem, implementasi, pengujian, hingga penyelesaian.

**3. database/**

Digunakan untuk menyimpan file pendukung yang berkaitan dengan database, seperti dokumentasi atau file SQL apabila disediakan dalam proyek.

Database utama BloomCraft menggunakan TiDB Cloud sehingga data aplikasi tidak hanya bergantung pada penyimpanan file database di dalam repositori.

**4. src/**

Merupakan folder utama yang berisi kode program website BloomCraft. Folder ini memisahkan bagian-bagian aplikasi berdasarkan fungsi masing-masing agar kode program lebih mudah dikelola.

Di dalam folder `src/` terdapat beberapa bagian berikut:

- **index.php** – Merupakan file utama yang digunakan untuk mengakses halaman awal website pelanggan.
- **admin/** – Digunakan untuk menyimpan halaman pengelolaan website yang hanya dapat diakses oleh admin setelah login.
- **pages/** – Digunakan untuk menyimpan halaman-halaman yang berkaitan dengan aktivitas pelanggan, seperti katalog, keranjang, checkout, pembayaran, dan pelacakan pesanan.
- **proses/** – Digunakan untuk menyimpan file PHP yang menangani proses backend, seperti pemrosesan pesanan, pembayaran, produk, dan aktivitas lainnya.
- **components/** – Digunakan untuk menyimpan bagian tampilan yang digunakan kembali pada beberapa halaman, seperti navigasi dan footer.
- **config/** – Digunakan untuk menyimpan konfigurasi aplikasi, termasuk pengaturan koneksi ke database TiDB Cloud.
- **assets/** – Digunakan untuk menyimpan file pendukung tampilan website, seperti CSS, JavaScript, gambar produk, dan file gambar lainnya.

**5. src/assets/**

Folder ini berisi aset yang digunakan untuk mendukung tampilan dan interaksi website.

- **css/** – Menyimpan file CSS untuk mengatur tampilan halaman pelanggan dan admin.
- **js/** – Menyimpan file JavaScript untuk mendukung interaksi dan fungsi pada halaman website.
- **images/** – Menyimpan gambar produk buket, gambar pendukung tampilan, serta file gambar lain yang digunakan dalam website.

## 4. Pembagian Kode Program

Agar pengembangan website lebih terorganisir, kode program BloomCraft dibagi berdasarkan fungsi dan penggunaannya.

1. **Bagian pelanggan:** Berisi halaman yang digunakan pelanggan untuk melihat produk, melakukan pemesanan, mengunggah bukti pembayaran, mengajukan buket custom, dan melacak pesanan.
2. **Bagian admin:** Berisi halaman yang digunakan admin untuk mengelola produk, pesanan, pembayaran, buket custom, dan zona ongkir.
3. **Bagian backend:** Berisi proses PHP yang menangani pengolahan data dan komunikasi dengan database.
4. **Bagian konfigurasi:** Berisi pengaturan yang diperlukan aplikasi untuk terhubung dengan database.
5. **Bagian aset:** Berisi file CSS, JavaScript, dan gambar yang mendukung tampilan serta interaksi website.

## 5. Tujuan Struktur Folder

Struktur folder BloomCraft dibuat agar file program dan dokumentasi tersimpan secara teratur berdasarkan fungsinya. Dengan adanya pembagian tersebut, proses pencarian file, pengembangan fitur, perbaikan program, dan pemeliharaan website dapat dilakukan dengan lebih mudah.

Selain itu, struktur folder membantu anggota kelompok memahami letak dan fungsi setiap bagian program sehingga proses pengerjaan proyek dapat dilakukan secara lebih terarah.
