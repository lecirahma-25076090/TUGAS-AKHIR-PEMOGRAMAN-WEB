<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}


$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$where = "";

if ($filter_status !== '') {
    $where = "WHERE LOWER(p.status_pesanan) = LOWER('$filter_status')";
}

$q_pesanan = mysqli_query($conn, "
    SELECT
        p.*,
        pl.nama_pelanggan,
        pl.no_whatsapp
    FROM pesanan p
    LEFT JOIN pelanggan pl
        ON p.id_pelanggan = pl.id_pelanggan
    $where
    ORDER BY p.tanggal_pesan DESC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin BloomCraft</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=99">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/components/navbar_admin.php'; ?>

    <div class="admin-wrapper">
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <div>
                    <h1>Kelola Pesanan</h1>
                    <p>Pantau dan perbarui status seluruh pesanan pelanggan.</p>
                </div>
            </div>

            <div class="filter-bar">
                <a href="pesanan.php" class="filter-chip <?= $filter_status === '' ? 'active' : '' ?>">Semua</a>
                <?php
                $statuses = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
                foreach ($statuses as $st):
                ?>
                    <a href="pesanan.php?status=<?= urlencode($st) ?>" class="filter-chip <?= $filter_status === $st ? 'active' : '' ?>">
                        <?= htmlspecialchars($st) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>No. HP</th>
                                <th>Tanggal Kirim</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_pesanan) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($q_pesanan)): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($row['kode_pesanan']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                        <td><?= htmlspecialchars($row['no_whatsapp'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($row['tanggal_pengiriman'] ?? '-') ?></td>
                                        <td><?= formatRupiah((int)$row['total_harga']) ?></td>
                                        <td><span class="badge-status"><?= htmlspecialchars($row['status_pesanan']) ?></span></td>
                                        <td>
                                            <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>" class="btn-sm-admin">
                                                Kelola
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data pesanan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>