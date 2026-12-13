
<?php
require_once __DIR__ . '/../config/koneksi.php';

date_default_timezone_set('Asia/Jakarta');

// Pastikan proses dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/katalog.php");
    exit;
}

// Ambil data dari formulir persetujuan
$id_pesanan = isset($_POST['id_pesanan'])
    ? (int)$_POST['id_pesanan']
    : 0;

$kode_pesanan = isset($_POST['kode_pesanan'])
    ? trim($_POST['kode_pesanan'])
    : '';

$aksi = isset($_POST['aksi'])
    ? trim($_POST['aksi'])
    : '';

// Validasi data formulir
if (
    $id_pesanan <= 0 ||
    $kode_pesanan === '' ||
    $aksi !== 'setujui'
) {
    die("Data persetujuan ongkir tidak valid.");
}

try {

    mysqli_begin_transaction($conn);

    // Ambil data pesanan dan kunci selama transaksi
    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            id_pesanan,
            kode_pesanan,
            metode_pengiriman,
            status_validasi_ongkir,
            status_persetujuan_ongkir
         FROM pesanan
         WHERE id_pesanan = ?
           AND kode_pesanan = ?
         LIMIT 1
         FOR UPDATE"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $id_pesanan,
        $kode_pesanan
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal memeriksa data pesanan.");
    }

    $result = mysqli_stmt_get_result($stmt);
    $pesanan = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    // Pastikan pesanan ditemukan
    if (!$pesanan) {
        throw new Exception("Pesanan tidak ditemukan.");
    }

    // Pastikan metode pengiriman adalah diantar
    if ($pesanan['metode_pengiriman'] !== 'diantar') {
        throw new Exception(
            "Persetujuan ongkir hanya diperlukan untuk pesanan yang diantar."
        );
    }

    // Pastikan admin sudah memvalidasi ongkir
    if ($pesanan['status_validasi_ongkir'] !== 'disetujui') {
        throw new Exception(
            "Ongkir belum divalidasi oleh admin. Silakan tunggu pemeriksaan terlebih dahulu."
        );
    }

    // Pastikan pelanggan memang sedang diminta menyetujui ongkir
    if (
        $pesanan['status_persetujuan_ongkir'] !== 'menunggu persetujuan'
    ) {
        throw new Exception(
            "Pesanan ini tidak sedang menunggu persetujuan ongkir."
        );
    }

    // Simpan persetujuan pelanggan
    $status_persetujuan = 'disetujui';

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE pesanan
         SET status_persetujuan_ongkir = ?
         WHERE id_pesanan = ?
           AND kode_pesanan = ?
           AND status_validasi_ongkir = 'disetujui'
           AND status_persetujuan_ongkir = 'menunggu persetujuan'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sis",
        $status_persetujuan,
        $id_pesanan,
        $kode_pesanan
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan persetujuan ongkir.");
    }

    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        throw new Exception(
            "Persetujuan ongkir gagal disimpan. Silakan periksa kembali status pesanan."
        );
    }

    mysqli_stmt_close($stmt);

    // Simpan seluruh perubahan
    mysqli_commit($conn);

    // Kembali ke halaman pelacakan pesanan
    header(
        "Location: ../pages/tracking.php?kode=" .
        urlencode($kode_pesanan)
    );
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    die(
        "Persetujuan ongkir gagal: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
    );
}
