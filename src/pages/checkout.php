<?php
require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    header("Location: keranjang.php");
    exit;
}

$ids = array_map('intval', array_keys($_SESSION['keranjang']));
$id_list = implode(',', $ids);
$q_items = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk IN ($id_list)");

$items = [];
$total_harga = 0;
while ($row = mysqli_fetch_assoc($q_items)) {
    $id_p = (int)$row['id_produk'];
    $qty = min((int)$_SESSION['keranjang'][$id_p], (int)$row['stok']);
    if ($qty > 0) {
        $subtotal = (int)$row['harga'] * $qty;
        $total_harga += $subtotal;
        $row['qty'] = $qty;
        $row['subtotal'] = $subtotal;
        $items[] = $row;
    }
}

if (empty($items)) {
    header("Location: keranjang.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = mysqli_real_escape_string($conn, trim($_POST['nama_pelanggan'] ?? ''));
    $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp'] ?? ''));
    $alamat_pengiriman = mysqli_real_escape_string($conn, trim($_POST['alamat_pengiriman'] ?? ''));
    $tanggal_kirim = mysqli_real_escape_string($conn, trim($_POST['tanggal_kirim'] ?? ''));
    $catatan_kartu = mysqli_real_escape_string($conn, trim($_POST['catatan_kartu'] ?? ''));

    if ($nama_pelanggan === '' || $no_hp === '' || $alamat_pengiriman === '' || $tanggal_kirim === '') {
        $error = "Nama pelanggan, nomor HP, alamat pengiriman, dan tanggal kirim wajib diisi.";
    } else {
        $kode_pesanan = 'BKT-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $sql_pesanan = "INSERT INTO pesanan (
            kode_pesanan, nama_pelanggan, no_hp, alamat_pengiriman, catatan_kartu, tanggal_kirim, total_harga, status_pesanan
        ) VALUES (
            '$kode_pesanan', '$nama_pelanggan', '$no_hp', '$alamat_pengiriman', '$catatan_kartu', '$tanggal_kirim', $total_harga, 'Menunggu Pembayaran'
        )";

        if (mysqli_query($conn, $sql_pesanan)) {
            $id_pesanan = mysqli_insert_id($conn);

            foreach ($items as $it) {
                $id_p = (int)$it['id_produk'];
                $qty = (int)$it['qty'];
                $harga_satuan = (int)$it['harga'];
                $subtotal = (int)$it['subtotal'];

                mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan, subtotal)
                    VALUES ($id_pesanan, $id_p, $qty, $harga_satuan, $subtotal)");

                mysqli_query($conn, "UPDATE produk SET stok = GREATEST(0, stok - $qty) WHERE id_produk = $id_p");
            }

            unset($_SESSION['keranjang']);
            header("Location: konfirmasi.php?kode=" . urlencode($kode_pesanan));
            exit;
        } else {
            $error = "Gagal menyimpan pesanan: " . mysqli_error($conn);
        }
    }
}

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="page-head">
        <h1>Checkout Pesanan</h1>
        <p>Lengkapi detail pengiriman dan kartu ucapan buket.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="checkout-layout">
        <form method="POST" class="form-card">
            <div class="form-group">
                <label for="nama_pelanggan">Nama Lengkap Penerima / Pemesan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP / WhatsApp</label>
                <input type="text" id="no_hp" name="no_hp" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="tanggal_kirim">Tanggal Pengiriman</label>
                <input type="date" id="tanggal_kirim" name="tanggal_kirim" class="form-input" min="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat_pengiriman">Alamat Pengiriman Lengkap</label>
                <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" class="form-input" required></textarea>
            </div>

            <div class="form-group">
                <label for="catatan_kartu">Catatan Kartu Ucapan (Opsional)</label>
                <textarea id="catatan_kartu" name="catatan_kartu" rows="3" class="form-input" placeholder="Contoh: Selamat wisuda ya, semoga sukses selalu!"></textarea>
            </div>

            <button type="submit" class="btn-primary">Buat Pesanan</button>
        </form>

        <div class="summary-card">
            <h3>Ringkasan Pesanan</h3>
            <?php foreach ($items as $it): ?>
                <div class="summary-row">
                    <span><?= htmlspecialchars($it['nama_produk']) ?> (x<?= (int)$it['qty'] ?>)</span>
                    <strong><?= formatRupiah((int)$it['subtotal']) ?></strong>
                </div>
            <?php endforeach; ?>
            <hr class="sep">
            <div class="summary-row total-row">
                <span>Total Bayar</span>
                <strong><?= formatRupiah($total_harga) ?></strong>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>