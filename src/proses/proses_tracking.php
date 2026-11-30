
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Memastikan proses hanya dijalankan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/tracking.php");
    exit;
}

// Mengambil kode pesanan
$kode_pesanan = trim($_POST['kode_pesanan'] ?? '');

// Memeriksa apakah kode pesanan diisi
if ($kode_pesanan === '') {
    header("Location: ../pages/tracking.php?error=" . urlencode("Kode pesanan harus diisi."));
    exit;
}

// Mencari data pesanan berdasarkan kode pesanan
$query = "SELECT
            p.id_pesanan,
            p.kode_pesanan,
            p.tanggal_pesan,
            p.tanggal_pengiriman,
            p.alamat_pengiriman,
            p.total_harga,
            p.status_pesanan,
            p.catatan_kartu,
            pl.nama_pelanggan,
            pl.no_whatsapp
          FROM pesanan p
          JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
          WHERE p.kode_pesanan = ?
          LIMIT 1";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    header("Location: ../pages/tracking.php?error=" . urlencode("Terjadi kesalahan saat mencari pesanan."));
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $kode_pesanan);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    mysqli_stmt_close($stmt);

    header("Location: ../pages/tracking.php?error=" . urlencode("Kode pesanan tidak ditemukan."));
    exit;
}

// Menyimpan data pesanan ke session
$data_pesanan = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Mengambil informasi pembayaran
$query_pembayaran = "SELECT
                        metode_pembayaran,
                        nama_pengirim,
                        tanggal_pembayaran,
                        status_pembayaran
                     FROM pembayaran
                     WHERE id_pesanan = ?
                     LIMIT 1";

$stmt_pembayaran = mysqli_prepare($koneksi, $query_pembayaran);

if (!$stmt_pembayaran) {
    header("Location: ../pages/tracking.php?error=" . urlencode("Terjadi kesalahan saat mengambil informasi pembayaran."));
    exit;
}

mysqli_stmt_bind_param(
    $stmt_pembayaran,
    "i",
    $data_pesanan['id_pesanan']
);

mysqli_stmt_execute($stmt_pembayaran);

$result_pembayaran = mysqli_stmt_get_result($stmt_pembayaran);

$data_pembayaran = mysqli_fetch_assoc($result_pembayaran);

mysqli_stmt_close($stmt_pembayaran);

// Menyimpan hasil pencarian ke session
$_SESSION['hasil_tracking'] = [
    'pesanan' => $data_pesanan,
    'pembayaran' => $data_pembayaran
];

// Kembali ke halaman tracking
header("Location: ../pages/tracking.php?hasil=1");
exit;
