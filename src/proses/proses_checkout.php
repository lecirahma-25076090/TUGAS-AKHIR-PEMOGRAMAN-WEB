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

function ekstrakIdDanUkuranCheckout($raw_key, $item)
{
    $key_str = (string) $raw_key;
    $id_produk = is_array($item) ? (int) ($item['id_produk'] ?? 0) : (int) $key_str;
    $ukuran = is_array($item) ? strtolower(trim((string) ($item['ukuran'] ?? ''))) : '';

    if ($ukuran === '' && strpos($key_str, '_') !== false) {
        $parts = explode('_', $key_str, 2);
        if ($id_produk <= 0) {
            $id_produk = (int) $parts[0];
        }
        $ukuran = strtolower(trim($parts[1] ?? 'kecil'));
    }

    if (!in_array($ukuran, ['kecil', 'menengah', 'besar'], true)) {
        $ukuran = 'kecil';
    }

    return [$id_produk, $ukuran];
}

function hitungHargaProsesUkuran($harga_dasar, $ukuran)
{
    $multipliers = [
        'kecil'    => 1.0,
        'menengah' => 1.3,
        'besar'    => 1.6,
    ];
    $mult = $multipliers[$ukuran] ?? 1.0;
    return (int)(round(((float)$harga_dasar * $mult) / 5000) * 5000);
}

// Mengambil keranjang dari session
$keranjang = $_SESSION['keranjang'];
$items = [];
$total_harga = 0;

// Memulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Memeriksa produk, harga dan stok dari database
    foreach ($keranjang as $raw_key => $item) {

        [$id_produk, $ukuran] = ekstrakIdDanUkuranCheckout($raw_key, $item);
        $jumlah = is_array($item) ? (int)($item['jumlah'] ?? 0) : (int)$item;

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

        $harga_satuan = hitungHargaProsesUkuran($produk['harga'], $ukuran);
        $subtotal = $harga_satuan * $jumlah;
        $total_harga += $subtotal;

        $items[] = [
            'id_produk' => (int)$produk['id_produk'],
            'nama_produk' => $produk['nama_produk'],
            'ukuran' => $ukuran,
            'jumlah' => $jumlah,
            'harga' => $harga_satuan,
            'subtotal' => $subtotal
        ];
    }

    // Memastikan keranjang memiliki produk
    if (empty($items)) {
        throw new Exception("Keranjang tidak memiliki produk.");
    }

    $ringkasan_ukuran = [];
    foreach ($items as $it) {
        $ringkasan_ukuran[] = $it['nama_produk'] . ' (' . ucfirst($it['ukuran']) . ' x' . $it['jumlah'] . ')';
    }
    $info_ukuran_teks = 'Ukuran: ' . implode(', ', $ringkasan_ukuran);
    $catatan_simpan = ($catatan_kartu !== '')
        ? ($catatan_kartu . ' | ' . $info_ukuran_teks)
        : $info_ukuran_teks;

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
        $catatan_simpan,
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