<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$password = "";
$database = "pemesanan_buket";

// Menghubungkan PHP dengan database MySQL
$conn = mysqli_connect($host, $user, $password, $database);

// Memeriksa apakah koneksi database berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur charset agar mendukung karakter dengan baik
mysqli_set_charset($conn, "utf8mb4");

// Fungsi untuk mengubah angka menjadi format Rupiah
if (!function_exists('formatRupiah')) {
    function formatRupiah($angka)
    {
        return "Rp " . number_format((float)$angka, 0, ',', '.');
    }
}
?>