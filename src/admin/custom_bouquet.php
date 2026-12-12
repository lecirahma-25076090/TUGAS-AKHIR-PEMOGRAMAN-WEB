```php
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil daftar permintaan Custom Bouquet
$sql = "SELECT *
        FROM custom_bouquet
        ORDER BY tanggal_pengajuan DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Gagal mengambil data permintaan Custom Bouquet.");
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permintaan Custom Bouquet | BloomCraft Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>
        .custom-admin-container {
            padding: 25px;
        }

        .custom-admin-header {
            margin-bottom: 25px;
        }

        .custom-admin-header h1 {
            color: #bd654d;
            margin-bottom: 8px;
        }

        .custom-admin-header p {
            color: #888;
        }

        .custom-admin-card {
            background: #fff;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 20px rgba(0,0,0,.05);
            overflow-x: auto;
        }

        .custom-admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .custom-admin-table th,
        .custom-admin-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .custom-admin-table th {
            background: #fff7f2;
            color: #9e5945;
        }

        .custom-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff0d8;
            color: #94621b;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .custom-detail-button {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 8px;
            background: #bd654d;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .custom-detail-button:hover {
            background: #a9523d;
        }

        .custom-empty {
            text-align: center !important;
            padding: 35px !important;
            color: #888;
        }
    </style>
</head>

<body>

<div class="admin-container">

   <?php include __DIR__ . '/components/sidebar.php'; ?>

    <main class="admin-main">

        <div class="custom-admin-container">

            <div class="custom-admin-header">
                <h1>Permintaan Custom Bouquet</h1>
                <p>
                    Kelola dan periksa permintaan desain buket khusus dari pelanggan BloomCraft.
                </p>
            </div>

            <div class="custom-admin-card">

                <table class="custom-admin-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Permintaan</th>
                            <th>Nama Pelanggan</th>
                            <th>WhatsApp</th>
                            <th>Jenis Buket</th>
                            <th>Ukuran</th>
                            <th>Anggaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <strong><?= e($row['kode_custom']); ?></strong>
                                </td>

                                <td><?= e($row['nama_pelanggan']); ?></td>

                                <td><?= e($row['no_whatsapp']); ?></td>

                                <td>
                                    <?= e($row['jenis_bunga'] ?: '-'); ?>
                                </td>

                                <td>
                                    <?= e($row['ukuran_buket'] ?: '-'); ?>
                                </td>

                                <td>
                                    <?php if ($row['budget'] !== null): ?>
                                        Rp<?= number_format((float)$row['budget'], 0, ',', '.'); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="custom-status">
                                        <?= e(ucwords($row['status_custom'])); ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="detail_custom_bouquet.php?id=<?= (int)$row['id_custom']; ?>"
                                        class="custom-detail-button">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="custom-empty">
                                Belum ada permintaan Custom Bouquet dari pelanggan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>
```