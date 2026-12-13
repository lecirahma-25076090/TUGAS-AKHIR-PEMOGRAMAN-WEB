
<?php
session_start();

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/../config/koneksi.php';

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

// Mengambil metode pengiriman dan zona ongkir
$metode_pengiriman = trim($_POST['metode_pengiriman'] ?? '');
$id_zona_input = trim((string) ($_POST['id_zona'] ?? ''));

// Validasi data checkout
if (
    $nama_pelanggan === '' ||
    $no_hp === '' ||
    $tanggal_kirim === ''
) {
    die("Data checkout belum lengkap.");
}

// Validasi metode pengiriman
if (!in_array($metode_pengiriman, ['ambil_sendiri', 'diantar'], true)) {
    die("Metode pengiriman tidak valid.");
}

// Validasi tanggal pengiriman
$tanggal = DateTime::createFromFormat('!Y-m-d', $tanggal_kirim);

if (
    !$tanggal ||
    $tanggal->format('Y-m-d') !== $tanggal_kirim ||
    $tanggal_kirim < date('Y-m-d')
) {
    die("Tanggal pengiriman tidak valid.");
}

// Nilai awal ongkir
$ongkir = 0;
$nama_zona_pengiriman = null;
$status_validasi_ongkir = 'tidak diperlukan';
$status_persetujuan_ongkir = 'tidak diperlukan';
$id_zona = null;

// Validasi berdasarkan metode pengiriman
if ($metode_pengiriman === 'ambil_sendiri') {

    // Ambil sendiri tidak membutuhkan alamat dan ongkir
    $alamat_pengiriman = '';
    $id_zona = null;

} elseif ($metode_pengiriman === 'diantar') {

    // Pengiriman diantar wajib memiliki alamat dan zona
    if ($alamat_pengiriman === '') {
        die("Alamat pengiriman wajib diisi.");
    }

    // Pastikan ID zona berupa angka yang valid
    if (
        $id_zona_input === '' ||
        !ctype_digit($id_zona_input) ||
        (int) $id_zona_input <= 0
    ) {
        die("Silakan pilih zona pengiriman yang valid.");
    }

    $id_zona = (int) $id_zona_input;

    // Pesanan diantar harus menunggu pemeriksaan admin
    $status_validasi_ongkir = 'menunggu validasi';
    $status_persetujuan_ongkir = 'belum diperlukan';
}

