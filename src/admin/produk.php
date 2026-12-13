<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$error = "";

// Hapus produk
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if ($id_hapus > 0) {
        $q_img = mysqli_query($conn, "SELECT gambar FROM produk WHERE id_produk = $id_hapus");
        $data_img = mysqli_fetch_assoc($q_img);

        if (mysqli_query($conn, "DELETE FROM produk WHERE id_produk = $id_hapus")) {
            if ($data_img && $data_img['gambar'] !== 'default.jpg') {
                $path_file = __DIR__ . '/../assets/images/' . $data_img['gambar'];
                if (file_exists($path_file)) {
                    @unlink($path_file);
                }
            }
            $pesan = "Produk berhasil dihapus.";
        } else {
            $error = "Gagal menghapus produk.";
        }
    }
}

$kategori_tersembunyi = 'Custom Bouquet';
$filter_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : 'All';
if ($filter_kategori === $kategori_tersembunyi) {
    $filter_kategori = 'All';
}

$daftar_kategori_admin = [
    'All',
    'Fresh Flowers',
    'Money Bouquet',
    'Snack Bouquet',
    'Artificial Flowers'
];

$rekap_kategori = [];
$q_rekap = mysqli_query($conn, "SELECT kategori, COUNT(*) AS jml FROM produk WHERE kategori != 'Custom Bouquet' GROUP BY kategori ORDER BY kategori ASC");
if ($q_rekap) {
    while ($r_kat = mysqli_fetch_assoc($q_rekap)) {
        $nama_k = trim((string)($r_kat['kategori'] ?? ''));
        if ($nama_k !== '' && $nama_k !== $kategori_tersembunyi) {
            $rekap_kategori[$nama_k] = (int)$r_kat['jml'];
            if (!in_array($nama_k, $daftar_kategori_admin, true)) {
                $daftar_kategori_admin[] = $nama_k;
            }
        }
    }
}

if ($filter_kategori !== '' && $filter_kategori !== 'All') {
    $stmt_kat = mysqli_prepare($conn, "SELECT * FROM produk WHERE kategori = ? AND kategori != 'Custom Bouquet' ORDER BY kategori ASC, id_produk DESC");
    mysqli_stmt_bind_param($stmt_kat, "s", $filter_kategori);
    mysqli_stmt_execute($stmt_kat);
    $q_produk = mysqli_stmt_get_result($stmt_kat);
} else {
    $filter_kategori = 'All';
    $q_produk = mysqli_query($conn, "SELECT * FROM produk WHERE kategori != 'Custom Bouquet' ORDER BY kategori ASC, id_produk DESC");
}

$nama_file_aktif = htmlspecialchars(basename($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin BloomCraft</title>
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

        .btn-primary-admin {
            background: linear-gradient(135deg, #C74D4D, #8B1E1E) !important;
            color: #FCE9E9 !important;
            box-shadow: 0 8px 20px -4px rgba(139, 30, 30, 0.35) !important;
        }

        .btn-primary-admin:hover {
            background: linear-gradient(135deg, #8B1E1E, #511010) !important;
            color: #FCE9E9 !important;
        }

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

        .btn-sm-danger {
            background: rgba(139, 30, 30, 0.14) !important;
            border-color: rgba(139, 30, 30, 0.35) !important;
            color: #8B1E1E !important;
        }

        .btn-sm-danger:hover {
            background: #8B1E1E !important;
            border-color: #8B1E1E !important;
            color: #FCE9E9 !important;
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

        .thumb-sm {
            border-color: rgba(139, 30, 30, 0.25) !important;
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
                    <h1>Kelola Produk Buket</h1>
                    <p>Daftar seluruh produk buket yang tampil di katalog pelanggan.</p>
                </div>
                <a href="tambah_produk.php" class="btn-primary-admin">
                    <i class="fa-solid fa-plus"></i> Tambah Produk
                </a>
            </div>

            <?php if ($pesan): ?>
                <div class="alert-success"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="admin-card" style="margin-bottom: 16px;">
                <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    <?php foreach ($daftar_kategori_admin as $kat_opt): ?>
                        <?php
                        $is_active_kat = ($filter_kategori === $kat_opt);
                        $jml_kat = ($kat_opt === 'All')
                            ? array_sum($rekap_kategori)
                            : ($rekap_kategori[$kat_opt] ?? 0);
                        ?>
                        <a
                            href="<?= $nama_file_aktif ?>?kategori=<?= urlencode($kat_opt) ?>"
                            class="<?= $is_active_kat ? 'btn-primary-admin' : 'btn-sm-admin' ?>"
                        >
                            <?= htmlspecialchars($kat_opt) ?> (<?= (int)$jml_kat ?>)
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Buket</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($q_produk && mysqli_num_rows($q_produk) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($q_produk)): ?>
                                    <tr>
                                        <td>
                                            <img src="../assets/images/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="thumb-sm">
                                        </td>
                                        <td><strong><?= htmlspecialchars($row['nama_produk']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                                        <td><?= formatRupiah((int)$row['harga']) ?></td>
                                        <td><?= (int)$row['stok'] ?></td>
                                        <td class="action-buttons">
                                            <a href="edit_produk.php?id=<?= (int)$row['id_produk'] ?>" class="btn-sm-admin">Edit</a>
                                            <a href="produk.php?hapus=<?= (int)$row['id_produk'] ?>" class="btn-sm-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada produk buket.</td>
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