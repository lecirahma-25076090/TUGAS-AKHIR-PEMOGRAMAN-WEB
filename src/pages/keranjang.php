
<?php
session_start();
require_once "../config/koneksi.php";

// Mengambil data keranjang
$keranjang = $_SESSION['keranjang'] ?? [];

$total = 0;

// Menghapus produk dari keranjang
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];

    unset($_SESSION['keranjang'][$id_hapus]);

    header("Location: keranjang.php");
    exit;
}

// Mengubah jumlah produk
if (isset($_POST['update'])) {
    foreach ($_POST['jumlah'] as $id => $jumlah) {
        $jumlah = max(1, (int) $jumlah);

        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id]['jumlah'] = $jumlah;
        }
    }

    header("Location: keranjang.php");
    exit;
}

$keranjang = $_SESSION['keranjang'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Buket Kita</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .container-keranjang {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .container-keranjang h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #8b4562;
        }

        .tabel-keranjang {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .tabel-keranjang th,
        .tabel-keranjang td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .tabel-keranjang th {
            background: #f8e6ed;
            color: #713b52;
        }

        .tabel-keranjang input {
            width: 65px;
            padding: 8px;
            text-align: center;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            margin: 5px;
        }

        .btn-update {
            background: #9b5875;
            color: white;
        }

        .btn-hapus {
            background: #dc5353;
            color: white;
        }

        .btn-checkout {
            background: #7b3656;
            color: white;
        }

        .ringkasan {
            margin-top: 25px;
            padding: 20px;
            background: #fff0f5;
            border-radius: 10px;
            text-align: right;
        }

        .kosong {
            text-align: center;
            padding: 50px 15px;
            background: #fff5f8;
            border-radius: 10px;
        }

        @media (max-width: 650px) {
            .container-keranjang {
                overflow-x: auto;
            }

            .tabel-keranjang {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<?php include "../components/novbar.php"; ?>

<div class="container-keranjang">

    <h1>Keranjang Belanja</h1>
    <?php
// Menampilkan pesan hasil proses keranjang
if (isset($_SESSION['pesan_keranjang'])):

    // Mengambil pesan dari session
    $pesan = $_SESSION['pesan_keranjang'];

    // Menghapus pesan agar tidak muncul berulang kali
    unset($_SESSION['pesan_keranjang']);
?>

    <div class="empty-note">
        <?= htmlspecialchars($pesan) ?>
    </div>

<?php endif; ?>

    <?php if (empty($keranjang)): ?>

        <div class="kosong">
            <h2>Keranjang Kamu Masih Kosong</h2>
            <p>Yuk, pilih buket favoritmu terlebih dahulu!</p>

            <a href="katalog.php" class="btn btn-checkout">
                Lihat Katalog
            </a>
        </div>

    <?php else: ?>

        <form method="POST">

            <table class="tabel-keranjang">
                <thead>
                    <tr>
                        <th>Nama Buket</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($keranjang as $id => $item): ?>

                    <?php
                    $nama = $item['nama'];
                    $harga = (float) $item['harga'];
                    $jumlah = (int) $item['jumlah'];

                    $subtotal = $harga * $jumlah;
                    $total += $subtotal;
                    ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($nama); ?>
                        </td>

                        <td>
                            Rp <?= number_format($harga, 0, ',', '.'); ?>
                        </td>

                        <td>
                            <input
                                type="number"
                                name="jumlah[<?= htmlspecialchars((string)$id); ?>]"
                                value="<?= $jumlah; ?>"
                                min="1"
                            >
                        </td>

                        <td>
                            Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                        </td>

                        <td>
                            <a
                                href="keranjang.php?hapus=<?= urlencode((string)$id); ?>"
                                class="btn btn-hapus"
                                onclick="return confirm('Yakin ingin menghapus buket ini?')"
                            >
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>

            <button type="submit" name="update" class="btn btn-update">
                Perbarui Keranjang
            </button>

        </form>

        <div class="ringkasan">

            <h3>
                Total Belanja:
                Rp <?= number_format($total, 0, ',', '.'); ?>
            </h3>

            <a href="katalog.php" class="btn btn-update">
                Lanjut Belanja
            </a>

            <a href="checkout.php" class="btn btn-checkout">
                Lanjut Checkout
            </a>

        </div>

    <?php endif; ?>

</div>

<?php include "../components/footer.php"; ?>

</body>
</html>
