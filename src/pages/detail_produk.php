<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: katalog.php");
    exit;
}

$q = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id LIMIT 1");
$produk = mysqli_fetch_assoc($q);
if (!$produk) {
    header("Location: katalog.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $qty = max(1, min((int)$produk['stok'], (int)($_POST['jumlah'] ?? 1)));
    if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }
    $sekarang = $_SESSION['keranjang'][$id] ?? 0;
    $_SESSION['keranjang'][$id] = min((int)$produk['stok'], $sekarang + $qty);
    header("Location: keranjang.php");
    exit;
}

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <a href="katalog.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog</a>

    <div class="detail-product-box">
        <div class="detail-img-wrap">
            <img src="../assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>" class="detail-img">
        </div>
        <div class="detail-info">
            <span class="product-cat"><?= htmlspecialchars($produk['kategori']) ?></span>
            <h1><?= htmlspecialchars($produk['nama_produk']) ?></h1>
            <p class="detail-price"><?= formatRupiah((int)$produk['harga']) ?></p>
            <p class="product-stock">Stok tersedia: <strong><?= (int)$produk['stok'] ?></strong></p>
            <p class="detail-desc"><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>

            <?php if ((int)$produk['stok'] > 0): ?>
                <form method="POST" class="add-cart-form">
                    <label for="jumlah">Jumlah:</label>
                    <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="<?= (int)$produk['stok'] ?>" class="qty-input">
                    <button type="submit" name="tambah_keranjang" class="btn-primary">
                        <i class="fa-solid fa-bag-shopping"></i> Masukkan Keranjang
                    </button>
                </form>
            <?php else: ?>
                <p class="alert-warn">Stok produk sedang habis.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>