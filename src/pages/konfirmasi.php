
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil kode pesanan dari URL
$kode = trim($_GET['kode'] ?? '');
$pesanan = null;

// Mengambil data pesanan dan pelanggan
if ($kode !== '') {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            pesanan.kode_pesanan,
            pelanggan.nama_pelanggan,
            pesanan.tanggal_pengiriman,
            pesanan.total_harga,
            pesanan.status_pesanan
        FROM pesanan
        JOIN pelanggan
            ON pesanan.id_pelanggan = pelanggan.id_pelanggan
        WHERE pesanan.kode_pesanan = ?
        LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pesanan = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}

// Memanggil navbar
include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="confirm-box">

        <?php if ($pesanan): ?>

            <i class="fa-solid fa-circle-check confirm-icon"></i>

            <h1>Pesanan Berhasil Dibuat</h1>

            <p>
                Simpan kode pesanan berikut untuk melakukan
                pembayaran dan melacak status pesanan:
            </p>

            <div class="kode-box">
                <?= htmlspecialchars($pesanan['kode_pesanan']) ?>
            </div>

            <div class="confirm-details">

                <p>
                    <strong>Nama:</strong>
                    <?= htmlspecialchars($pesanan['nama_pelanggan']) ?>
                </p>

                <p>
                    <strong>Tanggal Kirim:</strong>
                    <?= htmlspecialchars($pesanan['tanggal_pengiriman']) ?>
                </p>

                <p>
                    <strong>Total Pembayaran:</strong>
                    <?= formatRupiah((int)$pesanan['total_harga']) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?= htmlspecialchars($pesanan['status_pesanan']) ?>
                </p>

            </div>

            <div class="confirm-actions">

                <a
                    href="pembayaran.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                    class="btn-primary"
                >
                    Upload Bukti Pembayaran
                </a>

                <a
                    href="tracking.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                    class="btn-outline"
                >
                    Lacak Pesanan
                </a>

            </div>

        <?php else: ?>

            <h1>Kode Pesanan Tidak Ditemukan</h1>

            <p>
                Silakan periksa kembali kode pesanan kamu
                atau cek pada halaman lacak pesanan.
            </p>

            <a href="tracking.php" class="btn-primary">
                Ke Halaman Lacak Pesanan
            </a>

        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
