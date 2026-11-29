<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode_default = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$pesan = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_pesanan = mysqli_real_escape_string($conn, trim($_POST['kode_pesanan'] ?? ''));
    $metode = mysqli_real_escape_string($conn, trim($_POST['metode_pembayaran'] ?? ''));
    $nama_pengirim = mysqli_real_escape_string($conn, trim($_POST['nama_pengirim'] ?? ''));
    $kode_default = $kode_pesanan;

    $q_psn = mysqli_query($conn, "SELECT * FROM pesanan WHERE kode_pesanan = '$kode_pesanan' LIMIT 1");
    $psn = mysqli_fetch_assoc($q_psn);

    if (!$psn) {
        $error = "Kode pesanan tidak ditemukan.";
    } elseif ($metode === '' || $nama_pengirim === '') {
        $error = "Metode pembayaran dan nama pengirim wajib diisi.";
    } elseif (empty($_FILES['bukti_transfer']['name']) || $_FILES['bukti_transfer']['error'] !== UPLOAD_ERR_OK) {
        $error = "Silakan pilih file bukti transfer terlebih dahulu.";
    } else {
        $ext = strtolower(pathinfo($_FILES['bukti_transfer']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            $error = "Format bukti transfer harus JPG, JPEG, PNG, atau WEBP.";
        } else {
            $dir_bukti = __DIR__ . '/../assets/images/bukti/';
            if (!is_dir($dir_bukti)) {
                mkdir($dir_bukti, 0777, true);
            }
            $nama_bukti = 'bukti_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], $dir_bukti . $nama_bukti)) {
                $id_psn = (int)$psn['id_pesanan'];
                $bukti_sql = mysqli_real_escape_string($conn, $nama_bukti);

                mysqli_query($conn, "INSERT INTO pembayaran (id_pesanan, metode_pembayaran, nama_pengirim, bukti_transfer, status_verifikasi)
                    VALUES ($id_psn, '$metode', '$nama_pengirim', '$bukti_sql', 'Pending')");

                mysqli_query($conn, "UPDATE pesanan SET status_pesanan = 'Menunggu Verifikasi' WHERE id_pesanan = $id_psn");

                $pesan = "Bukti pembayaran untuk kode pesanan " . htmlspecialchars($kode_pesanan) . " berhasil dikirim dan menunggu verifikasi admin.";
            } else {
                $error = "Gagal mengunggah bukti transfer.";
            }
        }
    }
}

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="page-head">
        <h1>Konfirmasi Pembayaran</h1>
        <p>Unggah bukti transfer agar pesanan buket segera diproses.</p>
    </div>

    <?php if ($pesan): ?>
        <div class="alert-ok"><?= $pesan ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-card narrow-card">
        <div class="form-group">
            <label for="kode_pesanan">Kode Pesanan</label>
            <input type="text" id="kode_pesanan" name="kode_pesanan" class="form-input" value="<?= htmlspecialchars($kode_default) ?>" placeholder="Contoh: BKT-261129-XXXX" required>
        </div>

        <div class="form-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <select id="metode_pembayaran" name="metode_pembayaran" class="form-input" required>
                <option value="Transfer BCA">Transfer BCA</option>
                <option value="Transfer BRI">Transfer BRI</option>
                <option value="Transfer Mandiri">Transfer Mandiri</option>
                <option value="DANA / OVO / GoPay">DANA / OVO / GoPay</option>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_pengirim">Nama Pemilik Rekening / Akun Pengirim</label>
            <input type="text" id="nama_pengirim" name="nama_pengirim" class="form-input" required>
        </div>

        <div class="form-group">
            <label for="bukti_transfer">Bukti Transfer (JPG, PNG, WEBP)</label>
            <input type="file" id="bukti_transfer" name="bukti_transfer" class="form-input" accept=".jpg,.jpeg,.png,.webp" required>
        </div>

        <button type="submit" class="btn-primary">Kirim Bukti Pembayaran</button>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>