```php
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/custom_bouquet.php");
    exit;
}

// Ambil dan bersihkan data formulir
$nama = trim($_POST['nama_pelanggan'] ?? '');
$no_whatsapp = trim($_POST['no_whatsapp'] ?? '');
$email = trim($_POST['email'] ?? '');
$warna = trim($_POST['warna_buket'] ?? '');
$jenis_bunga = trim($_POST['jenis_bunga'] ?? '');
$ukuran = trim($_POST['ukuran_buket'] ?? '');
$isi_buket = trim($_POST['isi_buket'] ?? '');
$catatan = trim($_POST['catatan_desain'] ?? '');
$budget_input = trim($_POST['budget'] ?? '');

// Validasi data wajib
if ($nama === '' || $no_whatsapp === '') {
    die("Nama dan nomor WhatsApp wajib diisi.");
}

if (strlen($nama) > 100 || strlen($no_whatsapp) > 20) {
    die("Nama atau nomor WhatsApp terlalu panjang.");
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

if ($email !== '' && strlen($email) > 100) {
    die("Email terlalu panjang.");
}

// Validasi anggaran
$budget = null;

if ($budget_input !== '') {
    if (!ctype_digit($budget_input) || (float)$budget_input <= 0) {
        die("Anggaran harus berupa angka lebih dari nol.");
    }

    $budget = (float)$budget_input;
}

// Batasi panjang data
if (
    strlen($warna) > 150 ||
    strlen($jenis_bunga) > 150 ||
    strlen($ukuran) > 50
) {
    die("Data desain terlalu panjang.");
}

// Buat kode permintaan unik
$kode_custom = 'CUS-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

try {
    $sql = "INSERT INTO custom_bouquet (
                kode_custom,
                nama_pelanggan,
                no_whatsapp,
                email,
                warna_buket,
                jenis_bunga,
                ukuran_buket,
                isi_buket,
                catatan_desain,
                budget
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception("Gagal menyiapkan penyimpanan data.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssd",
        $kode_custom,
        $nama,
        $no_whatsapp,
        $email,
        $warna,
        $jenis_bunga,
        $ukuran,
        $isi_buket,
        $catatan,
        $budget
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan permintaan Custom Bouquet.");
    }

    mysqli_stmt_close($stmt);

    // Arahkan ke halaman konfirmasi
    header("Location: ../pages/konfirmasi_custom_bouquet.php?kode=" . urlencode($kode_custom));
    exit;

} catch (Throwable $e) {
    error_log("Custom Bouquet: " . $e->getMessage());
    die("Maaf, permintaan Custom Bouquet belum berhasil disimpan. Silakan coba kembali.");
}