// Fungsi untuk mengekstrak ID produk dan ukuran dari keranjang
function ekstrakIdDanUkuranCheckout($raw_key, $item)
{
    $key_str = (string) $raw_key;

    $id_produk = is_array($item)
        ? (int) ($item['id_produk'] ?? 0)
        : (int) $key_str;

    $ukuran = is_array($item)
        ? strtolower(trim((string) ($item['ukuran'] ?? '')))
        : '';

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

// Fungsi menghitung harga berdasarkan ukuran
function hitungHargaProsesUkuran($harga_dasar, $ukuran)
{
    $multipliers = [
        'kecil'    => 1.0,
        'menengah' => 1.3,
        'besar'    => 1.6,
    ];

    $mult = $multipliers[$ukuran] ?? 1.0;

    return (int) (round(((float) $harga_dasar * $mult) / 5000) * 5000);
}

// Mengambil keranjang dari session
$keranjang = $_SESSION['keranjang'];
$items = [];
$total_harga = 0;

// Memulai transaksi database
mysqli_begin_transaction($conn);

try {

    // Memeriksa zona dan biaya ongkir langsung dari database
    if ($metode_pengiriman === 'diantar') {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_zona, nama_zona, biaya_ongkir
             FROM zona_ongkir
             WHERE id_zona = ?
               AND status_zona = 'aktif'
             LIMIT 1
             FOR UPDATE"
        );

        if (!$stmt) {
            throw new Exception("Gagal menyiapkan pemeriksaan zona pengiriman.");
        }

        mysqli_stmt_bind_param($stmt, "i", $id_zona);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal memeriksa zona pengiriman.");
        }

        $result_zona = mysqli_stmt_get_result($stmt);
        $zona = mysqli_fetch_assoc($result_zona);

        mysqli_stmt_close($stmt);

        if (!$zona) {
            throw new Exception(
                "Zona pengiriman tidak ditemukan atau sudah tidak aktif. Silakan pilih zona lain."
            );
        }

        // Mengambil tarif dan nama zona dari database
        $ongkir = (float) $zona['biaya_ongkir'];
        $nama_zona_pengiriman = $zona['nama_zona'];

        if ($ongkir < 0) {
            throw new Exception("Biaya pengiriman tidak valid.");
        }
    }

    // Memeriksa produk, harga dan stok dari database
    foreach ($keranjang as $raw_key => $item) {

        [$id_produk, $ukuran] = ekstrakIdDanUkuranCheckout($raw_key, $item);

        $jumlah = is_array($item)
            ? (int) ($item['jumlah'] ?? 0)
            : (int) $item;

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

        if (!$stmt) {
            throw new Exception("Gagal menyiapkan pemeriksaan produk.");
        }

        mysqli_stmt_bind_param($stmt, "i", $id_produk);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal mengambil data produk.");
        }

        $result = mysqli_stmt_get_result($stmt);
        $produk = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$produk) {
            throw new Exception("Produk tidak ditemukan.");
        }

        if ($jumlah > (int) $produk['stok']) {
            throw new Exception(
                "Stok produk " . $produk['nama_produk'] . " tidak mencukupi."
            );
        }

        $harga_satuan = hitungHargaProsesUkuran($produk['harga'], $ukuran);
        $subtotal = $harga_satuan * $jumlah;
        $total_harga += $subtotal;

        $items[] = [
            'id_produk' => (int) $produk['id_produk'],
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

    // Menambahkan ongkir ke total pesanan
    $total_harga += $ongkir;

    // Membuat ringkasan ukuran produk
    $ringkasan_ukuran = [];

    foreach ($items as $it) {
        $ringkasan_ukuran[] =
            $it['nama_produk'] .
            ' (' . ucfirst($it['ukuran']) . ' x' . $it['jumlah'] . ')';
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

    if (!$stmt) {
        throw new Exception("Gagal menyiapkan penyimpanan pelanggan.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $nama_pelanggan,
        $no_hp
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan data pelanggan.");
    }

    $id_pelanggan = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    // Membuat kode pesanan
    $kode_pesanan = 'BKT-' . date('ymd') . '-' .
                    strtoupper(bin2hex(random_bytes(2)));

    // Menyimpan data pesanan beserta informasi pengiriman
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO pesanan (
            id_pelanggan,
            kode_pesanan,
            tanggal_pengiriman,
            alamat_pengiriman,
            catatan_kartu,
            total_harga,
            status_pesanan,
            metode_pengiriman,
            id_zona,
            nama_zona_pengiriman,
            ongkir,
            status_validasi_ongkir,
            status_persetujuan_ongkir
        ) VALUES (?, ?, ?, ?, ?, ?, 'menunggu pembayaran', ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        throw new Exception("Gagal menyiapkan penyimpanan pesanan.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "issssdsiidss",
        $id_pelanggan,
        $kode_pesanan,
        $tanggal_kirim,
        $alamat_pengiriman,
        $catatan_simpan,
        $total_harga,
        $metode_pengiriman,
        $id_zona,
        $nama_zona_pengiriman,
        $ongkir,
        $status_validasi_ongkir,
        $status_persetujuan_ongkir
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan pesanan.");
    }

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

        if (!$stmt) {
            throw new Exception("Gagal menyiapkan detail pesanan.");
        }

        mysqli_stmt_bind_param(
            $stmt,
            "iiiii",
            $id_pesanan,
            $item['id_produk'],
            $item['jumlah'],
            $item['harga'],
            $item['subtotal']
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal menyimpan detail pesanan.");
        }

        mysqli_stmt_close($stmt);

        // Mengurangi stok produk
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE produk
             SET stok = stok - ?
             WHERE id_produk = ?"
        );

        if (!$stmt) {
            throw new Exception("Gagal menyiapkan pembaruan stok produk.");
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $item['jumlah'],
            $item['id_produk']
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal memperbarui stok produk.");
        }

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

    die(
        "Checkout gagal: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
    );
}
?>
