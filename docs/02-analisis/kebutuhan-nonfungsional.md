# Analisis Kebutuhan Nonfungsional

Kebutuhan nonfungsional merupakan kebutuhan yang berkaitan dengan kualitas, keamanan, kemudahan penggunaan, dan kinerja sistem. Kebutuhan ini menjadi acuan agar Sistem Pemesanan Buket Berbasis Web BloomCraft dapat digunakan dengan nyaman, memiliki pengelolaan data yang baik, serta mendukung proses pemesanan dan pengelolaan website.

## 1. Kemudahan Penggunaan (Usability)

1. Website memiliki tampilan yang menarik, rapi, dan mudah dipahami oleh pelanggan maupun admin.
2. Navigasi website disusun dengan jelas agar pengguna dapat menemukan halaman dan fitur yang dibutuhkan.
3. Proses pemesanan dibuat sederhana agar pelanggan dapat melakukan pemesanan tanpa harus membuat akun atau login.
4. Informasi produk, harga, stok, pesanan, pembayaran, dan pengiriman ditampilkan dengan jelas.
5. Halaman admin disusun agar memudahkan penjual dalam mengelola produk, pesanan, pembayaran, dan permintaan buket custom.

## 2. Keamanan (Security)

1. Halaman pengelolaan admin hanya dapat diakses oleh pengguna yang berhasil melakukan login menggunakan akun admin yang terdaftar.
2. Password admin disimpan dalam bentuk hash untuk menghindari penyimpanan password dalam bentuk teks biasa.
3. Sistem melakukan pemeriksaan dan validasi terhadap data yang dimasukkan pengguna sebelum diproses.
4. Akses pelanggan dibatasi pada halaman dan fitur yang memang disediakan untuk pelanggan, sehingga pelanggan tidak dapat menggunakan fitur pengelolaan admin.
5. Sistem melakukan pemeriksaan terhadap file yang diunggah, khususnya bukti pembayaran dan foto referensi buket custom, sesuai ketentuan unggahan yang diterapkan.
6. Informasi koneksi database dan data konfigurasi yang bersifat rahasia tidak ditampilkan kepada pengguna maupun disimpan secara terbuka pada repositori publik.

## 3. Kinerja (Performance)

1. Website dapat menampilkan halaman dan informasi produk dengan waktu pemuatan yang wajar pada lingkungan pengujian.
2. Sistem dapat memproses data keranjang, pemesanan, pembayaran, dan pengelolaan produk sesuai fungsi yang tersedia.
3. Sistem dapat mengambil dan menyimpan data melalui database TiDB Cloud sesuai kebutuhan proses website.
4. Tampilan dan proses website dibuat agar tetap nyaman digunakan tanpa menggunakan elemen yang berlebihan.

## 4. Kompatibilitas (Compatibility)

1. Website dapat diakses melalui browser modern, seperti Google Chrome.
2. Website dirancang agar dapat digunakan melalui perangkat laptop, komputer, maupun ponsel.
3. Tampilan halaman menyesuaikan ukuran layar perangkat yang digunakan sehingga informasi tetap mudah dibaca.
4. Sistem dikembangkan menggunakan PHP dan dijalankan melalui lingkungan server web seperti Apache pada XAMPP.

## 5. Keandalan Data (Data Reliability)

1. Data produk, pelanggan, pesanan, detail pesanan, pembayaran, dan data pendukung lainnya disimpan dalam database TiDB Cloud.
2. Sistem menampilkan informasi berdasarkan data yang tersimpan di dalam database.
3. Sistem menjaga keterkaitan data pelanggan, produk, pesanan, detail pesanan, dan pembayaran agar informasi dapat dikelola sesuai hubungannya.
4. Perubahan status pembayaran dan pesanan disimpan berdasarkan proses yang dilakukan admin.
5. Data pesanan dapat digunakan kembali untuk kebutuhan pemeriksaan dan pelacakan oleh pelanggan maupun pengelolaan oleh admin.

## 6. Pemeliharaan (Maintainability)

1. Struktur folder dan file website disusun secara teratur agar kode program lebih mudah dipahami dan dikembangkan.
2. Kode program dipisahkan berdasarkan fungsinya, seperti konfigurasi database, halaman pelanggan, halaman admin, proses backend, CSS, dan JavaScript.
3. Pengembangan website dikelola menggunakan Git dan GitHub agar perubahan kode serta riwayat pengerjaan dapat ditelusuri.
4. Dokumentasi proyek disimpan di dalam repositori GitHub sebagai panduan mengenai perencanaan, analisis, perancangan, implementasi, dan pengujian sistem.
5. Pembagian pengerjaan antara anggota kelompok dilakukan berdasarkan bagian yang dikerjakan masing-masing, dengan perubahan proyek dikelola pada branch utama `main`.
