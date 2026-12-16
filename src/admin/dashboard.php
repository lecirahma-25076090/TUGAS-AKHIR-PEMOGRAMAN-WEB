<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 1. TOTAL PRODUK
$q_produk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$total_produk = (int)(mysqli_fetch_assoc($q_produk)['total'] ?? 0);

// 2. TOTAL PESANAN
$q_pesanan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan");
$total_pesanan = (int)(mysqli_fetch_assoc($q_pesanan)['total'] ?? 0);

// 3. MENUNGGU VERIFIKASI
$q_verif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pembayaran WHERE LOWER(TRIM(status_pembayaran)) = 'menunggu verifikasi'");
$total_verif = (int)(mysqli_fetch_assoc($q_verif)['total'] ?? 0);

// 4. TOTAL PENDAPATAN
$q_pendapatan = mysqli_query($conn, "SELECT COALESCE(SUM(total_harga), 0) AS total FROM pesanan WHERE LOWER(TRIM(status_pesanan)) IN ('diproses', 'dikirim', 'selesai')");
$total_pendapatan = (float)(mysqli_fetch_assoc($q_pendapatan)['total'] ?? 0);

// 5. HITUNG STATUS PESANAN UNTUK GRAFIK DONAT & PROGRESS RING
$q_diproses = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE LOWER(TRIM(status_pesanan)) = 'diproses'");
$jml_diproses = (int)(mysqli_fetch_assoc($q_diproses)['total'] ?? 0);

$q_selesai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE LOWER(TRIM(status_pesanan)) = 'selesai'");
$jml_selesai = (int)(mysqli_fetch_assoc($q_selesai)['total'] ?? 0);

$jml_lainnya = max(0, $total_pesanan - ($jml_diproses + $jml_selesai));
$persen_aktif = $total_pesanan > 0 ? round((($jml_diproses + $jml_selesai) / $total_pesanan) * 100) : 100;

