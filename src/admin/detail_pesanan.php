
<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_pesanan <= 0) {
    header("Location: pesanan.php");
    exit;
}

$pesan = "";
$error = "";

// Update status pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status_baru = mysqli_real_escape_string($conn, $_POST['status_pesanan']);

    $allowed_status = [
        'menunggu pembayaran',
        'menunggu verifikasi',
        'diproses',
        'dikirim',
        'selesai',
        'dibatalkan'
    ];

    if (in_array($status_baru, $allowed_status, true)) {
        $upd = mysqli_query($conn, "
            UPDATE pesanan
            SET status_pesanan = '$status_baru'
            WHERE id_pesanan = $id_pesanan
        ");

        if ($upd) {
            $pesan = "Status pesanan berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui status pesanan.";
        }
    } else {
        $error = "Status pesanan tidak valid.";
    }
}

// Ambil data pesanan dan informasi pelanggan
$q_pesanan = mysqli_query($conn, "
    SELECT
        p.*,
        pl.nama_pelanggan,
        pl.no_whatsapp
    FROM pesanan p
    LEFT JOIN pelanggan pl
        ON p.id_pelanggan = pl.id_pelanggan
    WHERE p.id_pesanan = $id_pesanan
");

$pesanan = mysqli_fetch_assoc($q_pesanan);

if (!$pesanan) {
    header("Location: pesanan.php");
    exit;
}

// Siapkan nomor WhatsApp pelanggan
$nomor_wa = preg_replace('/\D/', '', $pesanan['no_whatsapp'] ?? '');

if (substr($nomor_wa, 0, 1) === '0') {
    $nomor_wa = '62' . substr($nomor_wa, 1);
} elseif (substr($nomor_wa, 0, 1) === '8') {
    $nomor_wa = '62' . $nomor_wa;
}

// Pesan otomatis WhatsApp
$pesan_wa = "Halo " . ($pesanan['nama_pelanggan'] ?? 'Pelanggan') .
    ", saya Admin BloomCraft. Saya ingin menghubungi Anda mengenai pesanan dengan kode " .
    $pesanan['kode_pesanan'] .
    ". Apakah ada waktu untuk membahas pesanan Anda?";

$link_wa = '';

if (!empty($nomor_wa)) {
    $link_wa = 'https://wa.me/' . $nomor_wa .
        '?text=' . urlencode($pesan_wa);
}

// Ambil detail produk yang dipesan
$q_detail = mysqli_query($conn, "
    SELECT
        dp.*,
        pr.nama_produk,
        pr.gambar
    FROM detail_pesanan dp
    LEFT JOIN produk pr
        ON dp.id_produk = pr.id_produk
    WHERE dp.id_pesanan = $id_pesanan
");

// Ambil data pembayaran
$q_pembayaran = mysqli_query($conn, "
    SELECT *
    FROM pembayaran
    WHERE id_pesanan = $id_pesanan
    ORDER BY tanggal_pembayaran DESC
");

$pembayaran = mysqli_fetch_assoc($q_pembayaran);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan <?= htmlspecialchars($pesanan['kode_pesanan']) ?> - Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css?v=99">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .btn-whatsapp-admin {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            padding: 10px 15px;
            background: #25D366;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease;
        }

        .btn-whatsapp-admin:hover {
            background: #1da851;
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
                    <h1>Detail Pesanan: <?= htmlspecialchars($pesanan['kode_pesanan']) ?></h1>
                    <p>Dibuat pada <?= htmlspecialchars($pesanan['tanggal_pesan'] ?? '-') ?></p>
                </div>

                <a href="pesanan.php" class="btn-secondary-admin">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>

            <?php if ($pesan): ?>
                <div class="alert-success">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="detail-grid">

                <!-- INFORMASI PELANGGAN -->
                <div class="admin-card">
                    <h2>Informasi Pelanggan & Pengiriman</h2>

                    <p>
                        <strong>Nama Pelanggan:</strong>
                        <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?>
                    </p>

                    <p>
                        <strong>No. HP / WA:</strong>
                        <?= htmlspecialchars($pesanan['no_whatsapp'] ?? '-') ?>
                    </p>

                    <?php if (!empty($link_wa)): ?>
                        <a
                            href="<?= htmlspecialchars($link_wa, ENT_QUOTES, 'UTF-8') ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-whatsapp-admin"
                        >
                            <i class="fa-brands fa-whatsapp"></i>
                            Hubungi Pelanggan via WhatsApp
                        </a>
                    <?php else: ?>
                        <p>Nomor WhatsApp pelanggan belum tersedia.</p>
                    <?php endif; ?>

                    <p>
                        <strong>Tanggal Kirim:</strong>
                        <?= htmlspecialchars($pesanan['tanggal_pengiriman'] ?? '-') ?>
                    </p>

                    <p>
                        <strong>Alamat Pengiriman:</strong><br>
                        <?= nl2br(htmlspecialchars($pesanan['alamat_pengiriman'] ?? '-')) ?>
                    </p>

                    <p>
                        <strong>Catatan Kartu Ucapan:</strong><br>
                        <?= nl2br(htmlspecialchars($pesanan['catatan_kartu'] ?: '-')) ?>
                    </p>
                </div>

                <!-- STATUS PESANAN DAN PEMBAYARAN -->
                <div class="admin-card">
                    <h2>Status Pesanan & Pembayaran</h2>

                    <p>
                        <strong>Status Saat Ini:</strong>
                        <span class="badge-status">
                            <?= htmlspecialchars($pesanan['status_pesanan']) ?>
                        </span>
                    </p>

                    <form method="POST" class="inline-form">
                        <label for="status_pesanan">Ubah Status Pesanan</label>

                        <?php
                        $all_status = [
                            'menunggu pembayaran',
                            'menunggu verifikasi',
                            'diproses',
                            'dikirim',
                            'selesai',
                            'dibatalkan'
                        ];
                        ?>

                        <select name="status_pesanan" id="status_pesanan" class="form-control">
                            <?php foreach ($all_status as $st): ?>
                                <option
                                    value="<?= htmlspecialchars($st) ?>"
                                    <?= strtolower($pesanan['status_pesanan']) === $st ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars(ucwords($st)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" name="update_status" class="btn-primary-admin">
                            Simpan Status
                        </button>
                    </form>

                    <hr class="divider">

                    <h3>Data Pembayaran</h3>

                    <?php if ($pembayaran): ?>

                        <p>
                            <strong>Metode:</strong>
                            <?= htmlspecialchars($pembayaran['metode_pembayaran'] ?? '-') ?>
                        </p>

                        <p>
                            <strong>Nama Pengirim:</strong>
                            <?= htmlspecialchars($pembayaran['nama_pengirim'] ?? '-') ?>
                        </p>

                        <p>
                            <strong>Status Verifikasi:</strong>
                            <?= htmlspecialchars($pembayaran['status_pembayaran'] ?? '-') ?>
                        </p>

                        <p>
                            <strong>Bukti Transfer:</strong><br>

                            <?php if (!empty($pembayaran['bukti_pembayaran'])): ?>
                                <a
                                    href="../assets/images/bukti/<?= rawurlencode(basename($pembayaran['bukti_pembayaran'])) ?>"
                                    target="_blank"
                                    class="link-sm"
                                >
                                    Lihat Bukti Transfer
                                </a>
                            <?php else: ?>
                                Belum ada bukti transfer.
                            <?php endif; ?>
                        </p>

                    <?php else: ?>

                        <p>Belum ada data pembayaran yang diunggah pelanggan.</p>

                    <?php endif; ?>

                </div>
            </div>

            <!-- DAFTAR PRODUK -->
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

                            <?php if ($q_detail && mysqli_num_rows($q_detail) > 0): ?>

                                <?php while ($item = mysqli_fetch_assoc($q_detail)): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($item['nama_produk'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= formatRupiah((int) $item['harga_saat_pesan']) ?>
                                        </td>

                                        <td>
                                            <?= (int) $item['jumlah'] ?>
                                        </td>

                                        <td>
                                            <?= formatRupiah((int) $item['subtotal']) ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4">Belum ada item pesanan.</td>
                                </tr>

                            <?php endif; ?>

                            <tr>
                                <td colspan="3" class="text-right">
                                    <strong>Total Pesanan</strong>
                                </td>

                                <td>
                                    <strong>
                                        <?= formatRupiah((int) $pesanan['total_harga']) ?>
                                    </strong>
                                </td>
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
