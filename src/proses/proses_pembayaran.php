
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/pembayaran.php");
    exit;
}

// Mengambil data formulir
$kode_pesanan = trim($_POST['kode_pesanan'] ?? '');
$metode = trim($_POST['metode_pembayaran'] ?? '');
$nama_pengirim = trim($_POST['nama_pengirim'] ?? '');

function kembali($kode, $error) {
    header(
        "Location: ../pages/pembayaran.php?kode=" .
        urlencode($kode) . "&error=" . urlencode($error)
    );
    exit;
}

// Validasi input
if ($kode_pesanan === '' || $metode === '' || $nama_pengirim === '') {
    kembali($kode_pesanan, "Semua data pembayaran wajib diisi.");
}

// Validasi metode pembayaran
$metode_valid = [
    'Transfer BCA',
    'Transfer BRI',
    'Transfer Mandiri',
    'DANA / OVO / GoPay'
];

if (!in_array($metode, $metode_valid, true)) {
    kembali($kode_pesanan, "Metode pembayaran tidak valid.");
}

// Validasi nama pengirim
if (strlen($nama_pengirim) > 100) {
    kembali($kode_pesanan, "Nama pengirim maksimal 100 karakter.");
}

// Validasi file
if (
    !isset($_FILES['bukti_transfer']) ||
    $_FILES['bukti_transfer']['error'] !== UPLOAD_ERR_OK
) {
    kembali($kode_pesanan, "File bukti pembayaran gagal diunggah.");
}

$file = $_FILES['bukti_transfer'];

// Batas ukuran file 3 MB
if ($file['size'] > 3 * 1024 * 1024) {
    kembali($kode_pesanan, "Ukuran bukti pembayaran maksimal 3 MB.");
}

// Memeriksa MIME file
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$mime_valid = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($mime_valid[$mime])) {
    kembali($kode_pesanan, "Bukti pembayaran harus berupa JPG, PNG, atau WEBP.");
}

// Memastikan file benar-benar gambar
if (getimagesize($file['tmp_name']) === false) {
    kembali($kode_pesanan, "File yang diunggah bukan gambar yang valid.");
}

$ekstensi = $mime_valid[$mime];

// Menentukan folder penyimpanan bukti
$dir_bukti = __DIR__ . '/../assets/images/bukti/';

// Membuat folder jika belum tersedia
if (!is_dir($dir_bukti)) {
    if (!mkdir($dir_bukti, 0755, true)) {
        kembali($kode_pesanan, "Folder bukti pembayaran gagal dibuat.");
    }
}

// Membuat nama file unik
$nama_bukti = 'bukti_' . bin2hex(random_bytes(16)) . '.' . $ekstensi;
$path_bukti = $dir_bukti . $nama_bukti;

// Memulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Memeriksa pesanan dan mengunci data selama transaksi
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_pesanan, status_pesanan
         FROM pesanan
         WHERE kode_pesanan = ?
         LIMIT 1
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "s", $kode_pesanan);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pesanan = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$pesanan) {
        throw new Exception("Kode pesanan tidak ditemukan.");
    }

    $id_pesanan = (int)$pesanan['id_pesanan'];
    $status_pesanan = strtolower(trim($pesanan['status_pesanan']));

    // Memastikan pesanan belum masuk tahap pembayaran
    if ($status_pesanan !== 'menunggu pembayaran') {
        throw new Exception(
            "Pesanan tidak dapat dibayar karena statusnya bukan menunggu pembayaran."
        );
    }

    // Memeriksa apakah pembayaran sudah pernah dicatat
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_pembayaran
         FROM pembayaran
         WHERE id_pesanan = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_pesanan);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pembayaran_lama = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($pembayaran_lama) {
        throw new Exception("Pesanan ini sudah memiliki data pembayaran.");
    }

    // Memindahkan file bukti ke folder penyimpanan
    if (!move_uploaded_file($file['tmp_name'], $path_bukti)) {
        throw new Exception("Gagal menyimpan file bukti pembayaran.");
    }

    // Menyimpan data pembayaran
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pembayaran (
            id_pesanan,
            metode_pembayaran,
            nama_pengirim,
            bukti_pembayaran,
            tanggal_pembayaran,
            status_pembayaran
        ) VALUES (?, ?, ?, ?, NOW(), 'menunggu verifikasi')"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "isss",
        $id_pesanan,
        $metode,
        $nama_pengirim,
        $nama_bukti
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Mengubah status pesanan
    $stmt = mysqli_prepare(
        $conn,
        "UPDATE pesanan
         SET status_pesanan = 'menunggu verifikasi'
         WHERE id_pesanan = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_pesanan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Menyelesaikan transaksi
    mysqli_commit($conn);

    // Mengarahkan pelanggan setelah pembayaran berhasil dikirim
    header(
        "Location: ../pages/pembayaran.php?kode=" .
        urlencode($kode_pesanan) .
        "&pesan=" . urlencode("Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.")
    );
    exit;

} catch (Throwable $e) {

    // Membatalkan transaksi jika terjadi kegagalan
    mysqli_rollback($conn);

    // Menghapus file jika sudah terlanjur dipindahkan
    if (file_exists($path_bukti)) {
        unlink($path_bukti);
    }

    kembali($kode_pesanan, $e->getMessage());
}
?>
