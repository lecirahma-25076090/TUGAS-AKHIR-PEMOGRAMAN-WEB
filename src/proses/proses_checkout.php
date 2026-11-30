
<?php
session_start();
require_once "../config/koneksi.php";

// Memastikan permintaan berasal dari form checkout
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/keranjang.php");
    exit;
}

// Memastikan keranjang tersedia
if (empty($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    header("Location: ../pages/keranjang.php");
    exit;
}

// Mengambil data pelanggan dari form
$nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat_pengiriman = trim($_POST['alamat_pengiriman'] ?? '');
$tanggal_kirim = trim($_POST['tanggal_kirim'] ?? '');
$catatan_kartu = trim($_POST['catatan_kartu'] ?? '');

// Validasi data checkout
if (
    $nama_pelanggan === '' ||
    $no_hp === '' ||
    $alamat_pengiriman === '' ||
    $tanggal_kirim === ''
) {
    die("Data checkout belum lengkap.");
}

// Validasi tanggal pengiriman
$tanggal = DateTime::createFromFormat('Y-m-d', $tanggal_kirim);

if (
    !$tanggal ||
    $tanggal->format('Y-m-d') !== $tanggal_kirim ||
    $tanggal_kirim < date('Y-m-d')
) {
    die("Tanggal pengiriman tidak valid.");
}

// Mengambil keranjang dari session
$keranjang = $_SESSION['keranjang'];
$items = [];
$total_harga = 0;

// Memulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Memeriksa produk, harga dan stok dari database
    foreach ($keranjang as $id_produk => $item) {

        $id_produk = (int)$id_produk;
        $jumlah = (int)($item['jumlah'] ?? 0);

        if ($id_produk <= 0 || $jumlah <= 0) {
            throw new Exception("Data produk dalam keranjang tidak valid.");
        }

        // Mengunci data produk selama transaksi
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_produk, nama_produk, harga, stok
             FROM produk
             WHERE id_produk = ?
             FOR UPDATE"
        );

        mysqli_stmt_bind_param($stmt, "i", $id_produk);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $produk = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$produk) {
            throw new Exception("Produk tidak ditemukan.");
        }

        if ($jumlah > (int)$produk['stok']) {
            throw new Exception(
                "Stok produk " . $produk['nama_produk'] . " tidak mencukupi."
            );
        }

        $subtotal = (int)$produk['harga'] * $jumlah;
        $total_harga += $subtotal;

        $items[] = [
            'id_produk' => (int)$produk['id_produk'],
            'jumlah' => $jumlah,
            'harga' => (int)$produk['harga'],
            'subtotal' => $subtotal
        ];
    }

    // Memastikan keranjang memiliki produk
    if (empty($items)) {
        throw new Exception("Keranjang tidak memiliki produk.");
    }

    // Menyimpan data pelanggan
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pelanggan (nama_pelanggan, no_whatsapp)
         VALUES (?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $nama_pelanggan,
        $no_hp
    );

    mysqli_stmt_execute($stmt);

    $id_pelanggan = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    // Membuat kode pesanan
    $kode_pesanan = 'BKT-' . date('ymd') . '-' .
                    strtoupper(bin2hex(random_bytes(2)));

    // Menyimpan data pesanan
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pesanan (
            id_pelanggan,
            kode_pesanan,
            tanggal_pengiriman,
            alamat_pengiriman,
            catatan_kartu,
            total_harga,
            status_pesanan
        ) VALUES (?, ?, ?, ?, ?, ?, 'menunggu pembayaran')"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "issssi",
        $id_pelanggan,
        $kode_pesanan,
        $tanggal_kirim,
        $alamat_pengiriman,
        $catatan_kartu,
        $total_harga
    );

    mysqli_stmt_execute($stmt);

    $id_pesanan = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    // Menyimpan detail setiap produk pesanan
    foreach ($items as $item) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO detail_pesanan (
                id_pesanan,
                id_produk,
                jumlah,
                harga_saat_pesan,
                subtotal
            ) VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iiiii",
            $id_pesanan,
            $item['id_produk'],
            $item['jumlah'],
            $item['harga'],
            $item['subtotal']
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Mengurangi stok produk
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE produk
             SET stok = stok - ?
             WHERE id_produk = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $item['jumlah'],
            $item['id_produk']
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Menyelesaikan transaksi database
    mysqli_commit($conn);

    // Mengosongkan keranjang setelah berhasil
    unset($_SESSION['keranjang']);

    // Mengarahkan ke halaman konfirmasi
    header(
        "Location: ../pages/konfirmasi.php?kode=" .
        urlencode($kode_pesanan)
    );
    exit;

} catch (Throwable $e) {

    // Membatalkan transaksi jika terjadi kegagalan
    mysqli_rollback($conn);

    die("Checkout gagal: " . htmlspecialchars($e->getMessage()));
}
?>
