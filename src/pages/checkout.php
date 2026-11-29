
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Memastikan keranjang tersedia
if (empty($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    header("Location: keranjang.php");
    exit;
}

// Mengambil ID produk dari keranjang
$ids = array_map('intval', array_keys($_SESSION['keranjang']));
$id_list = implode(',', $ids);

// Mengambil data produk dari database
$q_items = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk IN ($id_list)");

$items = [];
$total_harga = 0;

while ($row = mysqli_fetch_assoc($q_items)) {
    $id_p = (int)$row['id_produk'];

    // Mengambil jumlah produk dari session keranjang
    $qty = min(
        (int)($_SESSION['keranjang'][$id_p]['jumlah'] ?? 0),
        (int)$row['stok']
    );

    if ($qty > 0) {
        $subtotal = (int)$row['harga'] * $qty;
        $total_harga += $subtotal;

        $row['qty'] = $qty;
        $row['subtotal'] = $subtotal;

        $items[] = $row;
    }
}

// Memastikan produk masih tersedia
if (empty($items)) {
    header("Location: keranjang.php");
    exit;
}

// Memanggil Navbar
include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="page-head">
        <h1>Checkout Pesanan</h1>
        <p>Lengkapi detail pengiriman dan kartu ucapan buket.</p>
    </div>

    <div class="checkout-layout">

        <!-- Form data pelanggan -->
        <form method="POST" action="../proses/proses_checkout.php" class="form-card">

            <div class="form-group">
                <label for="nama_pelanggan">
                    Nama Lengkap Penerima / Pemesan
                </label>

                <input
                    type="text"
                    id="nama_pelanggan"
                    name="nama_pelanggan"
                    class="form-input"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP / WhatsApp</label>

                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    class="form-input"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_kirim">Tanggal Pengiriman</label>

                <input
                    type="date"
                    id="tanggal_kirim"
                    name="tanggal_kirim"
                    class="form-input"
                    min="<?= date('Y-m-d') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="alamat_pengiriman">
                    Alamat Pengiriman Lengkap
                </label>

                <textarea
                    id="alamat_pengiriman"
                    name="alamat_pengiriman"
                    rows="3"
                    class="form-input"
                    required
                ></textarea>
            </div>

            <div class="form-group">
                <label for="catatan_kartu">
                    Catatan Kartu Ucapan (Opsional)
                </label>

                <textarea
                    id="catatan_kartu"
                    name="catatan_kartu"
                    rows="3"
                    class="form-input"
                    placeholder="Contoh: Selamat wisuda ya, semoga sukses selalu!"
                ></textarea>
            </div>

            <button type="submit" class="btn-primary">
                Buat Pesanan
            </button>

        </form>

        <!-- Ringkasan pesanan -->
        <div class="summary-card">
            <h3>Ringkasan Pesanan</h3>

            <?php foreach ($items as $it): ?>
                <div class="summary-row">
                    <span>
                        <?= htmlspecialchars($it['nama_produk']) ?>
                        (x<?= (int)$it['qty'] ?>)
                    </span>

                    <strong>
                        <?= formatRupiah((int)$it['subtotal']) ?>
                    </strong>
                </div>
            <?php endforeach; ?>

            <hr class="sep">

            <div class="summary-row total-row">
                <span>Total Bayar</span>

                <strong>
                    <?= formatRupiah($total_harga) ?>
                </strong>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
