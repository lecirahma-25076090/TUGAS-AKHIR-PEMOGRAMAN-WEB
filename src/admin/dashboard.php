<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Total produk
$q_produk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$total_produk = mysqli_fetch_assoc($q_produk)['total'] ?? 0;

// Total pesanan
$q_pesanan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan");
$total_pesanan = mysqli_fetch_assoc($q_pesanan)['total'] ?? 0;

// Menunggu verifikasi pembayaran
$q_verif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pembayaran WHERE status_verifikasi = 'Pending'");
$total_verif = mysqli_fetch_assoc($q_verif)['total'] ?? 0;

// Total pendapatan (pesanan tidak dibatalkan & bukan menunggu pembayaran)
$q_pendapatan = mysqli_query($conn, "
    SELECT COALESCE(SUM(total_harga), 0) AS total
    FROM pesanan
    WHERE status_pesanan IN ('Diproses', 'Dikirim', 'Selesai')
");
$total_pendapatan = mysqli_fetch_assoc($q_pendapatan)['total'] ?? 0;

// 5 pesanan terbaru
$q_terbaru = mysqli_query($conn, "
    SELECT * FROM pesanan
    ORDER BY created_at DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BloomCraft</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/components/navbar_admin.php'; ?>

    <div class="admin-wrapper">
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <div>
                    <h1>Dashboard</h1>
                    <p>Ringkasan aktivitas toko buket dan status pesanan terbaru.</p>
                </div>
                <a href="tambah_produk.php" class="btn-primary-admin">
                    <i class="fa-solid fa-plus"></i> Tambah Buket
                </a>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon icon-pink"><i class="fa-solid fa-seedling"></i></div>
                    <div class="stat-info">
                        <span>Total Produk Buket</span>
                        <h3><?= (int)$total_produk ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-blue"><i class="fa-solid fa-bag-shopping"></i></div>
                    <div class="stat-info">
                        <span>Total Pesanan</span>
                        <h3><?= (int)$total_pesanan ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-amber"><i class="fa-solid fa-clock"></i></div>
                    <div class="stat-info">
                        <span>Menunggu Verifikasi</span>
                        <h3><?= (int)$total_verif ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green"><i class="fa-solid fa-wallet"></i></div>
                    <div class="stat-info">
                        <span>Pendapatan Masuk</span>
                        <h3><?= formatRupiah((int)$total_pendapatan) ?></h3>
                    </div>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Pesanan Terbaru</h2>
                    <a href="pesanan.php" class="link-sm">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal Kirim</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_terbaru) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($q_terbaru)): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($row['kode_pesanan']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                        <td><?= htmlspecialchars($row['tanggal_kirim']) ?></td>
                                        <td><?= formatRupiah((int)$row['total_harga']) ?></td>
                                        <td><span class="badge-status"><?= htmlspecialchars($row['status_pesanan']) ?></span></td>
                                        <td>
                                            <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>" class="btn-sm-admin">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada pesanan masuk.</td>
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