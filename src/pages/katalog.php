
<?php
// Menghubungkan halaman katalog dengan database
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil input kategori dari URL
$kategori = isset($_GET['kategori'])
    ? trim($_GET['kategori'])
    : '';

// Mengambil input pencarian dari URL
$cari = isset($_GET['cari'])
    ? trim($_GET['cari'])
    : '';

// Query dasar untuk mengambil produk yang tersedia
$sql = "SELECT * FROM produk WHERE stok > 0";

// Memastikan produk berstatus tersedia
$sql .= " AND status_produk = 'tersedia'";

// Filter berdasarkan kategori yang dipilih
if ($kategori !== '' && $kategori !== 'Semua') {
    $kat_safe = mysqli_real_escape_string($conn, $kategori);
    $sql .= " AND kategori = '$kat_safe'";
}

// Filter berdasarkan kata kunci pencarian
if ($cari !== '') {
    $cari_safe = mysqli_real_escape_string($conn, $cari);

    $sql .= " AND (
        nama_produk LIKE '%$cari_safe%'
        OR deskripsi LIKE '%$cari_safe%'
    )";
}

// Mengurutkan produk berdasarkan ID terbaru
$sql .= " ORDER BY id_produk DESC";

// Menjalankan query
$q_produk = mysqli_query($conn, $sql);

// Daftar kategori yang tersedia pada katalog
$daftar_kategori = [
    'Semua',
    'Bunga Segar',
    'Buket Uang',
    'Buket Snack',
    'Bunga Artifisial',
    'Custom'
];

// Memanggil navbar
include __DIR__ . '/../components/novbar.php';
?>

<div class="container catalog-page">

    <!-- Banner judul katalog -->
    <section class="catalog-banner">
        <div class="catalog-banner-content">
            <span class="catalog-subtitle">
                SPECIAL FOR EVERY MOMENT
            </span>

            <h1>Katalog Buket ♡</h1>

            <p>
                Pilih buket terbaik untuk wisuda, ulang tahun,
                anniversary, atau momen spesial lainnya ♡
            </p>
        </div>

        <div class="catalog-banner-decoration">
            ♡
        </div>
    </section>

    <!-- Filter kategori dan pencarian -->
    <section class="catalog-filter">

        <!-- Tombol kategori -->
        <div class="catalog-categories">

            <?php foreach ($daftar_kategori as $kat): ?>

                <a
                    href="katalog.php?kategori=<?= urlencode($kat) ?>&cari=<?= urlencode($cari) ?>"
                    class="catalog-category <?= 
                        ($kategori === $kat || ($kategori === '' && $kat === 'Semua'))
                        ? 'active' : ''
                    ?>"
                >

                    <?php
                    $ikon = [
                        'Semua' => '▦',
                        'Bunga Segar' => '🌸',
                        'Buket Uang' => '💰',
                        'Buket Snack' => '🎁',
                        'Bunga Artifisial' => '🌿',
                        'Custom' => '⭐'
                    ];
                    ?>

                    <span><?= $ikon[$kat] ?></span>
                    <?= htmlspecialchars($kat) ?>

                </a>

            <?php endforeach; ?>

        </div>

        <!-- Form pencarian -->
        <form method="GET" class="catalog-search">

            <input
                type="hidden"
                name="kategori"
                value="<?= htmlspecialchars($kategori) ?>"
            >

            <span class="search-icon">⌕</span>

            <input
                type="text"
                name="cari"
                placeholder="Cari produk..."
                value="<?= htmlspecialchars($cari) ?>"
            >

            <button type="submit">Cari</button>

        </form>

    </section>

    <!-- Judul bagian produk -->
    <div class="catalog-section-heading">
        <div>
            <span>OUR COLLECTION</span>
            <h2>Pilihan Buket</h2>
        </div>

        <p>Temukan buket cantik untuk orang tersayang ♡</p>
    </div>

    <!-- Menampilkan daftar produk -->
    <div class="product-grid catalog-product-grid">

        <?php if ($q_produk && mysqli_num_rows($q_produk) > 0): ?>

            <?php while ($p = mysqli_fetch_assoc($q_produk)): ?>

                <div class="product-card catalog-product-card">

                    <!-- Gambar produk -->
                    <div class="catalog-image-wrapper">

                        <img
                            src="../assets/images/<?= htmlspecialchars($p['gambar'] ?? '') ?>"
                            alt="<?= htmlspecialchars($p['nama_produk']) ?>"
                            class="product-img"
                        >

                        <span class="product-cat catalog-product-cat">
                            <?= htmlspecialchars($p['kategori']) ?>
                        </span>

                    </div>

                    <div class="product-body">

                        <!-- Nama produk -->
                        <h3>
                            <?= htmlspecialchars($p['nama_produk']) ?>
                        </h3>

                        <!-- Harga produk -->
                        <p class="product-price">
                            <?= formatRupiah((int)$p['harga']) ?>
                        </p>

                        <!-- Stok produk -->
                        <p class="product-stock">
                            <span>●</span>
                            Stok: <?= (int)$p['stok'] ?>
                        </p>

                        <!-- Tombol detail dan keranjang -->
                        <div class="product-actions catalog-product-actions">

                            <a
                                href="detail_produk.php?id=<?= (int)$p['id_produk'] ?>"
                                class="btn-outline"
                            >
                                ⌕ Detail
                            </a>

                            <a
                                href="../proses/proses_keranjang.php?id=<?= (int)$p['id_produk'] ?>"
                                class="btn-primary"
                            >
                                🛒 + Keranjang
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <!-- Pesan jika produk tidak ditemukan -->
            <p class="empty-note">
                Produk buket tidak ditemukan.
            </p>

        <?php endif; ?>

    </div>

</div>

<!-- Memanggil footer -->
<?php include __DIR__ . '/../components/footer.php'; ?>
