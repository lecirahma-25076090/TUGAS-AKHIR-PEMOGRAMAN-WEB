
<?php
require_once __DIR__ . '/../config/koneksi.php';

date_default_timezone_set('Asia/Jakarta');

// Pastikan proses dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/katalog.php");
    exit;
}

// Ambil data dari form
$kode_custom = isset($_POST['kode_custom'])
    ? trim($_POST['kode_custom'])
    : '';

$tanggal_pengiriman = isset($_POST['tanggal_pengiriman'])
    ? trim($_POST['tanggal_pengiriman'])
    : '';

$alamat_pengiriman = isset($_POST['alamat_pengiriman'])
    ? trim($_POST['alamat_pengiriman'])
    : '';

$catatan_kartu = isset($_POST['catatan_kartu'])
    ? trim($_POST['catatan_kartu'])
    : null;

// Validasi input
if (
    $kode_custom === '' ||
    $tanggal_pengiriman === '' ||
    $alamat_pengiriman === ''
) {
    die("Semua data pengiriman wajib diisi.");
}

// Validasi format tanggal
$tanggal = DateTime::createFromFormat('Y-m-d', $tanggal_pengiriman);

if (
    !$tanggal ||
    $tanggal->format('Y-m-d') !== $tanggal_pengiriman ||
    $tanggal_pengiriman < date('Y-m-d')
) {
    die("Tanggal pengiriman tidak valid.");
}

// Validasi panjang alamat dan catatan
if (strlen($alamat_pengiriman) > 2000) {
    die("Alamat pengiriman terlalu panjang.");
}

if (strlen($catatan_kartu) > 1000) {
    die("Catatan kartu terlalu panjang.");
}

try {

    mysqli_begin_transaction($conn);

    // Ambil data Custom Bouquet dan kunci selama transaksi
    $stmt = mysqli_prepare(
        $conn,
        "SELECT *
         FROM custom_bouquet
         WHERE kode_custom = ?
         LIMIT 1
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "s", $kode_custom);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $custom = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$custom) {
        throw new Exception("Data Custom Bouquet tidak ditemukan.");
    }

    // Pastikan pelanggan sudah menerima penawaran
    if ($custom['status_custom'] !== 'diterima') {
        throw new Exception(
            "Penawaran Custom Bouquet belum diterima."
        );
    }

    // Cegah pesanan dibuat lebih dari satu kali
    if (!empty($custom['id_pesanan'])) {
        throw new Exception(
            "Custom Bouquet ini sudah menjadi pesanan."
        );
    }

    $harga = (float)$custom['harga_penawaran'];

    if ($harga <= 0) {
        throw new Exception("Harga penawaran tidak valid.");
    }

    // 1. Simpan data pelanggan
    $nama_pelanggan = $custom['nama_pelanggan'];
    $no_whatsapp = $custom['no_whatsapp'];
    $email = $custom['email'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pelanggan
         (nama_pelanggan, no_whatsapp, email)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $nama_pelanggan,
        $no_whatsapp,
        $email
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan data pelanggan.");
    }

    $id_pelanggan = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // 2. Buat kode pesanan
    $kode_pesanan = 'BKT-' . date('ymd') . '-' .
                    strtoupper(bin2hex(random_bytes(2)));

    // 3. Simpan pesanan utama
    $status_pesanan = 'menunggu pembayaran';

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pesanan
         (
            id_pelanggan,
            kode_pesanan,
            tanggal_pengiriman,
            alamat_pengiriman,
            catatan_kartu,
            total_harga,
            status_pesanan
         )
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "issssds",
        $id_pelanggan,
        $kode_pesanan,
        $tanggal_pengiriman,
        $alamat_pengiriman,
        $catatan_kartu,
        $harga,
        $status_pesanan
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal membuat pesanan.");
    }

    $id_pesanan = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // 4. Simpan detail Custom Bouquet
    // id_produk dibuat NULL karena bukan produk katalog
    $jumlah = 1;
    $subtotal = $harga;
    $id_custom = (int)$custom['id_custom'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO detail_pesanan
         (
            id_pesanan,
            id_produk,
            id_custom,
            jumlah,
            harga_saat_pesan,
            subtotal
         )
         VALUES (?, NULL, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iiidd",
        $id_pesanan,
        $id_custom,
        $jumlah,
        $harga,
        $subtotal
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan detail pesanan.");
    }

    mysqli_stmt_close($stmt);

    // 5. Hubungkan Custom Bouquet dengan pesanan resmi
    $stmt = mysqli_prepare(
        $conn,
        "UPDATE custom_bouquet
         SET id_pesanan = ?
         WHERE id_custom = ?
           AND id_pesanan IS NULL"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $id_pesanan,
        $id_custom
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menghubungkan data Custom Bouquet.");
    }

    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        throw new Exception(
            "Pengajuan sudah terhubung dengan pesanan lain."
        );
    }

    mysqli_stmt_close($stmt);

    // Semua proses berhasil
    mysqli_commit($conn);

    // Arahkan pelanggan ke halaman pembayaran yang sudah tersedia
    header(
        "Location: ../pages/pembayaran.php?kode=" .
        urlencode($kode_pesanan)
    );
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    die(
        "Checkout Custom Bouquet gagal: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
    );
}
