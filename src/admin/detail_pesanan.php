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

// ==========================================
// UPDATE STATUS PESANAN
// ==========================================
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

// ==========================================
// VALIDASI DAN PENYESUAIAN ONGKIR
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['validasi_ongkir'])) {

    $id_zona_baru = (int) ($_POST['id_zona'] ?? 0);

    if ($id_zona_baru <= 0) {
        $error = "Silakan pilih zona pengiriman yang valid.";
    } else {

        // Mengambil zona aktif yang dipilih admin
        $stmt_zona = mysqli_prepare($conn, "
            SELECT id_zona, nama_zona, biaya_ongkir
            FROM zona_ongkir
            WHERE id_zona = ?
            AND status_zona = 'aktif'
            LIMIT 1
        ");

        if ($stmt_zona) {
            mysqli_stmt_bind_param($stmt_zona, "i", $id_zona_baru);
            mysqli_stmt_execute($stmt_zona);

            $result_zona = mysqli_stmt_get_result($stmt_zona);
            $zona_baru = mysqli_fetch_assoc($result_zona);

            mysqli_stmt_close($stmt_zona);

            if (!$zona_baru) {
                $error = "Zona pengiriman tidak ditemukan atau sudah tidak aktif.";
            } else {

                // Mengambil data pesanan terbaru
                // Termasuk status persetujuan ongkir sebelumnya
                $stmt_lama = mysqli_prepare($conn, "
                    SELECT
                        ongkir,
                        total_harga,
                        metode_pengiriman,
                        status_persetujuan_ongkir
                    FROM pesanan
                    WHERE id_pesanan = ?
                    LIMIT 1
                ");

                if ($stmt_lama) {
                    mysqli_stmt_bind_param($stmt_lama, "i", $id_pesanan);
                    mysqli_stmt_execute($stmt_lama);

                    $result_lama = mysqli_stmt_get_result($stmt_lama);
                    $data_lama = mysqli_fetch_assoc($result_lama);

                    mysqli_stmt_close($stmt_lama);

                    if (!$data_lama) {
                        $error = "Data pesanan tidak ditemukan.";
                    } elseif ($data_lama['metode_pengiriman'] !== 'diantar') {
                        $error = "Validasi ongkir hanya berlaku untuk pesanan dengan metode pengiriman diantar.";
                    } else {

                        $ongkir_lama = (float) $data_lama['ongkir'];
                        $total_lama = (float) $data_lama['total_harga'];

                        $ongkir_baru = (float) $zona_baru['biaya_ongkir'];

                        // Menghitung ulang total pesanan
                        $total_baru = $total_lama - $ongkir_lama + $ongkir_baru;

                        // Memeriksa apakah biaya ongkir berubah
                        $ongkir_berubah = ($ongkir_lama != $ongkir_baru);

                        // Mengambil status persetujuan sebelumnya
                        $status_persetujuan_lama =
                            $data_lama['status_persetujuan_ongkir'] ?? '';

                        // Menentukan status persetujuan pelanggan
                        if ($ongkir_berubah) {

                            // Jika ongkir berubah, pelanggan wajib menyetujui biaya baru
                            $status_persetujuan = 'menunggu persetujuan';

                        } elseif (
                            $status_persetujuan_lama === 'menunggu persetujuan'
                        ) {

                            // Jika sebelumnya masih menunggu persetujuan,
                            // status tidak boleh berubah sebelum pelanggan menyetujuinya
                            $status_persetujuan = 'menunggu persetujuan';

                        } elseif (
                            $status_persetujuan_lama === 'disetujui'
                        ) {

                            // Mempertahankan persetujuan pelanggan sebelumnya
                            $status_persetujuan = 'disetujui';

                        } else {

                            // Tidak ada perubahan ongkir yang memerlukan persetujuan
                            $status_persetujuan = 'tidak diperlukan';
                        }

                        $status_validasi = 'disetujui';

                        // Memperbarui data pengiriman dan total pesanan
                        $stmt_update_ongkir = mysqli_prepare($conn, "
                            UPDATE pesanan
                            SET
                                id_zona = ?,
                                nama_zona_pengiriman = ?,
                                ongkir = ?,
                                status_validasi_ongkir = ?,
                                status_persetujuan_ongkir = ?,
                                total_harga = ?
                            WHERE id_pesanan = ?
                        ");

                        if ($stmt_update_ongkir) {
                            mysqli_stmt_bind_param(
                                $stmt_update_ongkir,
                                "isdssdi",
                                $id_zona_baru,
                                $zona_baru['nama_zona'],
                                $ongkir_baru,
                                $status_validasi,
                                $status_persetujuan,
                                $total_baru,
                                $id_pesanan
                            );

                            if (mysqli_stmt_execute($stmt_update_ongkir)) {

                                // Menampilkan pesan berdasarkan status persetujuan
                                if ($status_persetujuan === 'menunggu persetujuan') {

                                    $pesan = "Validasi alamat berhasil. Ongkir saat ini " .
                                        formatRupiah((int) $ongkir_baru) .
                                        ". Pesanan masih menunggu persetujuan pelanggan sebelum pembayaran.";

                                } elseif ($status_persetujuan === 'disetujui') {

                                    $pesan = "Alamat dan ongkir berhasil divalidasi. Persetujuan pelanggan sebelumnya tetap berlaku.";

                                } else {

                                    $pesan = "Alamat dan ongkir berhasil divalidasi. Pelanggan dapat melanjutkan pembayaran.";
                                }

                            } else {
                                $error = "Gagal memperbarui data ongkir.";
                            }

                            mysqli_stmt_close($stmt_update_ongkir);

                        } else {
                            $error = "Gagal menyiapkan proses pembaruan ongkir.";
                        }
                    }

                } else {
                    $error = "Gagal mengambil data pesanan.";
                }
            }

        } else {
            $error = "Gagal mengambil data zona pengiriman.";
        }
    }
}

// ==========================================
// AMBIL DATA PESANAN DAN INFORMASI PELANGGAN
// ==========================================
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

// ==========================================
// AMBIL ZONA ONGKIR AKTIF
// ==========================================
$q_zona = mysqli_query($conn, "
    SELECT *
    FROM zona_ongkir
    WHERE status_zona = 'aktif'
    ORDER BY jarak_min ASC
");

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

// ==========================================
// AMBIL DETAIL PRODUK YANG DIPESAN
// ==========================================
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

// ==========================================
// AMBIL DATA PEMBAYARAN
// ==========================================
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

    <link rel="stylesheet" href="../assets/css/admin.css?v=100">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body.admin-body {
            background-color: #FCE9E9 !important;
            background-image:
                radial-gradient(circle at 82% 85%, rgba(199, 77, 77, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 18% 15%, rgba(139, 30, 30, 0.14) 0%, transparent 50%),
                linear-gradient(135deg, #FCE9E9 0%, #FDEFEF 55%, #F8D7D7 100%) !important;
            color: #511010 !important;
        }

        .admin-navbar {
            background: rgba(252, 233, 233, 0.92) !important;
            border-bottom-color: rgba(139, 30, 30, 0.24) !important;
        }

        .admin-sidebar {
            background:
                radial-gradient(circle at 0% 20%, rgba(199, 77, 77, 0.22) 0%, transparent 56%),
                radial-gradient(circle at 12% 78%, rgba(139, 30, 30, 0.16) 0%, transparent 62%),
                linear-gradient(180deg, rgba(252, 233, 233, 0.97) 0%, rgba(255, 255, 255, 0.94) 100%) !important;
            border-right-color: rgba(139, 30, 30, 0.24) !important;
        }

        .sidebar-menu li a {
            color: #8B1E1E !important;
        }

        .sidebar-menu li a i {
            color: #C74D4D !important;
            background: rgba(252, 233, 233, 0.90) !important;
        }

        .sidebar-menu li a:hover {
            background: rgba(252, 233, 233, 0.92) !important;
            border-color: rgba(139, 30, 30, 0.24) !important;
            color: #511010 !important;
        }

        .sidebar-menu li a.active {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%) !important;
            color: #FCE9E9 !important;
            box-shadow: 0 10px 22px -5px rgba(81, 16, 16, 0.35) !important;
        }

        .sidebar-menu li a.active i {
            color: #511010 !important;
            background: #FCE9E9 !important;
        }

        .admin-page-header,
        .admin-card {
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.90) 100%) !important;
            border-color: rgba(199, 77, 77, 0.28) !important;
            color: #511010 !important;
        }

        .admin-page-header::before {
            background: linear-gradient(90deg, #C74D4D, #8B1E1E, #511010) !important;
        }

        .admin-page-header h1,
        .admin-card h2,
        .admin-card p strong {
            color: #511010 !important;
        }

        .admin-page-header p,
        .admin-card p {
            color: #8B1E1E !important;
        }

        .admin-card h3 {
            color: #8B1E1E !important;
        }

        .btn-secondary-admin,
        .link-sm,
        .badge-status {
            background: rgba(252, 233, 233, 0.92) !important;
            border-color: rgba(139, 30, 30, 0.25) !important;
            color: #511010 !important;
        }

        .btn-secondary-admin:hover,
        .link-sm:hover {
            background: #C74D4D !important;
            border-color: #C74D4D !important;
            color: #FCE9E9 !important;
        }

        .btn-primary-admin {
            background: linear-gradient(135deg, #C74D4D, #8B1E1E) !important;
            color: #FCE9E9 !important;
            box-shadow: 0 8px 20px -4px rgba(139, 30, 30, 0.35) !important;
        }

        .btn-primary-admin:hover {
            background: linear-gradient(135deg, #8B1E1E, #511010) !important;
            color: #FCE9E9 !important;
        }

        .inline-form {
            background: rgba(252, 233, 233, 0.72) !important;
            border-color: rgba(139, 30, 30, 0.24) !important;
            color: #511010 !important;
        }

        .form-control {
            border-color: rgba(139, 30, 30, 0.25) !important;
            background: rgba(255, 255, 255, 0.90) !important;
            color: #511010 !important;
        }

        .admin-table thead th {
            background: rgba(252, 233, 233, 0.94) !important;
            color: #511010 !important;
            border-bottom-color: rgba(139, 30, 30, 0.24) !important;
        }

        .admin-table tbody td {
            color: #8B1E1E !important;
            border-bottom-color: rgba(139, 30, 30, 0.14) !important;
        }

        .admin-table tbody tr:hover {
            background: rgba(252, 233, 233, 0.85) !important;
        }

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

        /* Informasi pengiriman */
        .shipping-info {
            margin-top: 22px;
            padding: 18px;
            border: 1.5px solid rgba(199, 77, 77, 0.30);
            border-radius: 12px;
            background: #FCE9E9;
            color: #511010;
        }

        .shipping-info h3 {
            margin: 0 0 15px;
            color: #511010;
        }

        .shipping-info p {
            margin: 10px 0;
            line-height: 1.6;
            color: #8B1E1E;
        }

        .shipping-info strong {
            color: #511010;
        }

        .shipping-validation {
            margin-top: 20px;
            padding: 18px;
            border: 1.5px solid rgba(199, 77, 77, 0.30);
            border-radius: 12px;
            background: #FCE9E9;
            color: #511010;
        }

        .shipping-validation h3 {
            margin: 0 0 10px;
            color: #511010;
        }

        .shipping-validation p {
            color: #8B1E1E;
        }

        .shipping-validation label {
            display: block;
            margin: 14px 0 7px;
            font-weight: 600;
            color: #511010;
        }

        .shipping-validation select {
            width: 100%;
            padding: 11px 12px;
            border: 1.5px solid #C74D4D;
            border-radius: 8px;
            background: #fff;
            color: #511010;
        }

        .shipping-validation button {
            margin-top: 14px;
        }

        .shipping-note {
            padding: 12px 14px;
            margin-top: 12px;
            border-radius: 8px;
            background: rgba(199, 77, 77, 0.16);
            border: 1px solid rgba(139, 30, 30, 0.25);
            color: #511010;
            font-size: 13px;
            line-height: 1.6;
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

                    <!-- INFORMASI ONGKIR -->
                    <div class="shipping-info">
                        <h3>
                            <i class="fa-solid fa-truck"></i>
                            Informasi Pengiriman
                        </h3>

                        <p>
                            <strong>Metode Pengiriman:</strong>
                            <?php
                            if (($pesanan['metode_pengiriman'] ?? '') === 'ambil_sendiri') {
                                echo 'Ambil Sendiri';
                            } elseif (($pesanan['metode_pengiriman'] ?? '') === 'diantar') {
                                echo 'Diantar';
                            } else {
                                echo 'Belum ditentukan';
                            }
                            ?>
                        </p>

                        <?php if (($pesanan['metode_pengiriman'] ?? '') === 'diantar'): ?>

                            <p>
                                <strong>Zona Pengiriman:</strong>
                                <?= htmlspecialchars($pesanan['nama_zona_pengiriman'] ?? '-') ?>
                            </p>

                            <p>
                                <strong>Biaya Ongkir:</strong>
                                <?= formatRupiah((int) $pesanan['ongkir']) ?>
                            </p>

                            <p>
                                <strong>Status Validasi:</strong>
                                <?= htmlspecialchars($pesanan['status_validasi_ongkir'] ?? 'belum diproses') ?>
                            </p>

                            <p>
                                <strong>Status Persetujuan Pelanggan:</strong>
                                <?= htmlspecialchars($pesanan['status_persetujuan_ongkir'] ?? 'tidak diperlukan') ?>
                            </p>

                        <?php else: ?>

                            <p>
                                <strong>Biaya Ongkir:</strong>
                                <?= formatRupiah(0) ?>
                            </p>

                            <p>
                                <strong>Status Validasi:</strong>
                                Tidak diperlukan
                            </p>

                        <?php endif; ?>
                    </div>

                    <!-- FORM VALIDASI ONGKIR -->
                    <?php if (($pesanan['metode_pengiriman'] ?? '') === 'diantar'): ?>

                        <div class="shipping-validation">
                            <h3>Validasi Ongkir</h3>

                            <p>
                                Periksa alamat pelanggan dan sesuaikan zona pengiriman
                                apabila pilihan pelanggan tidak sesuai.
                            </p>

                            <?php if (
                                ($pesanan['status_persetujuan_ongkir'] ?? '') === 'menunggu persetujuan'
                            ): ?>

                                <div class="shipping-note">
                                    <strong>Menunggu Persetujuan Pelanggan.</strong><br>
                                    Ongkir telah diubah menjadi
                                    <?= formatRupiah((int) $pesanan['ongkir']) ?>.
                                    Pelanggan harus menyetujui biaya baru sebelum melakukan pembayaran.
                                </div>

                            <?php elseif (
                                ($pesanan['status_validasi_ongkir'] ?? '') === 'disetujui'
                            ): ?>

                                <div class="shipping-note">
                                    Ongkir telah divalidasi admin.
                                    <?php if (($pesanan['status_persetujuan_ongkir'] ?? '') === 'tidak diperlukan'): ?>
                                        Tidak ada perubahan biaya yang memerlukan persetujuan pelanggan.
                                    <?php endif; ?>
                                </div>

                            <?php endif; ?>

                            <?php if ($q_zona && mysqli_num_rows($q_zona) > 0): ?>

                                <form method="POST" class="inline-form">

                                    <label for="id_zona">
                                        Pilih Zona Pengiriman yang Sesuai
                                    </label>

                                    <select name="id_zona" id="id_zona" required>

                                        <?php while ($zona = mysqli_fetch_assoc($q_zona)): ?>

                                            <option
                                                value="<?= (int) $zona['id_zona'] ?>"
                                                <?= (int) ($pesanan['id_zona'] ?? 0) === (int) $zona['id_zona'] ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars($zona['nama_zona']) ?>
                                                (<?= formatRupiah((int) $zona['biaya_ongkir']) ?>)
                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                    <div class="shipping-note">
                                        Setelah menekan tombol validasi, sistem akan menyimpan
                                        zona dan ongkir yang dipilih. Jika biaya berubah,
                                        pelanggan harus menyetujuinya terlebih dahulu.
                                    </div>

                                    <button
                                        type="submit"
                                        name="validasi_ongkir"
                                        class="btn-primary-admin"
                                        onclick="return confirm('Apakah alamat dan zona pengiriman sudah diperiksa?')"
                                    >
                                        <i class="fa-solid fa-check"></i>
                                        Validasi dan Simpan Ongkir
                                    </button>

                                </form>

                            <?php else: ?>

                                <p>
                                    Belum ada zona ongkir aktif.
                                    Silakan aktifkan zona melalui menu Zona Ongkir terlebih dahulu.
                                </p>

                            <?php endif; ?>
                        </div>

                    <?php elseif (($pesanan['metode_pengiriman'] ?? '') === 'ambil_sendiri'): ?>

                        <div class="shipping-note">
                            Pesanan menggunakan metode ambil sendiri.
                            Validasi ongkir tidak diperlukan dan biaya pengiriman adalah Rp0.
                        </div>

                    <?php endif; ?>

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