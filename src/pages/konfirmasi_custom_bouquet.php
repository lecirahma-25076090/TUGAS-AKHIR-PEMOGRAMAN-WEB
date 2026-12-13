<?php
require_once __DIR__ . '/../config/koneksi.php';

// Ambil kode permintaan dari URL
$kode_custom = trim($_GET['kode'] ?? '');

if ($kode_custom === '') {
    header("Location: custom_bouquet.php");
    exit;
}

// Ambil data permintaan
$sql = "SELECT *
        FROM custom_bouquet
        WHERE kode_custom = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $kode_custom);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$custom = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$custom) {
    http_response_code(404);
    die("Permintaan Custom Bouquet tidak ditemukan.");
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
    <title>Konfirmasi Custom Bouquet | BloomCraft</title>

    <style>
        body {
            margin: 0;
            background: #FCE9E9;
            font-family: Arial, sans-serif;
            color: #511010;
        }

        .confirmation-container {
            max-width: 650px;
            margin: 65px auto;
            padding: 20px;
        }

        .confirmation-card {
            background: #FDEFEF;
            border: 1px solid #f4d8d8;
            padding: 40px 30px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(81, 16, 16, 0.08);
            text-align: center;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            background: #F8D7D7;
            color: #8B1E1E;
            border: 1.5px solid #C74D4D;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        h1 {
            color: #8B1E1E;
            margin-bottom: 12px;
        }

        .description {
            color: #8B1E1E;
            line-height: 1.8;
        }

        .request-code {
            margin: 25px 0;
            padding: 20px;
            background: #FCE9E9;
            border: 1px solid #ecc6c6;
            border-radius: 12px;
        }

        .request-code small {
            display: block;
            color: #8B1E1E;
            margin-bottom: 8px;
        }

        .request-code strong {
            color: #511010;
            font-size: 22px;
            letter-spacing: 1px;
        }

        .status {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 30px;
            background: #F8D7D7;
            color: #8B1E1E;
            border: 1px solid #ecc6c6;
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0;
        }

        .notice {
            text-align: left;
            padding: 18px;
            background: #FCE9E9;
            border: 1px solid #ecc6c6;
            border-radius: 12px;
            line-height: 1.8;
            font-size: 14px;
            margin-top: 20px;
            color: #511010;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 25px;
            background: #8B1E1E;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
        }

        .back-button:hover {
            background: #511010;
        }

        @media(max-width: 600px) {
            .confirmation-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/../components/novbar.php'; ?>

<main class="confirmation-container">
    <div class="confirmation-card">

        <div class="success-icon">✓</div>

        <h1>Permintaan Berhasil Dikirim!</h1>

        <p class="description">
            Terima kasih, <?= e($custom['nama_pelanggan']); ?>.
            Permintaan Custom Bouquet kamu sudah kami terima.
        </p>

        <div class="request-code">
            <small>Kode Permintaan Custom Bouquet</small>
            <strong><?= e($custom['kode_custom']); ?></strong>
        </div>

        <div class="status">
            <?= e(ucwords($custom['status_custom'])); ?>
        </div>

        <div class="notice">
            <strong>Selanjutnya bagaimana?</strong>
            <p>
                Tim BloomCraft akan memeriksa desain, foto referensi,
                serta ketersediaan bahan yang kamu inginkan.
            </p>
            <p>
                Setelah pemeriksaan selesai, admin akan memberikan
                penawaran harga sesuai permintaanmu.
            </p>
            <strong>
                Kamu belum perlu melakukan pembayaran sekarang.
            </strong>
        </div>

        <a href="katalog.php" class="back-button">
            Kembali ke Katalog
        </a>

    </div>
</main>

</body>
</html>