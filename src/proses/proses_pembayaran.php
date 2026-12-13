```php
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

// Fungsi untuk kembali ke halaman pembayaran jika terjadi kesalahan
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

// Validasi file bukti pembayaran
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

// Menyiapkan variabel bukti lama
$bukti_lama = null;

// Memulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Memeriksa pesanan dan mengunci data selama transaksi.
    // Data Zona Ongkir ikut diambil untuk memastikan pembayaran
    // hanya dapat dilakukan setelah persyaratan pengiriman terpenuhi.

    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            id_pesanan,
            status_pesanan,
            metode_pengiriman,
            status_validasi_ongkir,
            status_persetujuan_ongkir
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

    $id_pesanan = (int) $pesanan['id_pesanan'];
    $status_pesanan = strtolower(trim($pesanan['status_pesanan']));

    // Memastikan pesanan masih menunggu pembayaran
    if ($status_pesanan !== 'menunggu pembayaran') {
        throw new Exception(
            "Pesanan tidak dapat dibayar karena statusnya bukan menunggu pembayaran."
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi Zona Ongkir Sebelum Pembayaran
    |--------------------------------------------------------------------------
    |
    | Ambil sendiri:
    | Tidak memerlukan validasi alamat maupun persetujuan ongkir.
    |
    | Diantar:
    | Harus sudah divalidasi admin dan biaya ongkir harus sudah
    | disetujui pelanggan jika sebelumnya terjadi perubahan biaya.
    |
    */

    $metode_pengiriman = trim(
        $pesanan['metode_pengiriman'] ?? ''
    );

    $status_validasi_ongkir = trim(
        $pesanan['status_validasi_ongkir'] ?? ''
    );

    $status_persetujuan_ongkir = trim(
        $pesanan['status_persetujuan_ongkir'] ?? ''
    );

    if ($metode_pengiriman === 'ambil_sendiri') {

        // Pengambilan sendiri tidak membutuhkan validasi ongkir.
        $boleh_bayar = true;

    } elseif ($metode_pengiriman === 'diantar') {

        $boleh_bayar = (
            $status_validasi_ongkir === 'disetujui' &&
            in_array(
                $status_persetujuan_ongkir,
                ['tidak diperlukan', 'disetujui'],
                true
            )
        );

    } else {

        $boleh_bayar = false;
    }

    if (!$boleh_bayar) {

        if ($metode_pengiriman === 'diantar') {

            if ($status_validasi_ongkir !== 'disetujui') {

                throw new Exception(
                    "Pembayaran belum dapat dilakukan karena alamat dan zona pengiriman masih menunggu validasi admin."
                );

            } else {

                throw new Exception(
                    "Pembayaran belum dapat dilakukan karena biaya pengiriman masih menunggu persetujuan pelanggan."
                );
            }

        } else {

            throw new Exception(
                "Metode pengiriman belum ditentukan atau tidak valid. Silakan hubungi admin."
            );
        }
    }

    // Memeriksa apakah pembayaran sudah pernah dicatat
    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            id_pembayaran,
            status_pembayaran,
            bukti_pembayaran
         FROM pembayaran
         WHERE id_pesanan = ?
         LIMIT 1
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_pesanan);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pembayaran_lama = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    // Jika pembayaran sudah ada, hanya izinkan upload ulang
    // ketika status pembayaran sebelumnya tidak valid
    if ($pembayaran_lama) {

        $status_pembayaran_lama = strtolower(
            trim($pembayaran_lama['status_pembayaran'])
        );

        if ($status_pembayaran_lama !== 'tidak valid') {
            throw new Exception(
                "Pembayaran sudah dikirim dan tidak dapat diunggah ulang."
            );
        }

        $bukti_lama = $pembayaran_lama['bukti_pembayaran'];
    }

    // Memindahkan file bukti baru ke folder penyimpanan
    if (!move_uploaded_file($file['tmp_name'], $path_bukti)) {
        throw new Exception("Gagal menyimpan file bukti pembayaran.");
    }

    // Menyimpan pembayaran baru atau memperbarui pembayaran lama
    if ($pembayaran_lama) {

        // Memperbarui data pembayaran yang sebelumnya ditolak
        $id_pembayaran = (int) $pembayaran_lama['id_pembayaran'];

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE pembayaran
             SET metode_pembayaran = ?,
                 nama_pengirim = ?,
                 bukti_pembayaran = ?,
                 tanggal_pembayaran = NOW(),
                 status_pembayaran = 'menunggu verifikasi'
             WHERE id_pembayaran = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $metode,
            $nama_pengirim,
            $nama_bukti,
            $id_pembayaran
        );

    } else {

        // Menyimpan pembayaran pertama kali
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
    }

    // Menjalankan INSERT atau UPDATE pembayaran
    mysqli_stmt_execute($stmt);

    // Memastikan pembayaran lama berhasil diperbarui
    if (
        $pembayaran_lama &&
        mysqli_stmt_affected_rows($stmt) < 1
    ) {
        throw new Exception("Data pembayaran gagal diperbarui.");
    }

    mysqli_stmt_close($stmt);

    // Mengubah status pesanan menjadi menunggu verifikasi
    $stmt = mysqli_prepare(
        $conn,
        "UPDATE pesanan
         SET status_pesanan = 'menunggu verifikasi'
         WHERE id_pesanan = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_pesanan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Menyelesaikan transaksi database
    mysqli_commit($conn);

    // Menghapus bukti lama setelah transaksi berhasil
    if ($bukti_lama) {

        $path_bukti_lama = $dir_bukti . basename($bukti_lama);

        if (is_file($path_bukti_lama)) {
            unlink($path_bukti_lama);
        }
    }

    // Mengarahkan pelanggan setelah pembayaran berhasil dikirim
    header(
        "Location: ../pages/pembayaran.php?kode=" .
        urlencode($kode_pesanan) .
        "&pesan=" . urlencode(
            "Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin."
        )
    );
    exit;

} catch (Throwable $e) {

    // Membatalkan transaksi jika terjadi kegagalan
    mysqli_rollback($conn);

    // Menghapus file baru jika sudah terlanjur dipindahkan
    if (file_exists($path_bukti)) {
        unlink($path_bukti);
    }

    kembali($kode_pesanan, $e->getMessage());
}
