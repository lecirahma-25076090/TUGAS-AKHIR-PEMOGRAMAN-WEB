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
$admin_name = $_SESSION['admin_nama'] ?? $_SESSION['admin_username'] ?? 'Admin BloomCraft';
$logout_url = file_exists(__DIR__ . '/logout.php') ? 'logout.php' : '../logout.php';
$home_url = file_exists(__DIR__ . '/../index.php') ? '../index.php' : '../beranda.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permintaan Custom Bouquet | BloomCraft Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css?v=19">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body.admin-body {
            background-color: #FCE9E9 !important;
            background-image:
                radial-gradient(circle at 82% 85%, rgba(199, 77, 77, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 18% 15%, rgba(139, 30, 30, 0.14) 0%, transparent 50%),
                linear-gradient(135deg, #FCE9E9 0%, #FDEFEF 55%, #F8D7D7 100%) !important;
        }

        .admin-topbar,
        .topbar,
        header.admin-header {
            display: none !important;
        }

        .bloom-exact-topbar {
            position: sticky;
            top: 0;
            z-index: 985;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            gap: 10px;
            min-height: 60px;
            padding: 8px 18px;
            background: linear-gradient(90deg, #F9E3E3 0%, #FCE9E9 52%, #F6D8D8 100%);
            border-bottom: 1.5px solid rgba(156, 52, 52, 0.24);
            box-shadow: 0 4px 14px -6px rgba(81, 16, 16, 0.14);
        }

        .bloom-exact-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        /* Tombol 3 garis miring & berubah merah marun (tanpa pernah menjadi X) */
        .bloom-exact-burger {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            border: 1.5px solid rgba(156, 52, 52, 0.28);
            background: rgba(255, 245, 245, 0.78);
            color: #4D0E0E;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4.5px;
            padding: 0;
            cursor: pointer;
            transition: background 0.28s ease, border-color 0.28s ease, transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s ease;
        }

        .bloom-exact-burger .burger-line {
            display: block;
            width: 17px;
            height: 2px;
            border-radius: 99px;
            background-color: #4D0E0E;
            transition: width 0.28s ease, background-color 0.25s ease;
        }

        .bloom-exact-burger:hover,
        .bloom-exact-burger.is-active,
        .bloom-exact-burger:focus-visible {
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%) !important;
            border-color: #8B1E1E !important;
            transform: rotate(-10deg) scale(1.05) !important;
            box-shadow: 0 8px 18px -4px rgba(139, 30, 30, 0.38) !important;
            outline: none;
        }

        .bloom-exact-burger:hover .burger-line,
        .bloom-exact-burger.is-active .burger-line,
        .bloom-exact-burger:focus-visible .burger-line {
            background-color: #FFF5F5 !important;
        }

        .bloom-exact-burger:hover .burger-line:nth-child(2),
        .bloom-exact-burger.is-active .burger-line:nth-child(2) {
            width: 12px;
        }

        .bloom-exact-burger:active {
            transform: scale(0.93) !important;
        }

        .bloom-exact-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #4D0E0E;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.35px;
            text-decoration: none;
            line-height: 1.1;
            white-space: nowrap;
            transition: transform 0.25s ease, color 0.25s ease;
        }

        .bloom-exact-brand:hover {
            transform: translateX(2px);
            color: #8B1E1E;
        }

        .bloom-exact-brand i {
            color: #871B1B;
            font-size: 20px;
            transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .bloom-exact-brand:hover i {
            transform: rotate(20deg) scale(1.1);
        }

        .bloom-exact-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .bloom-exact-site-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1.5px solid rgba(156, 52, 52, 0.30);
            background: rgba(255, 246, 246, 0.78);
            color: #4D0E0E;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.28s cubic-bezier(0.34, 1.45, 0.64, 1), box-shadow 0.25s ease;
        }

        .bloom-exact-site-btn:hover {
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%) !important;
            border-color: #8B1E1E !important;
            color: #FFF7F7 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px -4px rgba(139, 30, 30, 0.36) !important;
        }

        .bloom-exact-divider {
            width: 1.5px;
            height: 20px;
            background: rgba(156, 52, 52, 0.22);
        }

        .bloom-exact-user {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #822525;
            font-size: 13.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: transform 0.25s ease, color 0.25s ease;
        }

        .bloom-exact-user:hover {
            color: #511010;
            transform: translateY(-1px);
        }

        .bloom-exact-user i {
            color: #B84242;
            font-size: 16px;
        }

        .bloom-exact-logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 14px;
            border: 1.5px solid rgba(156, 52, 52, 0.26);
            background: rgba(232, 186, 186, 0.62);
            color: #4D0E0E;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.25s ease, color 0.25s ease, transform 0.28s cubic-bezier(0.34, 1.45, 0.64, 1), box-shadow 0.25s ease;
        }

        .bloom-exact-logout-btn:hover {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%) !important;
            color: #FFF7F7 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 16px -4px rgba(81, 16, 16, 0.36) !important;
        }

        #adminSidebar {
            transition: width 0.32s cubic-bezier(0.22, 1, 0.36, 1), transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease !important;
        }

        body.sidebar-collapsed #adminSidebar {
            width: 0 !important;
            min-width: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            overflow: hidden !important;
            opacity: 0 !important;
            border: none !important;
        }

        body.sidebar-collapsed .admin-main {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        #adminSidebar.bloom-sidebar-forced-open {
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            position: fixed !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 265px !important;
            max-width: 82vw !important;
            z-index: 980 !important;
            transform: translateX(0) !important;
            visibility: visible !important;
            opacity: 1 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            background: linear-gradient(180deg, rgba(252, 234, 234, 0.96) 0%, rgba(248, 223, 223, 0.97) 100%) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border-radius: 0 !important;
            box-shadow: 6px 0 24px -8px rgba(81, 16, 16, 0.16) !important;
        }

        #adminSidebar.bloom-sidebar-forced-open .sidebar-menu {
            width: 100% !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
            box-sizing: border-box !important;
        }

        #adminSidebar.bloom-sidebar-forced-open .sidebar-menu a {
            white-space: normal !important;
            line-height: 1.35 !important;
            padding: 11px 16px !important;
            font-size: 14.5px !important;
            gap: 12px !important;
            box-sizing: border-box !important;
            max-width: 100% !important;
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

        @keyframes flowerFloat {
            0%, 100% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(8deg) scale(1.05); }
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
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: customFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .custom-admin-header:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -8px rgba(81, 16, 16, 0.16);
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

        .custom-header-flower {
            position: absolute;
            right: 185px;
            bottom: -14px;
            font-size: 86px;
            color: rgba(199, 77, 77, 0.11);
            pointer-events: none;
            animation: flowerFloat 6s ease-in-out infinite;
        }

        .custom-admin-header h1 {
            color: #511010;
            font-size: clamp(20px, 2.2vw, 25px);
            font-weight: 800;
            letter-spacing: -0.4px;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }

        .custom-admin-header p {
            color: #8B1E1E;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.5;
            margin: 0;
            position: relative;
            z-index: 1;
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
            position: relative;
            z-index: 1;
            transition: transform 0.25s ease, background 0.25s ease;
            animation: badgePulse 3.2s ease-in-out infinite;
        }

        .custom-summary-pill:hover {
            transform: translateY(-2px) scale(1.02);
            background: rgba(248, 214, 214, 0.96);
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

        @media (max-width: 960px) {
            .bloom-exact-user,
            .bloom-exact-divider {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .bloom-exact-topbar {
                padding: 8px 10px;
                gap: 6px;
            }

            .bloom-exact-brand {
                font-size: 15px;
                gap: 6px;
            }

            .bloom-exact-right {
                gap: 6px;
            }

            .bloom-exact-site-btn,
            .bloom-exact-logout-btn {
                padding: 6px 10px;
                font-size: 11.5px;
            }

            .bloom-exact-user,
            .bloom-exact-divider {
                display: none;
            }

            #adminSidebar.bloom-sidebar-forced-open {
                width: 265px !important;
                max-width: 82vw !important;
            }

            .custom-admin-header {
                padding: 18px 16px;
                border-radius: 18px;
            }

            .custom-header-flower {
                right: 16px;
                font-size: 64px;
            }

            .custom-admin-card {
                padding: 14px;
                border-radius: 18px;
            }
        }

        .admin-top-inline-menu {
            display: none;
            width: 100%;
            margin-bottom: 16px;
        }

        .admin-top-inline-menu.is-open {
            display: block !important;
        }
    </style>
</head>

<body class="admin-body">

<div class="page-transition-overlay" id="customPageTransition" aria-hidden="true"></div>

<header class="bloom-exact-topbar">
    <div class="bloom-exact-left">
        <button type="button" class="bloom-exact-burger" id="bloomExactBurgerBtn" aria-label="Buka atau tutup sidebar" aria-expanded="false">
            <span class="burger-line"></span>
            <span class="burger-line"></span>
            <span class="burger-line"></span>
        </button>
        <a href="dashboard.php" class="bloom-exact-brand">
            <i class="fa-solid fa-spa"></i>
            <span>BloomCraft Admin</span>
        </a>
    </div>

    <div class="bloom-exact-right">
        <a href="<?= e($home_url); ?>" target="_blank" rel="noopener noreferrer" class="bloom-exact-site-btn">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>Lihat Website</span>
        </a>
        <span class="bloom-exact-divider" aria-hidden="true"></span>
        <span class="bloom-exact-user">
            <i class="fa-solid fa-circle-user"></i>
            <span><?= e($admin_name); ?></span>
        </span>
        <a href="<?= e($logout_url); ?>" class="bloom-exact-logout-btn" id="bloomExactLogoutBtn">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </a>
    </div>
</header>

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
                <i class="fa-solid fa-spa custom-header-flower" aria-hidden="true"></i>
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
    const burgerBtn = document.getElementById('bloomExactBurgerBtn');
    const sidebar = document.getElementById('adminSidebar');
    const topbar = document.querySelector('.bloom-exact-topbar');

    function syncSidebarOffset() {
        if (!sidebar || !topbar) return;
        const h = Math.round(topbar.getBoundingClientRect().height);
        sidebar.style.setProperty('top', h + 'px', 'important');
    }

    function setSidebarState(isOpen) {
        if (!sidebar || !burgerBtn) return;
        syncSidebarOffset();
        sidebar.classList.toggle('bloom-sidebar-forced-open', isOpen);
        sidebar.classList.toggle('active', isOpen);
        sidebar.classList.toggle('open', isOpen);
        sidebar.classList.toggle('show', isOpen);
        document.body.classList.toggle('sidebar-open', isOpen);
        burgerBtn.classList.toggle('is-active', isOpen);
        burgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    syncSidebarOffset();
    window.addEventListener('resize', syncSidebarOffset, { passive: true });

    if (burgerBtn && sidebar) {
        burgerBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (window.innerWidth > 960) {
                const collapsed = document.body.classList.toggle('sidebar-collapsed');
                burgerBtn.classList.toggle('is-active', collapsed);
                burgerBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            } else {
                const isOpen = !sidebar.classList.contains('bloom-sidebar-forced-open');
                setSidebarState(isOpen);
            }
        });

        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 960) {
                    setSidebarState(false);
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (!sidebar.classList.contains('bloom-sidebar-forced-open')) return;
            if (!sidebar.contains(e.target) && !burgerBtn.contains(e.target)) {
                setSidebarState(false);
            }
        });
    }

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

    const mainEl = document.querySelector('main.admin-main');
    if (burgerBtn && mainEl) {
        let inlineBar = document.getElementById('adminTopInlineMenu');
        if (!inlineBar) {
            inlineBar = document.createElement('div');
            inlineBar.className = 'admin-top-inline-menu';
            inlineBar.id = 'adminTopInlineMenu';
            inlineBar.setAttribute('aria-label', 'Menu Navigasi Admin');
            inlineBar.setAttribute('aria-hidden', 'true');
        }
        let inlineInner = inlineBar.querySelector('#adminTopInlineMenuInner');
        if (!inlineInner) {
            inlineInner = document.createElement('div');
            inlineInner.className = 'admin-top-inline-menu-inner';
            inlineInner.id = 'adminTopInlineMenuInner';
            inlineBar.appendChild(inlineInner);
        }
        if (inlineBar.parentElement !== mainEl) {
            mainEl.insertBefore(inlineBar, mainEl.firstChild);
        }

        const currentFile = (window.location.pathname.split('/').pop() || 'custom_bouquet.php').split('?')[0];
        const menuData = [
            { href: 'dashboard.php', icon: 'fa-solid fa-gauge-high', label: 'Dashboard', match: ['dashboard.php'] },
            { href: 'produk.php', icon: 'fa-solid fa-seedling', label: 'Kelola Produk', match: ['produk.php', 'tambah_produk.php', 'edit_produk.php'] },
            { href: 'pesanan.php', icon: 'fa-solid fa-box-open', label: 'Kelola Pesanan', match: ['pesanan.php', 'detail_pesanan.php'] },
            { href: 'zona_ongkir.php', icon: 'fa-solid fa-truck-fast', label: 'Zona Ongkir', match: ['zona_ongkir.php'] },
            { href: 'verifikasi_pembayaran.php', icon: 'fa-solid fa-money-check-dollar', label: 'Verifikasi Pembayaran', match: ['verifikasi_pembayaran.php'] },
            { href: 'custom_bouquet.php', icon: 'fa-solid fa-gift', label: 'Custom Bouquet', match: ['custom_bouquet.php', 'detail_custom_bouquet.php'] }
        ];

        inlineInner.innerHTML = '';
        menuData.forEach(itemCfg => {
            const a = document.createElement('a');
            a.href = itemCfg.href;
            a.className = 'admin-top-inline-item' + (itemCfg.match.includes(currentFile) ? ' active' : '');
            a.innerHTML = `<i class="${itemCfg.icon}"></i><span>${itemCfg.label}</span>`;
            inlineInner.appendChild(a);
        });

        if (burgerBtn.dataset.customInlineBound !== '1') {
            burgerBtn.dataset.customInlineBound = '1';
            burgerBtn.addEventListener('click', function () {
                const nextOpen = !inlineBar.classList.contains('is-open');
                inlineBar.classList.toggle('is-open', nextOpen);
                inlineBar.setAttribute('aria-hidden', String(!nextOpen));
            });
        }
    }
});
</script>

</body>
</html>