
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID permintaan
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: custom_bouquet.php");
    exit;
}

// Ambil detail permintaan Custom Bouquet
$sql = "SELECT *
        FROM custom_bouquet
        WHERE id_custom = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$custom = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$custom) {
    header("Location: custom_bouquet.php");
    exit;
}

// Fungsi keamanan output
function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Format rupiah
function rupiah($angka) {
    if ($angka === null || $angka === '') {
        return '-';
    }

    return 'Rp' . number_format(
        (float)$angka,
        0,
        ',',
        '.'
    );
}

// Menyiapkan nomor WhatsApp pelanggan
$nomor_wa = preg_replace('/\D/', '', $custom['no_whatsapp'] ?? '');

// Menyesuaikan format nomor ke format internasional Indonesia
if (substr($nomor_wa, 0, 1) === '0') {
    $nomor_wa = '62' . substr($nomor_wa, 1);
} elseif (substr($nomor_wa, 0, 1) === '8') {
    $nomor_wa = '62' . $nomor_wa;
}

// Membuat pesan otomatis WhatsApp
$pesan_wa = "Halo " . $custom['nama_pelanggan'] .
    ", saya Admin BloomCraft. Saya ingin menghubungi Anda mengenai permintaan custom bouquet dengan kode " .
    $custom['kode_custom'] .
    ". Apakah ada waktu untuk membahas detail pesanan Anda?";

// Membuat tautan WhatsApp
$link_wa = '';

if (!empty($nomor_wa)) {
    $link_wa = 'https://wa.me/' . $nomor_wa .
        '?text=' . urlencode($pesan_wa);
}

