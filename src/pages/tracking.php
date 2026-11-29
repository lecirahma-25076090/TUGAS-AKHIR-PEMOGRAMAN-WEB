<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$pesanan = null;
$items = [];

if ($kode !== '') {
    $kode_safe = mysqli_real_escape_string($conn, $kode);
    $q = mysqli_query($conn, "SELECT * FROM pesanan WHERE kode_pesanan = '$kode_safe' LIMIT 1");
    $pesanan = mysqli_fetch_assoc($q);

    if ($pesanan) {
        $id_psn = (int)$pesanan['id_pesanan'];
        $q_det = mysqli_query($conn, "
            SELECT dp.*, p.nama_produk
            FROM detail_pesanan dp
            JOIN produk p ON dp.id_produk = p.id_produk
            WHERE dp.id_pesanan = $id_psn
        ");
        while ($d = mysqli_fetch_assoc($q_det)) {
            $items[] = $d;
        }
    }
}

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="page-head">
        <h1>Lacak Status Pesanan</h1>
        <p>Masukkan kode pesanan untuk melihat progres buket kamu.</p>
    </div>

    <form method="GET" class="search-filter-box">
        <input type="text" name="kode" class="form-input" placeholder="Masukkan kode pesanan (misal: BKT-...)" value="<?= htmlspecialchars($kode) ?>" required>
        <button type="submit" class="btn-primary">Lacak</button>
    </form>

    <?php if ($kode !== '' && !$pesanan): ?>
        <div class="alert-err">Pesanan dengan kode <strong><?= htmlspecialchars($kode) ?></strong> tidak ditemukan.</div>
    <?php endif; ?>

    <?php if ($pesanan): ?>
        <div class="tracking-card">
            <div class="tracking-top">
                <div>
                    <h2>Kode: <?= htmlspecialchars($pesanan['kode_pesanan']) ?></h2>
                    <p>Pelanggan: <?= htmlspecialchars($pesanan['nama_pelanggan']) ?> | Tanggal Kirim: <?= htmlspecialchars($pesanan['tanggal_kirim']) ?></p>
                </div>
                <span class="status-pill"><?= htmlspecialchars($pesanan['status_pesanan']) ?></span>
            </div>

            <p><strong>Alamat Kirim:</strong> <?= nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])) ?></p>

            <h3>Rincian Buket</h3>
            <ul class="track-list">
                <?php foreach ($items as $it): ?>
                    <li><?= htmlspecialchars($it['nama_produk']) ?> — <?= (int)$it['jumlah'] ?>x (<?= formatRupiah((int)$it['subtotal']) ?>)</li>
                <?php endforeach; ?>
            </ul>
            <p class="track-total"><strong>Total: <?= formatRupiah((int)$pesanan['total_harga']) ?></strong></p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>