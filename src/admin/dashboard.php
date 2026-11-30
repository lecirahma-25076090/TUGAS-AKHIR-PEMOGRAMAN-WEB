
<?php
// Menampilkan semua error PHP untuk keperluan pemeriksaan
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Menonaktifkan exception otomatis MySQLi
mysqli_report(MYSQLI_REPORT_OFF);

// Menghubungkan ke database
require_once __DIR__ . '/../config/koneksi.php';

// Memeriksa session admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// ========================================
// TOTAL PRODUK
// ========================================
$q_produk = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM produk
");

if (!$q_produk) {
    die("Query produk gagal: " . mysqli_error($conn));
}

$total_produk = mysqli_fetch_assoc($q_produk)['total'] ?? 0;

// ========================================
// TOTAL PESANAN
// ========================================
$q_pesanan = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pesanan
");

if (!$q_pesanan) {
    die("Query pesanan gagal: " . mysqli_error($conn));
}

$total_pesanan = mysqli_fetch_assoc($q_pesanan)['total'] ?? 0;

// ========================================
// PEMBAYARAN MENUNGGU VERIFIKASI
// ========================================
$q_verif = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pembayaran
    WHERE LOWER(TRIM(status_pembayaran)) = 'menunggu verifikasi'
");

if (!$q_verif) {
    die("Query pembayaran gagal: " . mysqli_error($conn));
}

$total_verif = mysqli_fetch_assoc($q_verif)['total'] ?? 0;

// ========================================
// TOTAL PENDAPATAN
// ========================================
$q_pendapatan = mysqli_query($conn, "
    SELECT COALESCE(SUM(total_harga), 0) AS total
    FROM pesanan
    WHERE LOWER(TRIM(status_pesanan))
    IN ('diproses', 'dikirim', 'selesai')
");

if (!$q_pendapatan) {
    die("Query pendapatan gagal: " . mysqli_error($conn));
}

$total_pendapatan = mysqli_fetch_assoc($q_pendapatan)['total'] ?? 0;

// ========================================
// 5 PESANAN TERBARU
// ========================================
$q_terbaru = mysqli_query($conn, "
    SELECT
        p.*,
        pl.nama_pelanggan
    FROM pesanan p
    LEFT JOIN pelanggan pl
        ON p.id_pelanggan = pl.id_pelanggan
    ORDER BY p.tanggal_pesan DESC
    LIMIT 5
");

if (!$q_terbaru) {
    die("Query pesanan terbaru gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BloomCraft</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f7fb;
            color: #333;
        }

        .admin-main {
            margin-left: 250px;
            padding: 30px;
        }

        .dashboard-title {
            margin-bottom: 25px;
        }

        .dashboard-title h1 {
            margin-bottom: 8px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .dashboard-card h3 {
            font-size: 14px;
            color: #777;
            margin: 0 0 12px;
        }

        .dashboard-card p {
            font-size: 25px;
            font-weight: bold;
            margin: 0;
        }

        .dashboard-table {
            background: white;
            padding: 22px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .dashboard-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .dashboard-table th,
        .dashboard-table td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .dashboard-table th {
            background: #f7f5fc;
        }

        @media (max-width: 900px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .admin-main {
                margin-left: 0;
                padding: 15px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/components/navbar_admin.php'; ?>

    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <main class="admin-main">

        <div class="dashboard-title">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di halaman pengelolaan BloomCraft.</p>
        </div>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Total Produk</h3>
                <p><?= $total_produk ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Pesanan</h3>
                <p><?= $total_pesanan ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Menunggu Verifikasi</h3>
                <p><?= $total_verif ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Pendapatan</h3>
                <p>Rp <?= number_format((float)$total_pendapatan, 0, ',', '.') ?></p>
            </div>

        </div>

        <div class="dashboard-table">

            <h2>5 Pesanan Terbaru</h2>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pesan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($q_terbaru) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($q_terbaru)): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($row['kode_pesanan']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['tanggal_pesan'] ?? '-') ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float)$row['total_harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['status_pesanan']) ?>
                                </td>

                                <td>
                                    <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Belum ada pesanan.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>

        </div>

    </main>

</body>
</html>

