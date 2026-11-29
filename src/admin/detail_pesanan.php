<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id_pesanan = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_pesanan <= 0) {
    header("Location: pesanan.php");
    exit;
}

$pesan = "";
$error = "";

// Update status pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_pesanan']);
    $allowed_status = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];

    if (in_array($status_baru, $allowed_status, true)) {
        $upd = mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status_baru' WHERE id_pesanan = $id_pesanan");
        if ($upd) {
            $pesan = "Status pesanan berhasil diperbarui menjadi '$status_baru'.";
        } else {
            $error = "Gagal memperbarui status pesanan.";
        }
    } else {
        $error = "Status pesanan tidak valid.";
    }
}

// Ambil data pesanan
$q_pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan = $id_pesanan");
$pesanan = mysqli_fetch_assoc($q_pesanan);
if (!$pesanan) {
    header("Location: pesanan.php");
    exit;
}

// Ambil detail item pesanan
$q_detail = mysqli_query($conn, "
    SELECT dp.*, p.nama_produk, p.gambar
    FROM detail_pesanan dp
    JOIN produk p ON dp.id_produk = p.id_produk
    WHERE dp.id_pesanan = $id_pesanan
");

// Ambil data pembayaran jika ada
$q_bayar = mysqli_query($conn, "
    SELECT * FROM pembayaran
    WHERE id_pesanan = $id_pesanan
    ORDER BY tanggal_bayar DESC
    LIMIT 1
");
$pembayaran = mysqli_fetch_assoc($q_bayar);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan <?= htmlspecialchars($pesanan['kode_pesanan']) ?> - Admin</title>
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
                    <h1>Detail Pesanan: <?= htmlspecialchars($pesanan['kode_pesanan']) ?></h1>
                    <p>Dibuat pada <?= htmlspecialchars($pesanan['created_at']) ?></p>
                </div>
                <a href="pesanan.php" class="btn-secondary-admin">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>

            <?php if ($pesan): ?>
                <div class="alert-success"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="detail-grid">
                <div class="admin-card">
                    <h2>Informasi Pelanggan & Pengiriman</h2>
                    <p><strong>Nama Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan']) ?></p>
                    <p><strong>No. HP / WA:</strong> <?= htmlspecialchars($pesanan['no_hp']) ?></p>
                    <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pesanan['tanggal_kirim']) ?></p>
                    <p><strong>Alamat Pengiriman:</strong><br><?= nl2br(htmlspecialchars($pesanan['alamat_pengiriman'])) ?></p>
                    <p><strong>Catatan Kartu Ucapan:</strong><br><?= nl2br(htmlspecialchars($pesanan['catatan_kartu'] ?: '-')) ?></p>
                </div>

                <div class="admin-card">
                    <h2>Status Pesanan & Pembayaran</h2>
                    <p><strong>Status Saat Ini:</strong> <span class="badge-status"><?= htmlspecialchars($pesanan['status_pesanan']) ?></span></p>

                    <form method="POST" class="inline-form">
                        <label for="status_pesanan">Ubah Status Pesanan</label>
                        <select name="status_pesanan" id="status_pesanan" class="form-control">
                            <?php
                            $all_s = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
                            foreach ($all_s as $st):
                            ?>
                                <option value="<?= $st ?>" <?= $pesanan['status_pesanan'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_status" class="btn-primary-admin">Simpan Status</button>
                    </form>

                    <hr class="divider">

                    <?php if ($pembayaran): ?>
                        <h3>Data Pembayaran</h3>
                        <p><strong>Metode:</strong> <?= htmlspecialchars($pembayaran['metode_pembayaran']) ?></p>
                        <p><strong>Nama Pengirim:</strong> <?= htmlspecialchars($pembayaran['nama_pengirim']) ?></p>
                        <p><strong>Status Verifikasi:</strong> <?= htmlspecialchars($pembayaran['status_verifikasi']) ?></p>
                        <p>
                            <strong>Bukti Transfer:</strong><br>
                            <a href="../assets/images/bukti/<?= htmlspecialchars($pembayaran['bukti_transfer']) ?>" target="_blank" class="link-sm">
                                Lihat Bukti Transfer
                            </a>
                        </p>
                    <?php else: ?>
                        <p>Belum ada data pembayaran yang diunggah pelanggan.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-card">
                <h2>Item Buket Dipesan</h2>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($q_detail)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                                    <td><?= formatRupiah((int)$item['harga_satuan']) ?></td>
                                    <td><?= (int)$item['jumlah'] ?></td>
                                    <td><?= formatRupiah((int)$item['subtotal']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            <tr>
                                <td colspan="3" class="text-right"><strong>Total Pesanan</strong></td>
                                <td><strong><?= formatRupiah((int)$pesanan['total_harga']) ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>