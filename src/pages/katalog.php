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

    // Mengamankan input kategori
    $kat_safe = mysqli_real_escape_string($conn, $kategori);

    $sql .= " AND kategori = '$kat_safe'";
}

// Filter berdasarkan kata kunci pencarian
if ($cari !== '') {

    // Mengamankan input pencarian
    $cari_safe = mysqli_real_escape_string($conn, $cari);

    // Mencari nama produk atau deskripsi produk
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

<div class="container">

    <!-- Judul halaman katalog -->
    <div class="page-head">
        <h1>Katalog Buket</h1>

        <p>
            Pilih buket terbaik untuk wisuda, ulang tahun,
            anniversary, atau momen spesial lainnya.
        </p>
    </div>

    <!-- Form pencarian dan filter kategori -->
    <form method="GET" class="search-filter-box">

        <!-- Input pencarian produk -->
        <input
            type="text"
            name="cari"
            class="form-input"
            placeholder="Cari nama buket..."
            value="<?= htmlspecialchars($cari) ?>"
        >

        <!-- Pilihan kategori produk -->
        <select name="kategori" class="form-input">

            <?php foreach ($daftar_kategori as $kat): ?>

                <option
                    value="<?= htmlspecialchars($kat) ?>"
                    <?= $kategori === $kat ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($kat) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <!-- Tombol pencarian -->
        <button type="submit" class="btn-primary">
            Cari
        </button>

    </form>

    <!-- Menampilkan daftar produk -->
    <div class="product-grid">

        <?php if ($q_produk && mysqli_num_rows($q_produk) > 0): ?>

            <?php while ($p = mysqli_fetch_assoc($q_produk)): ?>

                <div class="product-card">

                    <!-- Gambar produk -->
                    <img
                        src="../assets/images/<?= htmlspecialchars($p['gambar'] ?? '') ?>"
                        alt="<?= htmlspecialchars($p['nama_produk']) ?>"
                        class="product-img"
                    >

                    <div class="product-body">

                        <!-- Kategori produk -->
                        <span class="product-cat">
                            <?= htmlspecialchars($p['kategori']) ?>
                        </span>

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
                            Stok: <?= (int)$p['stok'] ?>
                        </p>

                        <!-- Tombol detail produk -->
                        <div class="product-actions">

                            <a
                                href="detail_produk.php?id=<?= (int)$p['id_produk'] ?>"
                                class="btn-outline"
                            >
                                Detail
                            </a>

                        </div>

                    </div>

                    <!-- Tombol menambahkan produk ke keranjang -->
                    <a
                        href="../proses/proses_keranjang.php?id=<?= (int)$p['id_produk'] ?>"
                        class="btn-primary"
                    >
                        + Keranjang
                    </a>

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