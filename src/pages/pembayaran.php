
<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode_default = isset($_GET['kode']) ? trim($_GET['kode']) : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';

include __DIR__ . '/../components/novbar.php';
?>

<div class="container">
    <div class="page-head">
        <h1>Konfirmasi Pembayaran</h1>
        <p>Unggah bukti transfer agar pesanan buket segera diproses.</p>
    </div>

    <?php if ($pesan): ?>
        <div class="alert-ok">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert-err">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="../proses/proses_pembayaran.php"
        enctype="multipart/form-data"
        class="form-card narrow-card"
    >
        <div class="form-group">
            <label for="kode_pesanan">Kode Pesanan</label>
            <input
                type="text"
                id="kode_pesanan"
                name="kode_pesanan"
                class="form-input"
                value="<?= htmlspecialchars($kode_default) ?>"
                placeholder="Contoh: BKT-261129-XXXX"
                required
            >
        </div>

        <div class="form-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <select
                id="metode_pembayaran"
                name="metode_pembayaran"
                class="form-input"
                required
            >
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="Transfer BCA">Transfer BCA</option>
                <option value="Transfer BRI">Transfer BRI</option>
                <option value="Transfer Mandiri">Transfer Mandiri</option>
                <option value="DANA / OVO / GoPay">DANA / OVO / GoPay</option>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_pengirim">
                Nama Pemilik Rekening / Akun Pengirim
            </label>
            <input
                type="text"
                id="nama_pengirim"
                name="nama_pengirim"
                class="form-input"
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label for="bukti_transfer">
                Bukti Transfer (JPG, PNG, WEBP)
            </label>
            <input
                type="file"
                id="bukti_transfer"
                name="bukti_transfer"
                class="form-input"
                accept=".jpg,.jpeg,.png,.webp"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Kirim Bukti Pembayaran
        </button>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
