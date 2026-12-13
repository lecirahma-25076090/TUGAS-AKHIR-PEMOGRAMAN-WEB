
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

$metode_pengiriman = isset($_POST['metode_pengiriman'])
    ? trim($_POST['metode_pengiriman'])
    : '';

$alamat_pengiriman = isset($_POST['alamat_pengiriman'])
    ? trim($_POST['alamat_pengiriman'])
    : '';

$id_zona = isset($_POST['id_zona'])
    ? (int)$_POST['id_zona']
    : 0;

$catatan_kartu = isset($_POST['catatan_kartu'])
    ? trim($_POST['catatan_kartu'])
    : null;

// Validasi data wajib
if (
    $kode_custom === '' ||
    $tanggal_pengiriman === '' ||
    $metode_pengiriman === ''
) {
    die("Data checkout belum lengkap.");
}

// Validasi metode pengiriman
if (!in_array($metode_pengiriman, ['ambil_sendiri', 'diantar'], true)) {
    die("Metode pengiriman tidak valid.");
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

if ($catatan_kartu !== null && strlen($catatan_kartu) > 1000) {
    die("Catatan kartu terlalu panjang.");
}

// Siapkan data ongkir berdasarkan metode pengiriman
$nama_zona_pengiriman = null;
$ongkir = 0;
$status_validasi_ongkir = 'tidak diperlukan';
$status_persetujuan_ongkir = 'tidak diperlukan';

// Jika pelanggan memilih ambil sendiri
if ($metode_pengiriman === 'ambil_sendiri') {

    $alamat_pengiriman = '';
    $id_zona = 0;

} else {

    // Jika pelanggan memilih diantar
    if ($alamat_pengiriman === '' || $id_zona <= 0) {
        die("Alamat dan zona pengiriman wajib dipilih.");
    }

    $status_validasi_ongkir = 'menunggu validasi';
    $status_persetujuan_ongkir = 'belum diperlukan';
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

    // Ambil biaya dan nama zona langsung dari database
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

        mysqli_stmt_bind_param($stmt, "i", $id_zona);
        mysqli_stmt_execute($stmt);

        $result_zona = mysqli_stmt_get_result($stmt);
        $zona = mysqli_fetch_assoc($result_zona);

        mysqli_stmt_close($stmt);

        if (!$zona) {
            throw new Exception(
                "Zona pengiriman tidak ditemukan atau sudah tidak aktif. Silakan pilih zona lain."
            );
        }

        $id_zona = (int)$zona['id_zona'];
        $nama_zona_pengiriman = $zona['nama_zona'];
        $ongkir = (float)$zona['biaya_ongkir'];

        if ($ongkir < 0) {
            throw new Exception("Biaya ongkir tidak valid.");
        }
    }

    // Hitung total harga termasuk ongkir
    $total_harga = $harga + $ongkir;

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
            status_pesanan,
            metode_pengiriman,
            id_zona,
            nama_zona_pengiriman,
            ongkir,
            status_validasi_ongkir,
            status_persetujuan_ongkir
         )
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    // Untuk ambil sendiri, id_zona dan nama_zona_pengiriman disimpan NULL
    $id_zona_simpan = $metode_pengiriman === 'diantar'
        ? $id_zona
        : null;

    mysqli_stmt_bind_param(
        $stmt,
        "issssdssisdss",
        $id_pelanggan,
        $kode_pesanan,
        $tanggal_pengiriman,
        $alamat_pengiriman,
        $catatan_kartu,
        $total_harga,
        $status_pesanan,
        $metode_pengiriman,
        $id_zona_simpan,
        $nama_zona_pengiriman,
        $ongkir,
        $status_validasi_ongkir,
        $status_persetujuan_ongkir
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

    // Arahkan pelanggan ke halaman konfirmasi pesanan
    header(
        "Location: ../pages/konfirmasi.php?kode=" .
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
