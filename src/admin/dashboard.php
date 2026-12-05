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

    <link rel="stylesheet" href="../assets/css/admin.css?v=10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="admin-body">

    <?php include __DIR__ . '/components/navbar_admin.php'; ?>
    <?php include __DIR__ . '/components/sidebar.php'; ?>

    <main class="admin-main">

        <!-- TOP BAR CERAH + LOTTIE + ILUSTRASI BUKET BUNGA LAVENDER -->
        <header class="floral-topbar">
            <!-- Ilustrasi Buket Bunga Lavender & Orchid di Pojok Kanan Atas -->
            <svg class="floral-corner-svg" viewBox="0 0 220 220" xmlns="http://www.w3.org/2000/svg">
                <g opacity="0.55">
                    <path d="M115 30 Q140 60 155 45" stroke="#a78bfa" stroke-width="3.5" fill="none" stroke-linecap="round"/>
                    <ellipse cx="105" cy="40" rx="14" ry="7" transform="rotate(-30 105 40)" fill="#c4b5fd"/>
                    <path d="M150 25 C175 10, 200 35, 180 60 C205 80, 185 110, 155 95 C145 120, 110 110, 120 80 C95 70, 105 35, 135 45 C130 20, 155 15, 150 25 Z" fill="#8b5cf6"/>
                    <circle cx="152" cy="63" r="14" fill="#7c3aed"/>
                    <path d="M180 110 C196 100, 212 118, 198 134 C212 146, 200 164, 182 154 C176 168, 155 162, 162 144 C148 138, 154 118, 171 124 Z" fill="#db2777"/>
                    <circle cx="180" cy="135" r="8" fill="#fce7f3"/>
                    <circle cx="122" cy="122" r="9" fill="#d946ef"/>
                    <circle cx="122" cy="122" r="4" fill="#fff"/>
                </g>
            </svg>

            <div class="luxury-title-group">
                <div class="lottie-emblem">
                    <lottie-player
                        src="https://assets9.lottiefiles.com/packages/lf20_touohxv0.json"
                        background="transparent"
                        speed="1"
                        style="width: 48px; height: 48px;"
                        loop
                        autoplay>
                    </lottie-player>
                </div>
                <div>
                    <span class="luxury-eyebrow"><i class="fa-solid fa-spa"></i> BLOOMCRAFT BOUQUET STUDIO</span>
                    <h1>Dashboard Admin</h1>
                    <p>Kelola katalog buket, pantau pesanan masuk, dan verifikasi pembayaran dengan mudah.</p>
                </div>
            </div>

            <div class="luxury-controls">
                <div class="date-glass-pill">
                    <i class="fa-regular fa-calendar"></i>
                    <span><?= date('d M Y') ?></span>
                </div>
                <a href="tambah_produk.php" class="btn-lavender-action interactive-btn">
                    <i class="fa-solid fa-plus"></i> Tambah Buket
                </a>
            </div>
        </header>

        <!-- BARIS 1: 4 KARTU STATISTIK INTERAKTIF -->
        <section class="luxury-kpi-grid">
            <article class="luxury-kpi-card kpi-tint-lavender tilt-card" onclick="navigateWithBurst(event, 'produk.php')">
                <div class="kpi-icon-box"><i class="fa-solid fa-seedling"></i></div>
                <div class="kpi-label">Total Produk Buket</div>
                <div class="kpi-value counter-num" data-target="<?= $total_produk ?>"><?= $total_produk ?></div>
                <div class="kpi-trend">
                    <span class="trend-lavender"><i class="fa-solid fa-circle-check"></i> Katalog Aktif</span>
                    <span>• Siap dipesan</span>
                </div>
            </article>

            <article class="luxury-kpi-card kpi-tint-orchid tilt-card" onclick="navigateWithBurst(event, 'pesanan.php')">
                <div class="kpi-icon-box"><i class="fa-solid fa-bag-shopping"></i></div>
                <div class="kpi-label">Total Pesanan Masuk</div>
                <div class="kpi-value counter-num" data-target="<?= $total_pesanan ?>"><?= $total_pesanan ?></div>
                <div class="kpi-trend">
                    <span class="trend-orchid"><i class="fa-solid fa-arrow-trend-up"></i> Transaksi</span>
                    <span>• Semua status</span>
                </div>
            </article>

            <article class="luxury-kpi-card kpi-tint-periwinkle tilt-card" onclick="navigateWithBurst(event, 'verifikasi_pembayaran.php')">
                <div class="kpi-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="kpi-label">Menunggu Verifikasi</div>
                <div class="kpi-value counter-num" data-target="<?= $total_verif ?>"><?= $total_verif ?></div>
                <div class="kpi-trend">
                    <span class="trend-lavender"><i class="fa-solid fa-clock"></i> Antrean Cek</span>
                    <span>• Bukti transfer</span>
                </div>
            </article>

            <article class="luxury-kpi-card kpi-tint-fuchsia tilt-card" onclick="spawnFlowerBurst(event)">
                <div class="kpi-icon-box"><i class="fa-solid fa-wallet"></i></div>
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
                    <div class="chart-legend-inline">
                        <span><i class="legend-dot" style="background:#7c3aed;"></i>Omzet Harian</span>
                        <span><i class="legend-dot" style="background:#f472b6;"></i>Target Buket</span>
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
                                <span class="legend-dot" style="background:#7c3aed;"></span>
                                <span>Diproses</span>
                            </div>
                            <strong><?= $jml_diproses ?></strong>
                        </div>
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#4f46e5;"></span>
                                <span>Selesai</span>
                            </div>
                            <strong><?= $jml_selesai ?></strong>
                        </div>
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#db2777;"></span>
                                <span>Verifikasi</span>
                            </div>
                            <strong><?= $total_verif ?></strong>
                        </div>
                        <div class="breakdown-item">
                            <div class="breakdown-left">
                                <span class="legend-dot" style="background:#c026d3;"></span>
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
                    <p>"Handcrafted Bouquets,<br>Blooming In Lavender."</p>
                </div>
            </div>

            <!-- Panel Tabel 5 Pesanan Terbaru -->
            <div class="glass-panel">
                <div class="table-filter-bar">
                    <div class="panel-title">
                        <i class="fa-solid fa-receipt"></i>
                        <span>5 Pesanan Terbaru</span>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                        <div class="glass-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="liveSearchOrder" placeholder="Cari kode / pelanggan...">
                        </div>
                        <a href="pesanan.php" class="btn-detail-order interactive-btn">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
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
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><span class="order-code"><?= htmlspecialchars($row['kode_pesanan'] ?? '-') ?></span></td>
                                        <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($row['tanggal_pesan'] ?? '-') ?></td>
                                        <td class="order-price">Rp <?= number_format((float)$row['total_harga'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="order-status status-<?= htmlspecialchars($status_class) ?>">
                                                <?= htmlspecialchars($row['status_pesanan'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="detail_pesanan.php?id=<?= (int)$row['id_pesanan'] ?>" class="btn-detail-order interactive-btn">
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

    <!-- Interaktivitas Lengkap: Skeleton, 3D Tilt, Floral Click Burst, Chart.js & Search -->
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
            petal.style.color = i % 2 === 0 ? '#7c3aed' : '#db2777';
            document.body.appendChild(petal);
            setTimeout(() => petal.remove(), 750);
        }
    }

    function navigateWithBurst(e, url) {
        spawnFlowerBurst(e);
        setTimeout(() => { window.location.href = url; }, 220);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('adminSidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        if (toggle && sidebar) {
            toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
        }

        // Skeleton Screen saat load (450ms)
        const skelItems = document.querySelectorAll('.kpi-value, #recentOrdersTable tbody td');
        skelItems.forEach(el => el.classList.add('is-skeleton'));
        setTimeout(() => {
            skelItems.forEach(el => el.classList.remove('is-skeleton'));
        }, 450);

        // Efek 3D Tilt Interaktif
        document.querySelectorAll('.tilt-card').forEach(card => {
            card.addEventListener('mousemove', function (e) {
                const rect = this.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                this.style.transform = `perspective(700px) rotateX(${(-y * 8).toFixed(1)}deg) rotateY(${(x * 8).toFixed(1)}deg) translateY(-6px)`;
            });
            card.addEventListener('mouseleave', function () {
                this.style.transform = '';
            });
        });

        // Efek Kelopak Bunga saat tombol diklik
        document.querySelectorAll('.interactive-btn, .admin-view-site, .admin-logout-btn, .sidebar-menu a').forEach(btn => {
            btn.addEventListener('click', function (e) {
                spawnFlowerBurst(e);
            });
        });

        // Progress Ring SVG
        const ring = document.getElementById('perfRing');
        if (ring) {
            const pct = <?= (int)$persen_aktif ?>;
            const circumference = 301.59;
            ring.style.strokeDashoffset = circumference - (pct / 100) * circumference;
        }

        // Bar Chart Lavender & Rose Orchid
        const barCtx = document.getElementById('bloomBarChart');
        if (barCtx) {
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [
                        {
                            label: 'Omzet Harian',
                            data: [150, 250, 120, 320, 180, 450, <?= round($total_pendapatan / 1000) ?>],
                            backgroundColor: '#7c3aed',
                            borderRadius: 7,
                            barPercentage: 0.65
                        },
                        {
                            label: 'Target Buket',
                            data: [120, 210, 150, 280, 220, 390, 950],
                            backgroundColor: '#f472b6',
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
                            ticks: { color: '#8b7aa8', callback: v => 'Rp ' + v + 'k' },
                            grid: { color: '#f3e8ff' }
                        },
                        x: {
                            ticks: { color: '#8b7aa8' },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Doughnut Chart Rincian Pesanan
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
                        backgroundColor: ['#7c3aed', '#4f46e5', '#db2777', '#c026d3'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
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

        // Live Search Tabel Pesanan
        const searchInput = document.getElementById('liveSearchOrder');
        if (searchInput) {
            searchInput.addEventListener('keyup', function () {
                const keyword = this.value.toLowerCase();
                document.querySelectorAll('#recentOrdersTable tbody tr').forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        }
    });
    </script>

</body>
</html>