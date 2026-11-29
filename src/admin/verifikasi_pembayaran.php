<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_verifikasi'])) {
    $id_pembayaran = (int)$_POST['id_pembayaran'];
    $id_pesanan    = (int)$_POST['id_pesanan'];
    $status_verif  = $_POST['status_verifikasi'] ?? '';

    if ($id_pembayaran > 0 && $id_pesanan > 0 && in_array($status_verif, ['Valid', 'Tidak Valid'], true)) {
        $verif_sql = mysqli_real_escape_string($conn, $status_verif);
        mysqli_query($conn, "UPDATE pembayaran SET status_verifikasi = '$verif_sql' WHERE id_pembayaran = $id_pembayaran");

        $status_pesanan_baru = ($status_verif === 'Valid') ? 'Diproses' : 'Menunggu Pembayaran';
        mysqli_query($conn, "UPDATE pesanan SET status_pesanan = '$status_pesanan_baru' WHERE id_pesanan = $id_pesanan");

        $pesan = "Status pembayaran diperbarui menjadi '$status_verif' dan status pesanan menjadi '$status_pesanan_baru'.";
    } else {
        $error = "Data verifikasi tidak valid.";
    }
}

$q_bayar = mysqli_query($conn, "
    SELECT pb.*, ps.kode_pesanan, ps.nama_pelanggan, ps.total_harga, ps.status_pesanan
    FROM pembayaran pb
    JOIN pesanan ps ON pb.id_pesanan = ps.id_pesanan
    ORDER BY pb.tanggal_bayar DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Admin BloomCraft</title>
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
                    <h1>Verifikasi Pembayaran</h1>
                    <p>Periksa bukti transfer pelanggan sebelum memproses pesanan.</p>
                </div>
            </div>

            <?php if ($pesan): ?>
                <div class="alert-success"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Pengirim</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Bukti</th>
                                <th>Status Verif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_bayar) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($q_bayar)): ?>
                                    <tr>
                                        <td>
                                            <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>" class="link-sm">
                                                <strong><?= htmlspecialchars($row['kode_pesanan']) ?></strong>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_pengirim']) ?></td>
                                        <td><?= htmlspecialchars($row['metode_pembayaran']) ?></td>
                                        <td><?= formatRupiah((int)$row['total_harga']) ?></td>
                                        <td>
                                            <a href="../assets/images/bukti/<?= htmlspecialchars($row['bukti_transfer']) ?>" target="_blank" class="link-sm">
                                                Lihat Bukti
                                            </a>
                                        </td>
                                        <td><span class="badge-status"><?= htmlspecialchars($row['status_verifikasi']) ?></span></td>
                                        <td>
                                            <form method="POST" class="verif-actions">
                                                <input type="hidden" name="id_pembayaran" value="<?= (int)$row['id_pembayaran'] ?>">
                                                <input type="hidden" name="id_pesanan" value="<?= (int)$row['id_pesanan'] ?>">
                                                <button type="submit" name="aksi_verifikasi" value="1" onclick="this.form.status_verifikasi.value='Valid'" class="btn-sm-success">Valid</button>
                                                <button type="submit" name="aksi_verifikasi" value="1" onclick="this.form.status_verifikasi.value='Tidak Valid'" class="btn-sm-danger">Tolak</button>
                                                <input type="hidden" name="status_verifikasi" value="">
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada pembayaran yang masuk.</td>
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