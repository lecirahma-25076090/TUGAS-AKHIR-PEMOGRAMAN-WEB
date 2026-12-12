
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Memastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php");
    exit;
}

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/custom_bouquet.php");
    exit;
}

// Mengambil data dari formulir
$id_custom = (int)($_POST['id_custom'] ?? 0);
$harga_penawaran = (float)($_POST['harga_penawaran'] ?? 0);
$catatan_admin = trim($_POST['catatan_admin'] ?? '');

// Validasi data
if ($id_custom <= 0 || $harga_penawaran <= 0) {
    header("Location: ../admin/detail_custom_bouquet.php?id=" . $id_custom . "&pesan=gagal");
    exit;
}

try {
    // Memulai transaksi database
    mysqli_begin_transaction($conn);

    // Memastikan permintaan custom masih menunggu review
    $stmt_cek = mysqli_prepare(
        $conn,
        "SELECT id_custom, status_custom
         FROM custom_bouquet
         WHERE id_custom = ?
         FOR UPDATE"
    );

    if (!$stmt_cek) {
        throw new Exception("Gagal memeriksa permintaan custom.");
    }

    mysqli_stmt_bind_param($stmt_cek, "i", $id_custom);
    mysqli_stmt_execute($stmt_cek);

    $result = mysqli_stmt_get_result($stmt_cek);
    $custom = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt_cek);

    if (!$custom) {
        throw new Exception("Data Custom Bouquet tidak ditemukan.");
    }

    if ($custom['status_custom'] !== 'menunggu review') {
        throw new Exception("Permintaan ini sudah diproses sebelumnya.");
    }

    // Menyimpan harga penawaran dan catatan admin
    $status_baru = 'menunggu persetujuan pelanggan';

    $stmt_update = mysqli_prepare(
        $conn,
        "UPDATE custom_bouquet
         SET harga_penawaran = ?,
             catatan_admin = ?,
             status_custom = ?
         WHERE id_custom = ?"
    );

    if (!$stmt_update) {
        throw new Exception("Gagal menyiapkan penyimpanan penawaran.");
    }

    mysqli_stmt_bind_param(
        $stmt_update,
        "dssi",
        $harga_penawaran,
        $catatan_admin,
        $status_baru,
        $id_custom
    );

    if (!mysqli_stmt_execute($stmt_update)) {
        throw new Exception("Penawaran gagal disimpan.");
    }

    mysqli_stmt_close($stmt_update);

    // Menyelesaikan transaksi
    mysqli_commit($conn);

    // Kembali ke halaman detail
   header(
    "Location: ../admin/detail_custom_bouquet.php?id=" .
    $id_custom . "&penawaran=berhasil"
);
exit;

} catch (Throwable $e) {
    // Membatalkan perubahan jika terjadi kesalahan
    mysqli_rollback($conn);

    error_log("Error penawaran Custom Bouquet: " . $e->getMessage());

    header(
        "Location: ../admin/detail_custom_bouquet.php?id=" .
        $id_custom . "&pesan=gagal"
    );
    exit;
}
