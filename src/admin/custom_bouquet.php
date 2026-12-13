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

$total_custom = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permintaan Custom Bouquet | BloomCraft Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css?v=12">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body.admin-body {
            background-color: #FCE9E9 !important;
            background-image:
                radial-gradient(circle at 82% 85%, rgba(199, 77, 77, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 18% 15%, rgba(139, 30, 30, 0.14) 0%, transparent 50%),
                linear-gradient(135deg, #FCE9E9 0%, #FDEFEF 55%, #F8D7D7 100%) !important;
        }

        .page-transition-overlay {
            position: fixed;
            inset: 0;
            z-index: 9998;
            pointer-events: none;
            background: linear-gradient(135deg, #FCE9E9 0%, #C74D4D 55%, #8B1E1E 100%);
            opacity: 0;
            clip-path: circle(0% at 50% 50%);
            transition: opacity 0.35s cubic-bezier(0.22, 1, 0.36, 1), clip-path 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .page-transition-overlay.is-leaving {
            pointer-events: all;
            opacity: 1;
            clip-path: circle(150% at 50% 50%);
        }

        @keyframes customFadeUp {
            from {
                opacity: 0;
                transform: translate3d(0, 16px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes badgePulse {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }

        .custom-admin-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 8px 0 18px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .custom-admin-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 22px 26px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.92) 100%);
            border: 1.5px solid rgba(199, 77, 77, 0.32);
            box-shadow: 0 12px 28px -8px rgba(81, 16, 16, 0.12);
            position: relative;
            overflow: hidden;
            animation: customFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .custom-admin-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #C74D4D, #8B1E1E, #511010);
        }

        .custom-admin-header h1 {
            color: #511010;
            font-size: clamp(20px, 2.2vw, 25px);
            font-weight: 800;
            letter-spacing: -0.4px;
            margin-bottom: 6px;
        }

        .custom-admin-header p {
            color: #8B1E1E;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.5;
            margin: 0;
        }

        .custom-summary-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(252, 233, 233, 0.92);
            border: 1.5px solid rgba(139, 30, 30, 0.24);
            color: #511010;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
            animation: badgePulse 3.2s ease-in-out infinite;
        }

        .custom-summary-pill i {
            color: #C74D4D;
        }

        .custom-admin-card {
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.90) 100%);
            border: 1.5px solid rgba(199, 77, 77, 0.28);
            border-radius: 22px;
            padding: 20px;
            box-shadow: 0 10px 26px -6px rgba(81, 16, 16, 0.12);
            animation: customFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
        }

        .custom-table-scroll {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid rgba(199, 77, 77, 0.24);
            background: rgba(255, 255, 255, 0.82);
        }

        .custom-admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .custom-admin-table th,
        .custom-admin-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(139, 30, 30, 0.12);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-admin-table th {
            background: rgba(252, 233, 233, 0.95);
            color: #511010;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1.5px solid rgba(139, 30, 30, 0.24);
            white-space: nowrap;
        }

        .custom-admin-table td {
            color: #8B1E1E;
            font-weight: 600;
        }

        .custom-admin-table td strong {
            color: #511010;
            font-weight: 800;
        }

        .custom-admin-table tbody tr {
            animation: customFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: background-color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .custom-admin-table tbody tr:hover {
            background: rgba(252, 233, 233, 0.85);
            transform: translate3d(3px, 0, 0);
        }

        .custom-admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .custom-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(252, 233, 233, 0.94);
            border: 1px solid rgba(139, 30, 30, 0.24);
            color: #511010;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .custom-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #C74D4D;
        }

        .custom-detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 11px;
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%);
            color: #FCE9E9;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 5px 14px -3px rgba(139, 30, 30, 0.35);
            transition: transform 0.28s cubic-bezier(0.34, 1.45, 0.64, 1), box-shadow 0.25s ease, background 0.25s ease;
        }

        .custom-detail-button:hover {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%);
            color: #FCE9E9;
            transform: translate3d(0, -2px, 0);
            box-shadow: 0 9px 18px -4px rgba(81, 16, 16, 0.40);
        }

        .custom-detail-button:active {
            transform: translate3d(0, 1px, 0) scale(0.95);
        }

        .custom-empty {
            text-align: center !important;
            padding: 38px 20px !important;
            color: #8B1E1E !important;
            font-weight: 700 !important;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.72) 0%, rgba(252, 233, 233, 0.65) 100%);
        }

        @media (max-width: 768px) {
            .custom-admin-header {
                padding: 18px 16px;
                border-radius: 18px;
            }

            .custom-admin-card {
                padding: 14px;
                border-radius: 18px;
            }
        }
    </style>
</head>

<body class="admin-body">

<div class="page-transition-overlay" id="customPageTransition" aria-hidden="true"></div>

<div class="admin-container">

   <?php include __DIR__ . '/components/sidebar.php'; ?>

    <main class="admin-main">

        <div class="custom-admin-container">

            <div class="custom-admin-header">
                <div>
                    <h1>Permintaan Custom Bouquet</h1>
                    <p>
                        Kelola dan periksa permintaan desain buket khusus dari pelanggan BloomCraft.
                    </p>
                </div>
                <div class="custom-summary-pill">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span><?= $total_custom; ?> Permintaan</span>
                </div>
            </div>

            <div class="custom-admin-card">

                <div class="custom-table-scroll">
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

                        <?php if ($total_custom > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr style="animation-delay: <?= min(($no - 1) * 0.05, 0.4); ?>s;">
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
                                            class="custom-detail-button custom-nav-link">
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

        </div>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('customPageTransition');
    document.querySelectorAll('a.custom-nav-link').forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('http') || e.metaKey || e.ctrlKey) return;
            e.preventDefault();
            if (overlay) overlay.classList.add('is-leaving');
            setTimeout(() => { window.location.href = href; }, 220);
        });
    });
});
</script>

</body>
</html>