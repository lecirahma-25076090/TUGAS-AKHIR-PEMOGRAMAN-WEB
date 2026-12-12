
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Pastikan proses dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/katalog.php");
    exit;
}

// Ambil data dari form
$id_custom = isset($_POST['id_custom']) ? (int)$_POST['id_custom'] : 0;
$aksi = isset($_POST['aksi']) ? trim($_POST['aksi']) : '';

// Validasi data
if ($id_custom <= 0 || !in_array($aksi, ['terima', 'tolak'], true)) {
    die("Permintaan tidak valid.");
}

try {
    mysqli_begin_transaction($conn);

    // Ambil data pengajuan dan kunci sementara selama transaksi
    $stmt = mysqli_prepare(
        $conn,
        "SELECT kode_custom, status_custom, harga_penawaran
         FROM custom_bouquet
         WHERE id_custom = ?
         LIMIT 1
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_custom);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $custom = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$custom) {
        throw new Exception("Pengajuan Custom Bouquet tidak ditemukan.");
    }

    // Pastikan admin sudah memberikan penawaran
    if (
        $custom['status_custom'] !== 'menunggu persetujuan pelanggan' ||
        $custom['harga_penawaran'] === null ||
        (float)$custom['harga_penawaran'] <= 0
    ) {
        throw new Exception("Penawaran belum tersedia atau sudah diproses.");
    }

    // Tentukan status berdasarkan pilihan pelanggan
    $status_baru = ($aksi === 'terima')
        ? 'diterima'
        : 'ditolak';

    // Perbarui status pengajuan
    $update = mysqli_prepare(
        $conn,
        "UPDATE custom_bouquet
         SET status_custom = ?
         WHERE id_custom = ?"
    );

    mysqli_stmt_bind_param($update, "si", $status_baru, $id_custom);
    mysqli_stmt_execute($update);

    mysqli_stmt_close($update);

    mysqli_commit($conn);

    // Kembali ke halaman status
    header(
        "Location: ../pages/status_custom_bouquet.php?kode=" .
        urlencode($custom['kode_custom'])
    );
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);

    die(
        "Gagal memproses pilihan: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
    );
}
