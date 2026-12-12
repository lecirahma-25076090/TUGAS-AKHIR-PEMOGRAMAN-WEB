<?php
// Memulai session untuk menyimpan keranjang belanja
session_start();

// Menghubungkan dengan database
require_once __DIR__ . '/../config/koneksi.php';

// Fungsi untuk mengarahkan pengguna kembali ke katalog
function kembaliKeKatalog()
{
    header("Location: ../pages/katalog.php");
    exit;
}

// Memastikan ID produk dikirim melalui URL
if (!isset($_GET['id'])) {
    kembaliKeKatalog();
}

// Mengubah ID produk menjadi integer
$id_produk = (int) $_GET['id'];

// Memastikan ID produk valid
if ($id_produk <= 0) {
    kembaliKeKatalog();
}

// Menentukan ukuran dan faktor harga (Kecil, Menengah, Besar)
$ukuran = strtolower(trim($_GET['ukuran'] ?? $_POST['ukuran'] ?? 'kecil'));
$multiplier_map = [
    'kecil'    => 1.0,
    'menengah' => 1.3,
    'besar'    => 1.6,
];
if (!isset($multiplier_map[$ukuran])) {
    $ukuran = 'kecil';
}
$label_ukuran = ucfirst($ukuran);

// Mengambil produk dari database menggunakan prepared statement
$stmt = mysqli_prepare(
    $conn,
    "SELECT id_produk, nama_produk, harga, stok, gambar, status_produk
     FROM produk
     WHERE id_produk = ?"
);

// Mengikat ID produk ke query
mysqli_stmt_bind_param($stmt, "i", $id_produk);

// Menjalankan query
mysqli_stmt_execute($stmt);

// Mengambil hasil query
$result = mysqli_stmt_get_result($stmt);

// Memastikan produk ditemukan
if (!$result || mysqli_num_rows($result) === 0) {

    $_SESSION['pesan_keranjang'] = "Produk tidak ditemukan.";

    header("Location: ../pages/katalog.php");
    exit;
}

// Mengambil data produk
$produk = mysqli_fetch_assoc($result);

// Menutup statement
mysqli_stmt_close($stmt);

// Memastikan produk berstatus tersedia
if ($produk['status_produk'] !== 'tersedia') {

    $_SESSION['pesan_keranjang'] = "Produk sedang tidak tersedia.";

    header("Location: ../pages/katalog.php");
    exit;
}

// Memastikan stok produk masih tersedia
if ((int)$produk['stok'] <= 0) {

    $_SESSION['pesan_keranjang'] = "Stok produk sudah habis.";

    header("Location: ../pages/katalog.php");
    exit;
}

$harga_ukuran = (float)(round(((float)$produk['harga'] * $multiplier_map[$ukuran]) / 5000) * 5000);
$cart_key = $id_produk . '_' . $ukuran;

// Membuat keranjang jika belum tersedia
if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Mengecek apakah produk dengan ukuran yang sama sudah ada di keranjang
if (isset($_SESSION['keranjang'][$cart_key])) {

    // Mengambil jumlah produk saat ini di keranjang
    $jumlah_sekarang = (int) ($_SESSION['keranjang'][$cart_key]['jumlah'] ?? 0);

    // Memastikan penambahan jumlah tidak melebihi stok
    if ($jumlah_sekarang < (int)$produk['stok']) {

        // Menambah jumlah produk
        $_SESSION['keranjang'][$cart_key]['jumlah']++;
        $_SESSION['keranjang'][$cart_key]['harga'] = $harga_ukuran;
        $_SESSION['keranjang'][$cart_key]['ukuran'] = $ukuran;

        $_SESSION['pesan_keranjang'] =
            "Jumlah " . $produk['nama_produk'] . " (" . $label_ukuran . ") berhasil ditambahkan.";

    } else {

        // Memberikan pesan jika jumlah sudah mencapai stok
        $_SESSION['pesan_keranjang'] =
            "Jumlah produk sudah mencapai batas stok yang tersedia.";
    }

} else {

    // Menambahkan produk baru ke keranjang
    $_SESSION['keranjang'][$cart_key] = [
        'id_produk' => (int) $produk['id_produk'],
        'nama'      => $produk['nama_produk'],
        'ukuran'    => $ukuran,
        'harga'     => $harga_ukuran,
        'gambar'    => $produk['gambar'],
        'jumlah'    => 1
    ];

    $_SESSION['pesan_keranjang'] =
        $produk['nama_produk'] . " (" . $label_ukuran . ") berhasil ditambahkan ke keranjang.";
}

// Mengarahkan pengguna ke halaman keranjang
header("Location: ../pages/keranjang.php");
exit;
?>