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

$filter_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : 'All';

$daftar_kategori_admin = [
    'All',
    'Fresh Flowers',
    'Money Bouquet',
    'Snack Bouquet',
    'Artificial Flowers',
    'Custom Bouquet'
];

$rekap_kategori = [];
$q_rekap = mysqli_query($conn, "SELECT kategori, COUNT(*) AS jml FROM produk GROUP BY kategori ORDER BY kategori ASC");
if ($q_rekap) {
    while ($r_kat = mysqli_fetch_assoc($q_rekap)) {
        $nama_k = trim((string)($r_kat['kategori'] ?? ''));
        if ($nama_k !== '') {
            $rekap_kategori[$nama_k] = (int)$r_kat['jml'];
            if (!in_array($nama_k, $daftar_kategori_admin, true)) {
                $daftar_kategori_admin[] = $nama_k;
            }
        }
    }
}

if ($filter_kategori !== '' && $filter_kategori !== 'All') {
    $stmt_kat = mysqli_prepare($conn, "SELECT * FROM produk WHERE kategori = ? ORDER BY kategori ASC, id_produk DESC");
    mysqli_stmt_bind_param($stmt_kat, "s", $filter_kategori);
    mysqli_stmt_execute($stmt_kat);
    $q_produk = mysqli_stmt_get_result($stmt_kat);
} else {
    $filter_kategori = 'All';
    $q_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY kategori ASC, id_produk DESC");
}

$nama_file_aktif = htmlspecialchars(basename($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin BloomCraft</title>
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