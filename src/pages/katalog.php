<?php
require_once __DIR__ . '/../config/koneksi.php';

$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$sql = "SELECT * FROM produk WHERE stok > 0";
if ($kategori !== '' &&$kategori !== 'Semua') {
    $kat_safe = mysqli_real_escape_string($conn, $kategori);$sql .= " AND kategori = '$kat_safe'";
}
if ($cari !== '') {
    $cari_safe = mysqli_real_escape_string($conn, $cari);$sql .= " AND (nama_produk LIKE '%$cari_safe\%' OR deskripsi LIKE '\%$cari_safe%')";
}
$sql .= " ORDER BY id_produk DESC";

$q_produk = mysqli_query($conn, $sql);$daftar_kategori = ['Semua', 'Bunga Segar', 'Buket Uang', 'Buket Snack', 'Bunga Artifisial', 'Custom'];

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="page-head">
        <h1>Katalog Buket</h1>
        <p>Pilih buket terbaik untuk wisuda, ulang tahun, anniversary, atau momen spesial lainnya.</p>
    </div>

    <form method="GET" class="search-filter-box">
        <input type="text" name="cari" class="form-input" placeholder="Cari nama buket..." value="<?= htmlspecialchars($cari) ?>">
        <select name="kategori" class="form-input">
            <?php foreach ($daftar_kategori as$kat): ?>
                <option value="<?= htmlspecialchars($kat) ?>" <?= $kategori ===$kat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kat) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Cari</button>
    </form>

    <div class="product-grid">
        <?php if ($q_produk && mysqli_num_rows($q_produk) > 0): ?>
            <?php while ($p = mysqli_fetch_assoc($q_produk)): ?>
                <div class="product-card">
                    <img src="../assets/images/<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>" class="product-img">
                    <div class="product-body">
                        <span class="product-cat"><?= htmlspecialchars($p['kategori']) ?></span>
                        <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
                        <p class="product-price"><?= formatRupiah((int)$p['harga']) ?></p>
                        <p class="product-stock">Stok: <?= (int)$p['stok'] ?></p>
                        <div class="product-actions">
                            <a href="detail_produk.php?id=<?= (int)$p['id_produk'] ?>" class="btn-outline">Detail</a>
                            
                        </div>
                    </div><a href="../proses/proses_keranjang.php?id=<?= (int)$p['id_produk'] ?>" class="btn-primary">+ Keranjang</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-note">Produk buket tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>