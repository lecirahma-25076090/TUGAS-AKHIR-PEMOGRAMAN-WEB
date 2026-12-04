
<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghubungkan database
require_once "../config/koneksi.php";

// Mengambil data keranjang
$keranjang = $_SESSION['keranjang'] ?? [];

// Menghapus produk dari keranjang
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];

    unset($_SESSION['keranjang'][$id_hapus]);

    header("Location: keranjang.php");
    exit;
}

// Memastikan keranjang berbentuk array
if (!is_array($keranjang)) {
    $keranjang = [];
    $_SESSION['keranjang'] = [];
}

// Menyesuaikan format data keranjang dengan database
foreach ($keranjang as $id => $item) {

    $id_produk = (int) $id;

    if ($id_produk <= 0) {
        unset($_SESSION['keranjang'][$id]);
        continue;
    }

    // Mengambil data produk terbaru dari database
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_produk, nama_produk, harga, stok, gambar, status_produk
         FROM produk
         WHERE id_produk = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    // Jika produk tidak ditemukan atau tidak tersedia
    if (
        !$produk ||
        $produk['status_produk'] !== 'tersedia' ||
        (int) $produk['stok'] <= 0
    ) {
        unset($_SESSION['keranjang'][$id]);
        continue;
    }

    // Mengambil jumlah dari format session lama atau baru
    if (is_array($item)) {
        $jumlah = (int) ($item['jumlah'] ?? 1);
    } else {
        $jumlah = (int) $item;
    }

    // Jumlah minimal 1 dan maksimal sesuai stok
    $jumlah = max(1, min($jumlah, (int) $produk['stok']));

    // Menyimpan kembali dalam format array yang benar
    $_SESSION['keranjang'][$id_produk] = [
        'id_produk' => (int) $produk['id_produk'],
        'nama'      => $produk['nama_produk'],
        'harga'     => (float) $produk['harga'],
        'gambar'    => $produk['gambar'],
        'jumlah'    => $jumlah,
        'stok'      => (int) $produk['stok']
    ];

    // Menghapus key lama jika bukan integer yang sama
    if ((string) $id !== (string) $id_produk) {
        unset($_SESSION['keranjang'][$id]);
    }
}

// Memperbarui jumlah produk
if (isset($_POST['update']) && isset($_POST['jumlah'])) {

    foreach ($_POST['jumlah'] as $id => $jumlah) {

        $id = (int) $id;
        $jumlah = max(1, (int) $jumlah);

        if (isset($_SESSION['keranjang'][$id])) {

            $stok = (int) $_SESSION['keranjang'][$id]['stok'];

            $_SESSION['keranjang'][$id]['jumlah'] =
                min($jumlah, $stok);
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Mengambil data keranjang terbaru
$keranjang = $_SESSION['keranjang'] ?? [];

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja - Bloomify</title>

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
    if (isset($_SESSION['pesan_keranjang'])):
        $pesan = $_SESSION['pesan_keranjang'];
        unset($_SESSION['pesan_keranjang']);
    ?>

        <div class="empty-note">
            <?= htmlspecialchars($pesan); ?>
        </div>

    <?php endif; ?>

    <?php if (empty($keranjang)): ?>

        <div class="kosong">
            <h2>Keranjang Kamu Masih Kosong</h2>

            <p>
                Yuk, pilih buket favoritmu terlebih dahulu!
            </p>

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
                                name="jumlah[<?= (int) $id; ?>]"
                                value="<?= $jumlah; ?>"
                                min="1"
                                max="<?= (int) $item['stok']; ?>"
                            >
                        </td>

                        <td>
                            Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                        </td>

                        <td>
                            <a
                                href="keranjang.php?hapus=<?= (int) $id; ?>"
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

            <button
                type="submit"
                name="update"
                class="btn btn-update"
            >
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
