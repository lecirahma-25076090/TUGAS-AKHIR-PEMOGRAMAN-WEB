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
    <link rel="stylesheet" href="../assets/css/admin.css?v=100">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <style>
        body.admin-body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background-color: #FCE9E9 !important;
            background-image:
                radial-gradient(circle at 82% 85%, rgba(199, 77, 77, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 18% 15%, rgba(139, 30, 30, 0.14) 0%, transparent 50%),
                linear-gradient(135deg, #FCE9E9 0%, #FDEFEF 55%, #F8D7D7 100%) !important;
            color: #511010 !important;
        }

        .admin-navbar {
            background: rgba(252, 233, 233, 0.92) !important;
            border-bottom-color: rgba(139, 30, 30, 0.24) !important;
        }

        .admin-sidebar {
            background:
                radial-gradient(circle at 0% 20%, rgba(199, 77, 77, 0.22) 0%, transparent 56%),
                radial-gradient(circle at 12% 78%, rgba(139, 30, 30, 0.16) 0%, transparent 62%),
                linear-gradient(180deg, rgba(252, 233, 233, 0.97) 0%, rgba(255, 255, 255, 0.94) 100%) !important;
            border-right-color: rgba(139, 30, 30, 0.24) !important;
        }

        .sidebar-menu li a {
            color: #8B1E1E !important;
        }

        .sidebar-menu li a i {
            color: #C74D4D !important;
            background: rgba(252, 233, 233, 0.90) !important;
        }

        .sidebar-menu li a:hover {
            background: rgba(252, 233, 233, 0.92) !important;
            border-color: rgba(139, 30, 30, 0.24) !important;
            color: #511010 !important;
        }

        .sidebar-menu li a.active {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%) !important;
            color: #FCE9E9 !important;
            box-shadow: 0 10px 22px -5px rgba(81, 16, 16, 0.35) !important;
        }

        .sidebar-menu li a.active i {
            color: #511010 !important;
            background: #FCE9E9 !important;
        }

        .admin-page-header,
        .admin-card {
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.90) 100%) !important;
            border-color: rgba(199, 77, 77, 0.28) !important;
            color: #511010 !important;
        }

        .admin-page-header::before {
            background: linear-gradient(90deg, #C74D4D, #8B1E1E, #511010) !important;
        }

        .admin-page-header h1,
        .admin-card h2 {
            color: #511010 !important;
        }

        .admin-page-header p {
            color: #8B1E1E !important;
        }

        .filter-chip {
            background: rgba(252, 233, 233, 0.88) !important;
            border-color: rgba(139, 30, 30, 0.24) !important;
            color: #8B1E1E !important;
        }

        .filter-chip:hover {
            background: #ffffff !important;
            color: #8B1E1E !important;
            border-color: #C74D4D !important;
        }

        .filter-chip.active {
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%) !important;
            border-color: transparent !important;
            color: #FCE9E9 !important;
            box-shadow: 0 8px 18px -4px rgba(139, 30, 30, 0.35) !important;
        }

        .admin-table thead th {
            background: rgba(252, 233, 233, 0.94) !important;
            color: #511010 !important;
            border-bottom-color: rgba(139, 30, 30, 0.24) !important;
        }

        .admin-table tbody td {
            color: #8B1E1E !important;
            border-bottom-color: rgba(139, 30, 30, 0.14) !important;
        }

        .admin-table tbody tr:hover {
            background: rgba(252, 233, 233, 0.85) !important;
        }

        .badge-status,
        .btn-sm-admin {
            background: rgba(252, 233, 233, 0.92) !important;
            border-color: rgba(139, 30, 30, 0.25) !important;
            color: #511010 !important;
        }

        .btn-sm-admin:hover {
            background: #C74D4D !important;
            border-color: #C74D4D !important;
            color: #FCE9E9 !important;
        }
    </style>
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
                                <th>Metode Pengiriman</th>
                                <th>Zona Pengiriman</th>
                                <th>Ongkir</th>
                                <th>Validasi Ongkir</th>
                                <th>Persetujuan Ongkir</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($q_pesanan && mysqli_num_rows($q_pesanan) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($q_pesanan)): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($row['kode_pesanan']) ?></strong>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['no_whatsapp'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['tanggal_pengiriman'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?php
                                            if (($row['metode_pengiriman'] ?? '') === 'ambil_sendiri') {
                                                echo 'Ambil Sendiri';
                                            } elseif (($row['metode_pengiriman'] ?? '') === 'diantar') {
                                                echo 'Diantar';
                                            } else {
                                                echo 'Belum ditentukan';
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['nama_zona_pengiriman'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= formatRupiah((int)($row['ongkir'] ?? 0)) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['status_validasi_ongkir'] ?? 'belum diproses') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row['status_persetujuan_ongkir'] ?? 'tidak diperlukan') ?>
                                        </td>

                                        <td>
                                            <?= formatRupiah((int)$row['total_harga']) ?>
                                        </td>

                                        <td>
                                            <span class="badge-status">
                                                <?= htmlspecialchars($row['status_pesanan']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>" class="btn-sm-admin">
                                                Kelola
                                            </a>

                                            <form action="../proses/proses_hapus_pesanan.php" method="POST" style="display: inline;"
                                                onsubmit="return confirm('Yakin ingin menghapus pesanan <?= htmlspecialchars($row['kode_pesanan'], ENT_QUOTES) ?>? Data pesanan terkait juga akan dihapus.');">
                                                <input type="hidden" name="id_pesanan" value="<?= (int)$row['id_pesanan'] ?>">
                                                <button type="submit" class="btn-sm-admin">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="12" class="text-center">Tidak ada data pesanan.</td>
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