<?php
session_start();

require_once "../config/koneksi.php";

// Memastikan ID produk dikirim
if (!isset($_GET['id'])) {
    header("Location: ../pages/katalog.php");
    exit;
}

$id_produk = (int) $_GET['id'];

if ($id_produk <= 0) {
    header("Location: ../pages/katalog.php");
    exit;
}

// Mengambil produk dari database
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id_produk);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: ../pages/katalog.php");
    exit;
}

$produk = mysqli_fetch_assoc($result);

// Memastikan produk tersedia
if ((int)$produk['stok'] <= 0) {
    header("Location: ../pages/katalog.php");
    exit;
}

// Membuat keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Mengecek apakah produk sudah ada di keranjang
if (isset($_SESSION['keranjang'][$id_produk])) {

    $jumlah_sekarang = (int) $_SESSION['keranjang'][$id_produk]['jumlah'];

    // Menambah jumlah jika tidak melebihi stok
    if ($jumlah_sekarang < (int)$produk['stok']) {
        $_SESSION['keranjang'][$id_produk]['jumlah']++;
    }

} else {

    // Memasukkan produk baru ke keranjang
    $_SESSION['keranjang'][$id_produk] = [
        'id_produk' => $produk['id_produk'],
        'nama'      => $produk['nama_produk'],
        'harga'     => $produk['harga'],
        'gambar'    => $produk['gambar'],
        'jumlah'    => 1
    ];
}

// Mengarahkan ke halaman keranjang
header("Location: ../pages/keranjang.php");
exit;
?>