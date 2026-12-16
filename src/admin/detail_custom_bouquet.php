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

        @keyframes detailFadeUp {
            from {
                opacity: 0;
                transform: translate3d(0, 16px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .custom-detail-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 8px 0 20px;
        }

        .custom-detail-header {
            margin-bottom: 22px;
            padding: 22px 26px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.92) 100%);
            border: 1.5px solid rgba(199, 77, 77, 0.32);
            box-shadow: 0 12px 28px -8px rgba(81, 16, 16, 0.12);
            position: relative;
            overflow: hidden;
            animation: detailFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .custom-detail-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #C74D4D, #8B1E1E, #511010);
        }

        .custom-detail-header h1 {
            color: #511010;
            font-size: clamp(20px, 2.2vw, 25px);
            font-weight: 800;
            letter-spacing: -0.4px;
            margin-bottom: 6px;
        }

        .custom-detail-header p {
            color: #8B1E1E;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.5;
            margin: 0;
        }

        .custom-detail-card {
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.95) 0%, rgba(252, 233, 233, 0.90) 100%);
            border: 1.5px solid rgba(199, 77, 77, 0.28);
            padding: 24px;
            border-radius: 22px;
            box-shadow: 0 10px 26px -6px rgba(81, 16, 16, 0.12);
            margin-bottom: 20px;
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease;
            animation: detailFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .custom-detail-card:hover {
            transform: translate3d(0, -3px, 0);
            box-shadow: 0 16px 32px -8px rgba(81, 16, 16, 0.17);
            border-color: #C74D4D;
        }

        .custom-detail-card h3 {
            color: #511010;
            font-size: 16.5px;
            font-weight: 800;
            padding-bottom: 12px;
            border-bottom: 1.5px solid rgba(139, 30, 30, 0.20);
            margin-top: 0;
            margin-bottom: 18px;
        }

        .custom-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .custom-detail-item {
            margin-bottom: 4px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(199, 77, 77, 0.18);
        }

        .custom-detail-item small {
            display: block;
            color: #8B1E1E;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .custom-detail-item strong {
            color: #511010;
            font-weight: 800;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .custom-detail-full {
            grid-column: 1 / -1;
        }

        .custom-detail-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(252, 233, 233, 0.95);
            border: 1px solid rgba(139, 30, 30, 0.25);
            color: #511010;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 800;
        }

        .custom-detail-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #C74D4D;
        }

        .custom-back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%);
            color: #FCE9E9;
            text-decoration: none;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
            box-shadow: 0 6px 16px -4px rgba(139, 30, 30, 0.35);
            transition: transform 0.28s cubic-bezier(0.34, 1.45, 0.64, 1), background 0.25s ease, box-shadow 0.25s ease;
            animation: detailFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .custom-back-button:hover {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%);
            color: #FCE9E9;
            transform: translate3d(-3px, -2px, 0);
            box-shadow: 0 10px 20px -4px rgba(81, 16, 16, 0.40);
        }

        .custom-back-button:active {
            transform: translate3d(0, 1px, 0) scale(0.95);
        }

        .custom-form-group {
            margin-bottom: 20px;
        }

        .custom-form-group label {
            display: block;
            color: #511010;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .custom-form-group input,
        .custom-form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid rgba(139, 30, 30, 0.24);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.88);
            color: #511010;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            box-sizing: border-box;
            transition: border-color 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        .custom-form-group input:hover,
        .custom-form-group textarea:hover {
            background: #ffffff;
            border-color: #C74D4D;
        }

        .custom-form-group input:focus,
        .custom-form-group textarea:focus {
            outline: none;
            background: #ffffff;
            border-color: #C74D4D;
            box-shadow: 0 0 0 4px rgba(199, 77, 77, 0.16);
        }

        .custom-form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .custom-form-note {
            color: #8B1E1E;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.6;
            margin-top: 7px;
        }

        .custom-submit-button {
            background: linear-gradient(135deg, #C74D4D 0%, #8B1E1E 100%);
            color: #FCE9E9;
            border: none;
            padding: 13px 22px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            font-size: 13.5px;
            box-shadow: 0 8px 20px -4px rgba(139, 30, 30, 0.38);
            transition: transform 0.28s cubic-bezier(0.34, 1.45, 0.64, 1), background 0.25s ease, box-shadow 0.25s ease;
        }

        .custom-submit-button:hover {
            background: linear-gradient(135deg, #8B1E1E 0%, #511010 100%);
            transform: translate3d(0, -2px, 0);
            box-shadow: 0 12px 24px -4px rgba(81, 16, 16, 0.45);
        }

        .custom-submit-button:active {
            transform: translate3d(0, 1px, 0) scale(0.95);
        }

        .custom-notice {
            padding: 15px 18px;
            background: rgba(252, 233, 233, 0.88);
            border: 1.5px solid rgba(139, 30, 30, 0.22);
            color: #511010;
            font-size: 13px;
            font-weight: 600;
            border-radius: 14px;
            line-height: 1.65;
            margin-bottom: 20px;
        }

        .custom-alert {
            padding: 14px 18px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.96), rgba(252, 233, 233, 0.94));
            border: 1.5px solid #C74D4D;
            color: #511010;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 15px;
            box-shadow: 0 8px 20px -6px rgba(81, 16, 16, 0.14);
            margin-bottom: 20px;
            animation: detailFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Tombol WhatsApp pelanggan */
        .custom-whatsapp-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 12px;
            padding: 10px 16px;
            background: #25D366;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s ease, transform 0.25s cubic-bezier(0.34, 1.45, 0.64, 1);
        }

        .custom-whatsapp-button:hover {
            background: #1da851;
            transform: translate3d(0, -2px, 0);
        }

        @media (max-width: 700px) {
            .custom-detail-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .custom-detail-container {
                padding: 12px 0 18px;
            }

            .custom-detail-header,
            .custom-detail-card {
                padding: 18px 16px;
                border-radius: 18px;
            }

            .custom-detail-full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body class="admin-body">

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
