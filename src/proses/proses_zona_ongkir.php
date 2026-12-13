
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Memastikan hanya admin yang sudah login dapat mengakses proses ini
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin/login.php");
    exit;
}

// Semua proses harus menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/zona_ongkir.php");
    exit;
}

// Fungsi untuk kembali ke halaman zona ongkir
function kembaliZonaOngkir($pesan)
{
    header("Location: ../admin/zona_ongkir.php?pesan=" . urlencode($pesan));
    exit;
}

// Memeriksa apakah rentang jarak bertabrakan dengan zona aktif lainnya
function cekBentrokZona($conn, $jarak_min, $jarak_max, $id_zona = 0)
{
    $sql = "SELECT id_zona
            FROM zona_ongkir
            WHERE status_zona = 'aktif'
            AND jarak_min < ?
            AND jarak_max > ?
            AND id_zona != ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return true;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ddi",
        $jarak_max,
        $jarak_min,
        $id_zona
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $bentrok = mysqli_num_rows($hasil) > 0;

    mysqli_stmt_close($stmt);

    return $bentrok;
}

// Mengambil jenis aksi
$aksi = $_POST['aksi'] ?? '';

/*
|--------------------------------------------------------------------------
| 1. MENAMBAHKAN ZONA ONGKIR
|--------------------------------------------------------------------------
*/

if ($aksi === 'tambah') {

    $nama_zona = trim($_POST['nama_zona'] ?? '');
    $jarak_min = $_POST['jarak_min'] ?? '';
    $jarak_max = $_POST['jarak_max'] ?? '';
    $biaya_ongkir = $_POST['biaya_ongkir'] ?? '';

    // Validasi input kosong
    if (
        $nama_zona === '' ||
        !is_numeric($jarak_min) ||
        !is_numeric($jarak_max) ||
        !is_numeric($biaya_ongkir)
    ) {
        kembaliZonaOngkir('data_tidak_valid');
    }

    $jarak_min = (float) $jarak_min;
    $jarak_max = (float) $jarak_max;
    $biaya_ongkir = (float) $biaya_ongkir;

    // Validasi nilai jarak dan biaya
    if (
        $jarak_min < 0 ||
        $jarak_max <= $jarak_min ||
        $biaya_ongkir < 0 ||
        strlen($nama_zona) > 100
    ) {
        kembaliZonaOngkir('data_tidak_valid');
    }

    // Memastikan zona baru tidak bertabrakan dengan zona aktif
    if (cekBentrokZona($conn, $jarak_min, $jarak_max)) {
        kembaliZonaOngkir('zona_bentrok');
    }

    $sql = "INSERT INTO zona_ongkir
            (nama_zona, jarak_min, jarak_max, biaya_ongkir, status_zona)
            VALUES (?, ?, ?, ?, 'aktif')";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        kembaliZonaOngkir('gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sddd",
        $nama_zona,
        $jarak_min,
        $jarak_max,
        $biaya_ongkir
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        kembaliZonaOngkir('tambah_berhasil');
    }

    mysqli_stmt_close($stmt);
    kembaliZonaOngkir('gagal');
}

/*
|--------------------------------------------------------------------------
| 2. MENGUBAH DATA ZONA ONGKIR
|--------------------------------------------------------------------------
*/

elseif ($aksi === 'ubah') {

    $id_zona = (int) ($_POST['id_zona'] ?? 0);
    $nama_zona = trim($_POST['nama_zona'] ?? '');
    $jarak_min = $_POST['jarak_min'] ?? '';
    $jarak_max = $_POST['jarak_max'] ?? '';
    $biaya_ongkir = $_POST['biaya_ongkir'] ?? '';

    if (
        $id_zona <= 0 ||
        $nama_zona === '' ||
        !is_numeric($jarak_min) ||
        !is_numeric($jarak_max) ||
        !is_numeric($biaya_ongkir)
    ) {
        kembaliZonaOngkir('data_tidak_valid');
    }

    $jarak_min = (float) $jarak_min;
    $jarak_max = (float) $jarak_max;
    $biaya_ongkir = (float) $biaya_ongkir;

    if (
        $jarak_min < 0 ||
        $jarak_max <= $jarak_min ||
        $biaya_ongkir < 0 ||
        strlen($nama_zona) > 100
    ) {
        kembaliZonaOngkir('data_tidak_valid');
    }

    // Mengambil status zona yang sedang diedit
    $stmt = mysqli_prepare(
        $conn,
        "SELECT status_zona FROM zona_ongkir WHERE id_zona = ?"
    );

    if (!$stmt) {
        kembaliZonaOngkir('gagal');
    }

    mysqli_stmt_bind_param($stmt, "i", $id_zona);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $zona = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if (!$zona) {
        kembaliZonaOngkir('zona_tidak_ditemukan');
    }

    // Hanya zona aktif yang perlu diperiksa bentrok
    if (
        $zona['status_zona'] === 'aktif' &&
        cekBentrokZona($conn, $jarak_min, $jarak_max, $id_zona)
    ) {
        kembaliZonaOngkir('zona_bentrok');
    }

    $sql = "UPDATE zona_ongkir
            SET nama_zona = ?,
                jarak_min = ?,
                jarak_max = ?,
                biaya_ongkir = ?
            WHERE id_zona = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        kembaliZonaOngkir('gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sdddi",
        $nama_zona,
        $jarak_min,
        $jarak_max,
        $biaya_ongkir,
        $id_zona
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        kembaliZonaOngkir('ubah_berhasil');
    }

    mysqli_stmt_close($stmt);
    kembaliZonaOngkir('gagal');
}

/*
|--------------------------------------------------------------------------
| 3. MENGAKTIFKAN ATAU MENONAKTIFKAN ZONA
|--------------------------------------------------------------------------
*/

elseif ($aksi === 'ubah_status') {

    $id_zona = (int) ($_POST['id_zona'] ?? 0);
    $status_baru = $_POST['status_baru'] ?? '';

    if (
        $id_zona <= 0 ||
        !in_array($status_baru, ['aktif', 'nonaktif'], true)
    ) {
        kembaliZonaOngkir('data_tidak_valid');
    }

    // Mengambil data zona
    $stmt = mysqli_prepare(
        $conn,
        "SELECT jarak_min, jarak_max
         FROM zona_ongkir
         WHERE id_zona = ?"
    );

    if (!$stmt) {
        kembaliZonaOngkir('gagal');
    }

    mysqli_stmt_bind_param($stmt, "i", $id_zona);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $zona = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if (!$zona) {
        kembaliZonaOngkir('zona_tidak_ditemukan');
    }

    // Jika akan diaktifkan, periksa apakah rentangnya bertabrakan
    if (
        $status_baru === 'aktif' &&
        cekBentrokZona(
            $conn,
            (float) $zona['jarak_min'],
            (float) $zona['jarak_max'],
            $id_zona
        )
    ) {
        kembaliZonaOngkir('zona_bentrok');
    }

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE zona_ongkir
         SET status_zona = ?
         WHERE id_zona = ?"
    );

    if (!$stmt) {
        kembaliZonaOngkir('gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status_baru,
        $id_zona
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        kembaliZonaOngkir('status_berhasil');
    }

    mysqli_stmt_close($stmt);
    kembaliZonaOngkir('gagal');
}

// Jika aksi tidak dikenali
else {
    kembaliZonaOngkir('aksi_tidak_valid');
}