// Status yang masih bisa diberikan penawaran
$status_bisa_ditawarkan = (
    $custom['status_custom'] === 'menunggu review'
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Custom Bouquet | BloomCraft Admin</title>

    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>
        .custom-detail-container {
            padding: 25px;
        }

        .custom-detail-header {
            margin-bottom: 25px;
        }

        .custom-detail-header h1 {
            color: #bd654d;
            margin-bottom: 8px;
        }

        .custom-detail-header p {
            color: #888;
        }

        .custom-detail-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,.05);
            margin-bottom: 22px;
        }

        .custom-detail-card h3 {
            color: #bd654d;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
            margin-top: 0;
        }

        .custom-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .custom-detail-item {
            margin-bottom: 17px;
        }

        .custom-detail-item small {
            display: block;
            color: #888;
            margin-bottom: 7px;
        }

        .custom-detail-item strong {
            color: #51413b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .custom-detail-full {
            grid-column: 1 / -1;
        }

        .custom-detail-status {
            display: inline-block;
            background: #fff0d8;
            color: #94621b;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        .custom-back-button {
            display: inline-block;
            padding: 11px 18px;
            background: #bd654d;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .custom-back-button:hover {
            background: #a9523d;
        }

        .custom-form-group {
            margin-bottom: 20px;
        }

        .custom-form-group label {
            display: block;
            color: #51413b;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .custom-form-group input,
        .custom-form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
        }

        .custom-form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .custom-form-note {
            color: #888;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 7px;
        }

        .custom-submit-button {
            background: #bd654d;
            color: white;
            border: none;
            padding: 14px 22px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .custom-submit-button:hover {
            background: #a9523d;
        }

        .custom-notice {
            padding: 15px;
            background: #fff7f2;
            color: #795447;
            border-radius: 10px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .custom-alert {
            padding: 14px 18px;
            background: #e8f5e9;
            color: #357344;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        /* Tombol WhatsApp pelanggan */
        .custom-whatsapp-button {
            display: inline-block;
            margin-top: 12px;
            padding: 11px 16px;
            background: #25D366;
            color: #fff;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease;
        }

        .custom-whatsapp-button:hover {
            background: #1da851;
        }

        @media (max-width: 700px) {
            .custom-detail-grid {
                grid-template-columns: 1fr;
            }

            .custom-detail-container {
                padding: 15px;
            }

            .custom-detail-full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="admin-container">

   <?php include __DIR__ . '/components/sidebar.php'; ?>


    <main class="admin-main">

        <div class="custom-detail-container">

            <a href="custom_bouquet.php" class="custom-back-button">
                Kembali ke Daftar Permintaan
            </a>

            <div class="custom-detail-header">
                <h1>Detail Permintaan Custom Bouquet</h1>
                <p>
                    Periksa informasi dan spesifikasi buket
                    yang diajukan pelanggan.
                </p>
            </div>

            <?php if (isset($_GET['penawaran']) && $_GET['penawaran'] === 'berhasil'): ?>
                <div class="custom-alert">
                    Penawaran harga berhasil disimpan.
                    Status permintaan sekarang menunggu persetujuan pelanggan.
                </div>
            <?php endif; ?>

            <!-- INFORMASI PERMINTAAN -->
            <div class="custom-detail-card">

                <h3>Informasi Permintaan</h3>

                <div class="custom-detail-grid">

                    <div class="custom-detail-item">
                        <small>Kode Permintaan</small>
                        <strong><?= e($custom['kode_custom']); ?></strong>
                    </div>

                    <div class="custom-detail-item">
                        <small>Tanggal Pengajuan</small>
                        <strong>
                            <?= e(date(
                                'd-m-Y H:i',
                                strtotime($custom['tanggal_pengajuan'])
                            )); ?>
                        </strong>
                    </div>

                    <div class="custom-detail-item">
                        <small>Status Permintaan</small>
                        <strong>
                            <span class="custom-detail-status">
                                <?= e(ucwords($custom['status_custom'])); ?>
                            </span>
                        </strong>
                    </div>

                    <div class="custom-detail-item">
                        <small>Anggaran Pelanggan</small>
                        <strong><?= rupiah($custom['budget']); ?></strong>
                    </div>

                </div>

            </div>

            <!-- INFORMASI PELANGGAN -->
            <div class="custom-detail-card">

                <h3>Informasi Pelanggan</h3>

                <div class="custom-detail-grid">

                    <div class="custom-detail-item">
                        <small>Nama Pelanggan</small>
                        <strong><?= e($custom['nama_pelanggan']); ?></strong>
                    </div>

                    <div class="custom-detail-item">
                        <small>Nomor WhatsApp</small>
                        <strong><?= e($custom['no_whatsapp']); ?></strong>

                        <?php if (!empty($link_wa)): ?>
                            <br>
                            <a
                                href="<?= e($link_wa); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="custom-whatsapp-button"
                            >
                                Hubungi Pelanggan via WhatsApp
                            </a>
                        <?php else: ?>
                            <p class="custom-form-note">
                                Nomor WhatsApp pelanggan belum tersedia.
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="custom-detail-item custom-detail-full">
                        <small>Email</small>
                        <strong><?= e($custom['email'] ?: '-'); ?></strong>
                    </div>

                </div>

            </div>

            <!-- SPESIFIKASI DESAIN -->
            <div class="custom-detail-card">

                <h3>Spesifikasi Desain Buket</h3>

                <div class="custom-detail-grid">

                    <div class="custom-detail-item">
                        <small>Warna Buket</small>
                        <strong><?= e($custom['warna_buket'] ?: '-'); ?></strong>
                    </div>

                    <div class="custom-detail-item">
                        <small>Jenis Buket</small>
                        <strong><?= e($custom['jenis_bunga'] ?: '-'); ?></strong>
                    </div>

                    <div class="custom-detail-item">
                        <small>Ukuran Buket</small>
                        <strong><?= e($custom['ukuran_buket'] ?: '-'); ?></strong>
                    </div>

                    <div class="custom-detail-item custom-detail-full">
                        <small>Isi Buket yang Diinginkan</small>
                        <strong>
                            <?= nl2br(e($custom['isi_buket'] ?: '-')); ?>
                        </strong>
                    </div>

                    <div class="custom-detail-item custom-detail-full">
                        <small>Catatan Desain Tambahan</small>
                        <strong>
                            <?= nl2br(e($custom['catatan_desain'] ?: '-')); ?>
                        </strong>
                    </div>

                </div>

            </div>

            <!-- INFORMASI PENAWARAN -->
            <div class="custom-detail-card">

                <h3>Informasi Penawaran</h3>

                <div class="custom-detail-grid">

                    <div class="custom-detail-item">
                        <small>Harga Penawaran Admin</small>
                        <strong>
                            <?= rupiah($custom['harga_penawaran']); ?>
                        </strong>
                    </div>

                    <div class="custom-detail-item custom-detail-full">
                        <small>Catatan Admin</small>
                        <strong>
                            <?= nl2br(e($custom['catatan_admin'] ?: '-')); ?>
                        </strong>
                    </div>

                </div>

            </div>

            <!-- FORM PENAWARAN ADMIN -->
            <?php if ($status_bisa_ditawarkan): ?>

                <div class="custom-detail-card">

                    <h3>Buat Penawaran Harga</h3>

                    <div class="custom-notice">
                        Tentukan harga akhir berdasarkan desain,
                        ukuran, tingkat kesulitan, dan ketersediaan
                        bahan yang diminta pelanggan.
                        Harga ini akan menjadi penawaran kepada pelanggan.
                    </div>

                    <form
                        action="../proses/proses_penawaran_custom.php"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="id_custom"
                            value="<?= (int)$custom['id_custom']; ?>"
                        >

                        <div class="custom-form-group">

                            <label for="harga_penawaran">
                                Harga Penawaran (Rp) *
                            </label>

                            <input
                                type="number"
                                id="harga_penawaran"
                                name="harga_penawaran"
                                min="1"
                                max="999999999999"
                                step="1"
                                value="<?= e($custom['harga_penawaran']); ?>"
                                placeholder="Contoh: 150000"
                                required
                            >

                            <p class="custom-form-note">
                                Masukkan harga akhir yang akan ditawarkan
                                kepada pelanggan tanpa tanda titik atau koma.
                            </p>

                        </div>

                        <div class="custom-form-group">

                            <label for="catatan_admin">
                                Catatan untuk Pelanggan
                            </label>

                            <textarea
                                id="catatan_admin"
                                name="catatan_admin"
                                maxlength="5000"
                                placeholder="Contoh: Buket akan dibuat menggunakan bunga mawar segar dengan wrapping premium..."
                            ><?= e($custom['catatan_admin']); ?></textarea>

                        </div>

                        <button
                            type="submit"
                            class="custom-submit-button"
                            onclick="return confirm('Apakah kamu yakin ingin menyimpan penawaran harga ini?');"
                        >
                            Simpan Penawaran Harga
                        </button>

                    </form>

                </div>

            <?php else: ?>

                <div class="custom-detail-card">
                    <h3>Informasi Proses</h3>

                    <p>
                        Permintaan ini tidak dapat diberikan penawaran
                        melalui formulir ini karena statusnya saat ini
                        adalah
                        <strong><?= e($custom['status_custom']); ?></strong>.
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </main>

</div>

</body>
</html>
