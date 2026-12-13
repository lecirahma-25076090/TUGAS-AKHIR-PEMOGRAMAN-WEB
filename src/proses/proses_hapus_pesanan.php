
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Memastikan hanya admin yang sudah login dapat menghapus pesanan
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php");
    exit;
}

// Memastikan proses hanya dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/pesanan.php");
    exit;
}

// Mengambil ID pesanan
$id_pesanan = isset($_POST['id_pesanan'])
    ? (int) $_POST['id_pesanan']
    : 0;

// Memastikan ID pesanan valid
if ($id_pesanan <= 0) {
    header("Location: ../admin/pesanan.php");
    exit;
}

// Memulai transaksi
mysqli_begin_transaction($conn);

try {
    // Menghapus data custom bouquet yang terhubung dengan pesanan
    $stmt_custom = mysqli_prepare(
        $conn,
        "DELETE FROM custom_bouquet WHERE id_pesanan = ?"
    );

    if (!$stmt_custom) {
        throw new Exception("Gagal menyiapkan penghapusan custom bouquet.");
    }

    mysqli_stmt_bind_param($stmt_custom, "i", $id_pesanan);

    if (!mysqli_stmt_execute($stmt_custom)) {
        throw new Exception("Gagal menghapus data custom bouquet.");
    }

    mysqli_stmt_close($stmt_custom);

    // Menghapus pesanan
    // Detail pesanan dan pembayaran akan terhapus otomatis melalui ON DELETE CASCADE
    $stmt_pesanan = mysqli_prepare(
        $conn,
        "DELETE FROM pesanan WHERE id_pesanan = ?"
    );

    if (!$stmt_pesanan) {
        throw new Exception("Gagal menyiapkan penghapusan pesanan.");
    }

    mysqli_stmt_bind_param($stmt_pesanan, "i", $id_pesanan);

    if (!mysqli_stmt_execute($stmt_pesanan)) {
        throw new Exception("Gagal menghapus pesanan.");
    }

    $jumlah_terhapus = mysqli_stmt_affected_rows($stmt_pesanan);

    mysqli_stmt_close($stmt_pesanan);

    if ($jumlah_terhapus === 0) {
        throw new Exception("Pesanan tidak ditemukan.");
    }

    // Menyimpan perubahan
    mysqli_commit($conn);

    header("Location: ../admin/pesanan.php?pesan=hapus_berhasil");
    exit;

} catch (Exception $e) {
    // Membatalkan perubahan jika terjadi kesalahan
    mysqli_rollback($conn);

    header("Location: ../admin/pesanan.php?pesan=hapus_gagal");
    exit;
}
