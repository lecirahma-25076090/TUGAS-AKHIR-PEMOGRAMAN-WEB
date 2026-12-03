
<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$pesanan = null;
$items = [];
$pembayaran = null;

if ($kode !== '') {

    // Mengambil data pesanan dan pelanggan
    $query = "SELECT
                ps.*,
                pl.nama_pelanggan
              FROM pesanan ps
              JOIN pelanggan pl
                ON ps.id_pelanggan = pl.id_pelanggan
              WHERE ps.kode_pesanan = ?
              LIMIT 1";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pesanan = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($pesanan) {

        $id_psn = (int) $pesanan['id_pesanan'];

        // Mengambil rincian produk pesanan
        $query_detail = "SELECT
                            dp.*,
                            p.nama_produk
                         FROM detail_pesanan dp
                         JOIN produk p
                           ON dp.id_produk = p.id_produk
                         WHERE dp.id_pesanan = ?";

        $stmt_detail = mysqli_prepare($conn, $query_detail);
        mysqli_stmt_bind_param($stmt_detail, "i", $id_psn);
        mysqli_stmt_execute($stmt_detail);

        $result_detail = mysqli_stmt_get_result($stmt_detail);

        while ($d = mysqli_fetch_assoc($result_detail)) {
            $items[] = $d;
        }

        mysqli_stmt_close($stmt_detail);

        // Mengambil informasi pembayaran
        $query_pembayaran = "SELECT *
                             FROM pembayaran
                             WHERE id_pesanan = ?
                             LIMIT 1";

        $stmt_pembayaran = mysqli_prepare($conn, $query_pembayaran);
        mysqli_stmt_bind_param($stmt_pembayaran, "i", $id_psn);
        mysqli_stmt_execute($stmt_pembayaran);

        $result_pembayaran = mysqli_stmt_get_result($stmt_pembayaran);
        $pembayaran = mysqli_fetch_assoc($result_pembayaran);

        mysqli_stmt_close($stmt_pembayaran);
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
        <input
            type="text"
            name="kode"
            class="form-input"
            placeholder="Masukkan kode pesanan (misal: BKT-...)"
            value="<?= htmlspecialchars($kode) ?>"
            required
        >
        <button type="submit" class="btn-primary">Lacak</button>
    </form>

    <?php if ($kode !== '' && !$pesanan): ?>
        <div class="alert-err">
            Pesanan dengan kode
            <strong><?= htmlspecialchars($kode) ?></strong>
            tidak ditemukan.
        </div>
    <?php endif; ?>

    <?php if ($pesanan): ?>

        <div class="tracking-card">

            <div class="tracking-top">
                <div>
                    <h2>
                        Kode: <?= htmlspecialchars($pesanan['kode_pesanan']) ?>
                    </h2>

                    <p>
                        Pelanggan:
                        <?= htmlspecialchars($pesanan['nama_pelanggan']) ?>
                        |
                        Tanggal Kirim:
                        <?= htmlspecialchars($pesanan['tanggal_pengiriman']) ?>
                    </p>
                </div>

                <span class="status-pill">
                    <?= htmlspecialchars($pesanan['status_pesanan']) ?>
                </span>
            </div>

            <p>
                <strong>Alamat Kirim:</strong>
                <?= nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])) ?>
            </p>

            <h3>Rincian Buket</h3>

            <ul class="track-list">
                <?php foreach ($items as $it): ?>
                    <li>
                        <?= htmlspecialchars($it['nama_produk']) ?>
                        —
                        <?= (int) $it['jumlah'] ?>x
                        (<?= formatRupiah((int) $it['subtotal']) ?>)
                    </li>
                <?php endforeach; ?>
            </ul>

            <p class="track-total">
                <strong>
                    Total:
                    <?= formatRupiah((int) $pesanan['total_harga']) ?>
                </strong>
            </p>

            <h3>Informasi Pembayaran</h3>

            <?php if ($pembayaran): ?>
                <p>
                    <strong>Metode:</strong>
                    <?= htmlspecialchars($pembayaran['metode_pembayaran']) ?>
                </p>

                <p>
                    <strong>Nama Pengirim:</strong>
                    <?= htmlspecialchars($pembayaran['nama_pengirim']) ?>
                </p>

                <p>
                    <strong>Status Pembayaran:</strong>
                    <?= htmlspecialchars($pembayaran['status_pembayaran']) ?>
                </p>

                <?php if ($pembayaran['status_pembayaran'] === 'tidak valid'): ?>
                    <div class="alert-err">
                        Bukti pembayaran kamu ditolak oleh admin.
                        Silakan upload ulang bukti pembayaran yang benar.
                    </div>

                    <a
                        href="pembayaran.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                        class="btn-primary"
                    >
                        Upload Ulang Bukti Pembayaran
                    </a>
                <?php endif; ?>

            <?php else: ?>
                <p>Belum ada pembayaran yang tercatat.</p>
            <?php endif; ?>

        </div>

    <?php endif; ?>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
