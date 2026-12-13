<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$error = "";

// Proses verifikasi pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_verifikasi'])) {

    $id_pembayaran = (int) ($_POST['id_pembayaran'] ?? 0);
    $id_pesanan = (int) ($_POST['id_pesanan'] ?? 0);
    $status_verif = $_POST['status_pembayaran'] ?? '';

    $allowed_status = ['valid', 'tidak valid'];

    if (
        $id_pembayaran > 0 &&
        $id_pesanan > 0 &&
        in_array($status_verif, $allowed_status, true)
    ) {

        // Tentukan status pesanan berdasarkan hasil verifikasi
        $status_pesanan_baru = ($status_verif === 'valid')
            ? 'diproses'
            : 'menunggu pembayaran';

        mysqli_begin_transaction($conn);

        try {

            // Update status pembayaran
            $stmt_bayar = mysqli_prepare($conn, "
                UPDATE pembayaran
                SET status_pembayaran = ?
                WHERE id_pembayaran = ?
                AND id_pesanan = ?
            ");

            if (!$stmt_bayar) {
                throw new Exception("Gagal menyiapkan query pembayaran.");
            }

            mysqli_stmt_bind_param(
                $stmt_bayar,
                "sii",
                $status_verif,
                $id_pembayaran,
                $id_pesanan
            );

            if (!mysqli_stmt_execute($stmt_bayar)) {
                throw new Exception("Gagal memperbarui status pembayaran.");
            }

            if (mysqli_stmt_affected_rows($stmt_bayar) === -1) {
                throw new Exception("Data pembayaran tidak berhasil diperbarui.");
            }

            mysqli_stmt_close($stmt_bayar);

            // Update status pesanan
            $stmt_pesanan = mysqli_prepare($conn, "
                UPDATE pesanan
                SET status_pesanan = ?
                WHERE id_pesanan = ?
            ");

            if (!$stmt_pesanan) {
                throw new Exception("Gagal menyiapkan query pesanan.");
            }

            mysqli_stmt_bind_param(
                $stmt_pesanan,
                "si",
                $status_pesanan_baru,
                $id_pesanan
            );

            if (!mysqli_stmt_execute($stmt_pesanan)) {
                throw new Exception("Gagal memperbarui status pesanan.");
            }

            mysqli_stmt_close($stmt_pesanan);

            mysqli_commit($conn);

            $pesan = "Pembayaran berhasil diperbarui menjadi '" .
                $status_verif . "' dan status pesanan menjadi '" .
                $status_pesanan_baru . "'.";

        } catch (Throwable $e) {

            mysqli_rollback($conn);
            $error = "Verifikasi gagal: " . $e->getMessage();

        }

    } else {
        $error = "Data verifikasi tidak valid.";
    }
}

// Ambil daftar pembayaran beserta data pesanan dan pelanggan
$q_bayar = mysqli_query($conn, "
    SELECT
        pb.*,
        ps.kode_pesanan,
        ps.total_harga,
        ps.status_pesanan,
        pl.nama_pelanggan,
        pl.no_whatsapp
    FROM pembayaran pb
    JOIN pesanan ps
        ON pb.id_pesanan = ps.id_pesanan
    LEFT JOIN pelanggan pl
        ON ps.id_pelanggan = pl.id_pelanggan
    ORDER BY pb.tanggal_pembayaran DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Admin BloomCraft</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=101">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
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
                                            <a href="../assets/images/bukti/<?= htmlspecialchars($row['bukti_pembayaran'] ?? '') ?>" target="_blank" class="link-sm">
                                                Lihat Bukti
                                            </a>
                                        </td>
                                        <td><span class="badge-status"><?= htmlspecialchars($row['status_pembayaran']) ?></span></td>
                                        <td>
                                            <form method="POST" class="verif-actions">
                                                <input type="hidden" name="id_pembayaran" value="<?= (int)$row['id_pembayaran'] ?>">
                                                <input type="hidden" name="id_pesanan" value="<?= (int)$row['id_pesanan'] ?>">
                                                <button type="submit" name="aksi_verifikasi" value="1" onclick="this.form.status_pembayaran.value='valid'" class="btn-sm-success">Valid</button>
                                                <button type="submit" name="aksi_verifikasi" value="1" onclick="this.form.status_pembayaran.value='tidak valid'" class="btn-sm-danger">Tolak</button>
                                                <input type="hidden" name="status_pembayaran" value="">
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