// 6. 5 PESANAN TERBARU
$q_terbaru = mysqli_query($conn, "
    SELECT p.*, pl.nama_pelanggan
    FROM pesanan p
    LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    ORDER BY p.tanggal_pesan DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BloomCraft</title>

    <link rel="stylesheet" href="../assets/css/admin.css?v=19">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .tren-header-controls {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tren-period-switcher {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px;
            border-radius: 999px;
            background: rgba(252, 233, 233, 0.96);
            border: 1px solid rgba(139, 30, 30, 0.24);
            position: relative;
            z-index: 6;
        }

        .tren-period-btn {
            border: none;
            background: transparent;
            color: #511010;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }

        .tren-period-btn:hover {
            background: rgba(255, 255, 255, 0.9);
            color: #8B1E1E;
        }

        .tren-period-btn.is-active {
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%);
            color: #FCE9E9;
            box-shadow: 0 4px 12px -3px rgba(139, 30, 30, 0.35);
        }
    </style>
</head>

<body class="admin-body">

    <div class="page-transition-overlay" id="pageTransitionOverlay" aria-hidden="true"></div>

    <?php include __DIR__ . '/components/navbar_admin.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>
    <div class="sidebar-backdrop" id="adminSidebarBackdrop"></div>

    <main class="admin-main">

        <!-- TOP BAR CERAH + LOTTIE + ILUSTRASI BUKET BUNGA LAVENDER -->
        <header class="floral-topbar">
            <svg class="floral-corner-svg parallax-img" data-parallax-speed="0.16" viewBox="0 0 220 220" xmlns="http://www.w3.org/2000/svg">
                <g opacity="0.65">
                    <path d="M115 30 Q140 60 155 45" stroke="#C74D4D" stroke-width="3.5" fill="none" stroke-linecap="round"/>
                    <ellipse cx="105" cy="40" rx="14" ry="7" transform="rotate(-30 105 40)" fill="#8B1E1E"/>
                    <path d="M150 25 C175 10, 200 35, 180 60 C205 80, 185 110, 155 95 C145 120, 110 110, 120 80 C95 70, 105 35, 135 45 C130 20, 155 15, 150 25 Z" fill="#C74D4D"/>
                    <circle cx="152" cy="63" r="14" fill="#511010"/>
                    <path d="M180 110 C196 100, 212 118, 198 134 C212 146, 200 164, 182 154 C176 168, 155 162, 162 144 C148 138, 154 118, 171 124 Z" fill="#8B1E1E"/>
                    <circle cx="180" cy="135" r="8" fill="#511010"/>
                    <circle cx="122" cy="122" r="9" fill="#C74D4D"/>
                    <circle cx="122" cy="122" r="4" fill="#FCE9E9"/>
                </g>
            </svg>

            <div class="luxury-title-group">
                <div class="lottie-emblem parallax-img" data-parallax-speed="0.1">
                    <lottie-player
                        src="https://assets9.lottiefiles.com/packages/lf20_touohxv0.json"
                        background="transparent"
                        speed="1"
                        style="width: 48px; height: 48px;"
                        loop
                        autoplay>
                    </lottie-player>
                </div>
                <div class="luxury-title-copy">
                    <div class="mask-text-box">
                        <span class="luxury-eyebrow mask-text-item"><i class="fa-solid fa-spa"></i> BLOOMCRAFT BOUQUET STUDIO</span>
                    </div>
                    <div class="mask-text-box">
                        <h1 class="mask-text-item" style="animation-delay: 0.12s;">Dashboard Admin</h1>
                    </div>
                    <div class="mask-text-box">
                        <p class="mask-text-item" style="animation-delay: 0.22s;">Kelola katalog buket, pantau pesanan masuk, dan verifikasi pembayaran dengan mudah.</p>
                    </div>
                </div>
            </div>

            <div class="luxury-controls">
                <div class="date-glass-pill">
                    <i class="fa-regular fa-calendar"></i>
                    <span><?= date('d M Y') ?></span>
                </div>
                <a href="tambah_produk.php" class="btn-lavender-action interactive-btn page-transition-link">
                    <i class="fa-solid fa-plus"></i> Tambah Buket
                </a>
            </div>
        </header>

        <!-- BARIS 1: 4 KARTU STATISTIK INTERAKTIF -->
        <section class="luxury-kpi-grid">
            <article class="luxury-kpi-card kpi-tint-lavender tilt-card" onclick="navigateWithBurst(event, 'produk.php')">
                <div class="kpi-top-row">
                    <div class="kpi-icon-box"><i class="fa-solid fa-seedling"></i></div>
                    <span class="kpi-chip">Katalog</span>
                </div>
                <div class="kpi-label">Total Produk Buket</div>
                <div class="kpi-value counter-num" data-target="<?= $total_produk ?>"><?= $total_produk ?></div>
                <div class="kpi-trend">
                    <span class="trend-lavender"><i class="fa-solid fa-circle-check"></i> Katalog Aktif</span>
                    <span>• Siap dipesan</span>
                </div>
            </article>

            <article class="luxury-kpi-card kpi-tint-orchid tilt-card" onclick="navigateWithBurst(event, 'pesanan.php')">
                <div class="kpi-top-row">
                    <div class="kpi-icon-box"><i class="fa-solid fa-bag-shopping"></i></div>
                    <span class="kpi-chip">Order</span>
                </div>
                <div class="kpi-label">Total Pesanan Masuk</div>
                <div class="kpi-value counter-num" data-target="<?= $total_pesanan ?>"><?= $total_pesanan ?></div>
                <div class="kpi-trend">
                    <span class="trend-orchid"><i class="fa-solid fa-arrow-trend-up"></i> Transaksi</span>
                    <span>• Semua status</span>
                </div>
            </article>

            <article class="luxury-kpi-card kpi-tint-periwinkle tilt-card" onclick="navigateWithBurst(event, 'verifikasi_pembayaran.php')">
                <div class="kpi-top-row">
                    <div class="kpi-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                    <span class="kpi-chip">Cek</span>
                </div>
                <div class="kpi-label">Menunggu Verifikasi</div>
                <div class="kpi-value counter-num" data-target="<?= $total_verif ?>"><?= $total_verif ?></div>
                <div class="kpi-trend">
                    <span class="trend-lavender"><i class="fa-solid fa-clock"></i> Antrean Cek</span>
                    <span>• Bukti transfer</span>
                </div>
            </article>

            <article class="luxury-kpi-card kpi-tint-fuchsia tilt-card" onclick="spawnFlowerBurst(event)">
                <div class="kpi-top-row">
                    <div class="kpi-icon-box"><i class="fa-solid fa-wallet"></i></div>
                    <span class="kpi-chip">Omzet</span>
                </div>
                <div class="kpi-label">Total Pendapatan</div>
                <div class="kpi-value is-money">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
                <div class="kpi-trend">
                    <span class="trend-orchid"><i class="fa-solid fa-sparkles"></i> Terverifikasi</span>
                    <span>• Omzet toko</span>
                </div>
            </article>
        </section>

        <!-- BARIS 2: GRAFIK BATANG & GRAFIK DONAT LAVENDER -->
        <section class="luxury-charts-grid">
            <div class="glass-panel">
                <div class="panel-top">
                    <div class="panel-title">
                        <i class="fa-solid fa-chart-column"></i>
                        <span>Tren Penjualan & Target</span>
                    </div>
                    <div class="tren-header-controls">
                        <div class="tren-period-switcher" role="group" aria-label="Filter periode tren penjualan">
                            <button type="button" class="tren-period-btn is-active" data-period="mingguan" aria-pressed="true">Perminggu</button>
                            <button type="button" class="tren-period-btn" data-period="bulanan" aria-pressed="false">Perbulan</button>
                            <button type="button" class="tren-period-btn" data-period="tahunan" aria-pressed="false">Pertahun</button>
                        </div>
                        <div class="chart-legend-inline">
                            <span><i class="legend-dot" style="background:#8B1E1E;"></i><span id="trenLegendPrimary">Omzet Mingguan</span></span>
                            <span><i class="legend-dot" style="background:#C74D4D;"></i><span id="trenLegendTarget">Target Mingguan</span></span>
                        </div>
                    </div>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="bloomBarChart"></canvas>
                </div>
            </div>

            <div class="glass-panel">
                <div class="panel-top">
                    <div class="panel-title">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Rincian Status Pesanan</span>
                    </div>
                </div>
                <div class="doughnut-flex">
                    <div class="doughnut-box">
                        <canvas id="bloomDoughnutChart"></canvas>
                        <div class="doughnut-center-text">
                            <strong><?= $total_pesanan ?> Order</strong>
                            <span>Total</span>
                        </div>
                    </div>
                    <div class="breakdown-list">
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#8B1E1E;"></span>
                                <span>Diproses</span>
                            </div>
                            <strong><?= $jml_diproses ?></strong>
                        </div>
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#511010;"></span>
                                <span>Selesai</span>
                            </div>
                            <strong><?= $jml_selesai ?></strong>
                        </div>
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#C74D4D;"></span>
                                <span>Verifikasi</span>
                            </div>
                            <strong><?= $total_verif ?></strong>
                        </div>
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#FCE9E9;"></span>
                                <span>Lainnya</span>
                            </div>
                            <strong><?= $jml_lainnya ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BARIS 3: RING OVERVIEW + TABEL 5 PESANAN TERBARU -->
        <section class="luxury-bottom-grid">
            <div class="glass-panel overview-ring-card">
                <div>
                    <div class="panel-title">
                        <i class="fa-solid fa-spa"></i>
                        <span>Performa Pesanan</span>
                    </div>
                    <div class="ring-row">
                        <div class="progress-ring-wrap">
                            <svg viewBox="0 0 116 116">
                                <circle class="ring-bg" cx="58" cy="58" r="48"></circle>
                                <circle class="ring-fill" id="perfRing" cx="58" cy="58" r="48"></circle>
                            </svg>
                            <div class="ring-label">
                                <strong><?= $persen_aktif ?>%</strong>
                                <span>Diproses</span>
                            </div>
                        </div>
                        <div class="ring-metrics">
                            <div class="ring-metric-item">
                                <strong><?= $jml_diproses + $jml_selesai ?> Pesanan</strong>
                                <span>Telah dikonfirmasi</span>
                            </div>
                            <div class="ring-metric-item">
                                <strong><?= $total_produk ?> Varian</strong>
                                <span>Buket tersedia</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="floral-quote-box">
                    <span>❀</span>
                    <p>"Handcrafted Bouquets,<br>Blooming In Crimson."</p>
                </div>
            </div>

            <!-- Panel Tabel 5 Pesanan Terbaru -->
            <div class="glass-panel">
                <div class="table-filter-bar">
                    <div class="panel-title">
                        <i class="fa-solid fa-receipt"></i>
                        <span>5 Pesanan Terbaru</span>
                    </div>
                    <div class="table-toolbar-actions">
                        <div class="glass-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="liveSearchOrder" placeholder="Cari kode / pelanggan...">
                        </div>
                        <a href="pesanan.php" class="btn-detail-order interactive-btn page-transition-link">
                            Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="dashboard-table-wrapper">
                    <table class="dashboard-table" id="recentOrdersTable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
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
                                    <?php
                                    $status = strtolower(trim($row['status_pesanan'] ?? ''));
                                    $status_class = preg_replace('/[^a-z0-9-]/', '-', str_replace(' ', '-', $status));
                                    $kode_pesanan = htmlspecialchars($row['kode_pesanan'] ?? '-');
                                    $nama_buket_tampil = htmlspecialchars($row['nama_produk'] ?? ($row['kode_pesanan'] ?? 'Buket Signature'));
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <button type="button"
                                                class="order-code bouquet-trigger-btn"
                                                data-bouquet-name="<?= $nama_buket_tampil ?>"
                                                data-bouquet-code="<?= $kode_pesanan ?>"
                                                title="Klik untuk melihat kata-kata & bahan buket">
                                                <?= $kode_pesanan ?>
                                            </button>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($row['tanggal_pesan'] ?? '-') ?></td>
                                        <td class="order-price">Rp <?= number_format((float)$row['total_harga'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="order-status status-<?= htmlspecialchars($status_class) ?>">
                                                <?= htmlspecialchars($row['status_pesanan'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>" class="btn-detail-order interactive-btn page-transition-link">
                                                Detail <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align:center; padding: 28px;">Belum ada pesanan masuk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <footer class="dashboard-footer">
            <span><i class="fa-solid fa-spa"></i> BloomCraft Admin</span>
            <span>Panel Pengelolaan Toko</span>
        </footer>

    </main>

    <!-- POP-UP DETAIL BUKET (KATA-KATA & BAHAN BUKET) -->
    <div class="bouquet-popup-backdrop" id="bouquetPopupModal" aria-hidden="true">
        <div class="bouquet-popup-card" role="dialog" aria-modal="true" aria-labelledby="bouquetPopupTitle">
            <button type="button" class="bouquet-popup-close" id="closeBouquetPopup" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="bouquet-popup-badge"><i class="fa-solid fa-seedling"></i> Detail Rangkaian Buket</div>
            <h2 id="bouquetPopupTitle" class="bouquet-popup-title">Nama Buket</h2>
            <p class="bouquet-popup-code" id="bouquetPopupCode">Kode: -</p>

            <div class="bouquet-popup-section">
                <h3><i class="fa-solid fa-quote-left"></i> Kata-Kata Buket</h3>
                <blockquote class="bouquet-popup-quote" id="bouquetPopupQuote">
                    "Setiap tangkai dirangkai dengan kehangatan untuk menyampaikan rasa yang tak terucap."
                </blockquote>
            </div>

            <div class="bouquet-popup-section">
                <h3><i class="fa-solid fa-leaf"></i> Bahan-Bahan Buket</h3>
                <ul class="bouquet-popup-materials" id="bouquetPopupMaterials"></ul>
            </div>
        </div>
    </div>

    <script>
    function spawnFlowerBurst(e) {
        const flowers = ['✿', '❀', '❁', '✾'];
        for (let i = 0; i < 4; i++) {
            const petal = document.createElement('span');
            petal.className = 'click-flower-burst';
            petal.textContent = flowers[Math.floor(Math.random() * flowers.length)];
            const offsetX = (Math.random() - 0.5) * 40;
            const offsetY = (Math.random() - 0.5) * 20;
            petal.style.left = (e.clientX + offsetX) + 'px';
            petal.style.top = (e.clientY + offsetY) + 'px';
            petal.style.color = i % 2 === 0 ? '#C74D4D' : '#8B1E1E';
            document.body.appendChild(petal);
            setTimeout(() => petal.remove(), 750);
        }
    }

    function navigateWithBurst(e, url) {
        spawnFlowerBurst(e);
        const overlay = document.getElementById('pageTransitionOverlay');
        if (overlay) overlay.classList.add('is-leaving');
        setTimeout(() => { window.location.href = url; }, 260);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('pageTransitionOverlay');
        if (overlay) {
            requestAnimationFrame(() => {
                overlay.classList.remove('is-active');
            });
        }

        document.querySelectorAll('a.page-transition-link').forEach(link => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('http') || e.metaKey || e.ctrlKey) return;
                e.preventDefault();
                if (overlay) overlay.classList.add('is-leaving');
                setTimeout(() => { window.location.href = href; }, 240);
            });
        });

        const skelItems = document.querySelectorAll('.kpi-value, #recentOrdersTable tbody td');
        skelItems.forEach(el => el.classList.add('is-skeleton'));
        setTimeout(() => {
            skelItems.forEach(el => el.classList.remove('is-skeleton'));
        }, 450);

        document.querySelectorAll('.tilt-card').forEach(card => {
            card.addEventListener('mousemove', function (e) {
                if (window.innerWidth <= 900) return;
                const rect = this.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                this.style.transform = `perspective(700px) rotateX(${(-y * 8).toFixed(1)}deg) rotateY(${(x * 8).toFixed(1)}deg) translateY(-6px)`;
            });
            card.addEventListener('mouseleave', function () {
                this.style.transform = '';
            });
        });

        document.querySelectorAll('.interactive-btn, .admin-view-site, .admin-logout-btn, .sidebar-menu a').forEach(btn => {
            btn.addEventListener('click', function (e) {
                spawnFlowerBurst(e);
            });
        });

        const parallaxEls = document.querySelectorAll('.parallax-img');
        function updateParallax() {
            const scrollY = window.scrollY || window.pageYOffset || 0;
            parallaxEls.forEach(el => {
                const speed = parseFloat(el.getAttribute('data-parallax-speed') || '0.12');
                const offsetY = Math.min(40, scrollY * speed);
                el.style.setProperty('--parallax-y', `${offsetY.toFixed(1)}px`);
            });
        }
        window.addEventListener('scroll', updateParallax, { passive: true });
        updateParallax();

        const ring = document.getElementById('perfRing');
        if (ring) {
            const pct = <?= (int)$persen_aktif ?>;
            const circumference = 301.59;
            ring.style.strokeDashoffset = circumference - (pct / 100) * circumference;
        }

        const trenPeriodData = {
            mingguan: {
                legendPrimary: 'Omzet Mingguan',
                legendTarget: 'Target Mingguan',
                labels: ['Mgg 1', 'Mgg 2', 'Mgg 3', 'Mgg 4'],
                sales: [1450, 1820, 1640, <?= max(255, (int)round($total_pendapatan / 1000)) ?>],
                targets: [1500, 1750, 1750, 2000]
            },
            bulanan: {
                legendPrimary: 'Omzet Bulanan',
                legendTarget: 'Target Bulanan',
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                sales: [3200, 3500, 3900, 4100, 4600, 4400, 4200, 5100, 4850, 6300, 5900, <?= max(255, (int)round($total_pendapatan / 1000)) ?>],
                targets: [3500, 3500, 4000, 4000, 4500, 4500, 4500, 5000, 5000, 6000, 6000, 7000]
            },
            tahunan: {
                legendPrimary: 'Omzet Tahunan',
                legendTarget: 'Target Tahunan',
                labels: ['2022', '2023', '2024', '2025', '2026'],
                sales: [28500, 39200, 48600, 56400, <?= max(255, (int)round($total_pendapatan / 1000)) ?>],
                targets: [30000, 40000, 48000, 55000, 62000]
            }
        };

        const barCtx = document.getElementById('bloomBarChart');
        let bloomBarChartInstance = null;
        if (barCtx) {
            bloomBarChartInstance = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: trenPeriodData.mingguan.labels.slice(),
                    datasets: [
                        {
                            label: trenPeriodData.mingguan.legendPrimary,
                            data: trenPeriodData.mingguan.sales.slice(),
                            backgroundColor: '#8B1E1E',
                            borderRadius: 7,
                            barPercentage: 0.65
                        },
                        {
                            label: trenPeriodData.mingguan.legendTarget,
                            data: trenPeriodData.mingguan.targets.slice(),
                            backgroundColor: '#C74D4D',
                            borderRadius: 7,
                            barPercentage: 0.65
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#8B1E1E', callback: v => 'Rp ' + v + 'k' },
                            grid: { color: 'rgba(139, 30, 30, 0.14)' }
                        },
                        x: {
                            ticks: { color: '#8B1E1E' },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const legendPrimaryEl = document.getElementById('trenLegendPrimary');
        const legendTargetEl = document.getElementById('trenLegendTarget');
        document.querySelectorAll('.tren-period-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                const periodKey = this.dataset.period;
                const cfg = trenPeriodData[periodKey];
                if (!cfg) return;

                document.querySelectorAll('.tren-period-btn').forEach(b => {
                    const active = b === this;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', String(active));
                });

                if (legendPrimaryEl) legendPrimaryEl.textContent = cfg.legendPrimary;
                if (legendTargetEl) legendTargetEl.textContent = cfg.legendTarget;

                const chartObj = bloomBarChartInstance || (window.Chart && Chart.getChart && Chart.getChart('bloomBarChart'));
                if (chartObj) {
                    chartObj.data.labels = cfg.labels.slice();
                    chartObj.data.datasets[0].label = cfg.legendPrimary;
                    chartObj.data.datasets[0].data = cfg.sales.slice();
                    chartObj.data.datasets[1].label = cfg.legendTarget;
                    chartObj.data.datasets[1].data = cfg.targets.slice();
                    chartObj.update();
                }
            }, true);
        });

        const doughnutCtx = document.getElementById('bloomDoughnutChart');
        if (doughnutCtx) {
            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Diproses', 'Selesai', 'Verifikasi', 'Lainnya'],
                    datasets: [{
                        data: [
                            <?= max(1, $jml_diproses) ?>,
                            <?= $jml_selesai ?>,
                            <?= $total_verif ?>,
                            <?= $jml_lainnya ?>
                        ],
                        backgroundColor: ['#8B1E1E', '#511010', '#C74D4D', '#FCE9E9'],
                        borderWidth: 2,
                        borderColor: '#FCE9E9',
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: { legend: { display: false } }
                }
            });
        }

        const searchInput = document.getElementById('liveSearchOrder');
        if (searchInput) {
            searchInput.addEventListener('keyup', function () {
                const keyword = this.value.toLowerCase();
                document.querySelectorAll('#recentOrdersTable tbody tr').forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }

        const bouquetPresets = [
            {
                quote: '"Mekar hangat penuh cinta—hadiah kecil untuk mengatakan bahwa kamu selalu berarti."',
                materials: ['Fresh Rose Merah 5 tangkai', 'Baby’s Breath Putih', 'Daun Eucalyptus Silver Dollar', 'Kertas Wrapping Blush', 'Pita Satin Crimson']
            },
            {
                quote: '"Lembut, tulus, dan menawan—dirangkai khusus untuk menemani momen istimewa hari ini."',
                materials: ['Mawar Rose & Blush', 'Carnation Lembut', 'Dried Ruscus', 'Wrapping Kraft Premium', 'Kartu Ucapan Kaligrafi']
            },
            {
                quote: '"Keindahan yang bertahan lebih lama—simbol apresiasi dan kasih sayang yang tak lekang waktu."',
                materials: ['Bunga Kering Caspea & Bunny Tail', 'Mawar Kering Nuansa Rose', 'Daun Pakis Kering', 'Wrapping Spunbond Lembut', 'Tali Rami & Pita Beludru']
            }
        ];

        const modalEl = document.getElementById('bouquetPopupModal');
        const closeModalBtn = document.getElementById('closeBouquetPopup');
        const titleEl = document.getElementById('bouquetPopupTitle');
        const codeEl = document.getElementById('bouquetPopupCode');
        const quoteEl = document.getElementById('bouquetPopupQuote');
        const materialsEl = document.getElementById('bouquetPopupMaterials');

        function openBouquetPopup(trigger) {
            if (!modalEl) return;
            const name = trigger.getAttribute('data-bouquet-name') || trigger.textContent.trim() || 'Buket BloomCraft';
            const code = trigger.getAttribute('data-bouquet-code') || '-';
            const customQuote = trigger.getAttribute('data-bouquet-quote');
            const customMaterials = trigger.getAttribute('data-bouquet-materials');

            const idx = Math.abs(name.split('').reduce((acc, ch) => acc + ch.charCodeAt(0), 0)) % bouquetPresets.length;
            const preset = bouquetPresets[idx];

            titleEl.textContent = name;
            codeEl.textContent = code !== '-' ? 'Kode / Referensi: ' + code : 'Koleksi Buket BloomCraft';
            quoteEl.textContent = customQuote ? `"${customQuote}"` : preset.quote;

            const listItems = customMaterials
                ? customMaterials.split(',').map(s => s.trim()).filter(Boolean)
                : preset.materials;

            materialsEl.innerHTML = listItems.map(item => `<li><i class="fa-solid fa-check"></i><span>${item}</span></li>`).join('');
            modalEl.classList.add('is-open');
            modalEl.setAttribute('aria-hidden', 'false');
        }

        function closeBouquetPopup() {
            if (!modalEl) return;
            modalEl.classList.remove('is-open');
            modalEl.setAttribute('aria-hidden', 'true');
        }

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('.bouquet-trigger-btn, [data-bouquet-popup]');
            if (trigger) {
                e.preventDefault();
                e.stopPropagation();
                openBouquetPopup(trigger);
            } else if (e.target === modalEl) {
                closeBouquetPopup();
            }
        });

        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', closeBouquetPopup);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeBouquetPopup();
        });
    });
    </script>

</body>
</html>