<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode = isset($_GET['kode']) ? mysqli_real_escape_string($conn, trim($_GET['kode'])) : '';
$pesanan = null;

if ($kode !== '') {
    $q = mysqli_query($conn, "SELECT * FROM pesanan WHERE kode_pesanan = '$kode' LIMIT 1");
    $pesanan = mysqli_fetch_assoc($q);
}

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="confirm-box">
        <?php if ($pesanan): ?>
            <i class="fa-solid fa-circle-check confirm-icon"></i>
            <h1>Pesanan Berhasil Dibuat</h1>
            <p>Simpan kode pesanan berikut untuk melakukan pembayaran dan melacak status pesanan:</p>
            <div class="kode-box"><?= htmlspecialchars($pesanan['kode_pesanan']) ?></div>

            <div class="confirm-details">
                <p><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan']) ?></p>
                <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pesanan['tanggal_kirim']) ?></p>
                <p><strong>Total Pembayaran:</strong> <?= formatRupiah((int)$pesanan['total_harga']) ?></p>
                <p><strong>Status:</strong> <?= htmlspecialchars($pesanan['status_pesanan']) ?></p>
            </div>

            <div class="confirm-actions">
                <a href="pembayaran.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>" class="btn-primary">Upload Bukti Pembayaran</a>
                <a href="tracking.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>" class="btn-outline">Lacak Pesanan</a>
            </div>
        <?php else: ?>
            <h1>Kode Pesanan Tidak Ditemukan</h1>
            <p>Silakan periksa kembali kode pesanan kamu atau cek pada halaman lacak pesanan.</p>
            <a href="tracking.php" class="btn-primary">Ke Halaman Lacak Pesanan</a>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>