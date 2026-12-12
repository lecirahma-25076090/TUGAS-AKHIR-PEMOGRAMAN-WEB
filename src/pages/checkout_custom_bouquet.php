
<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode = isset($_GET['kode']) ? trim($_GET['kode']) : '';

if ($kode === '') {
    header("Location: katalog.php");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM custom_bouquet WHERE kode_custom = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$custom = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$custom) {
    die("Pengajuan Custom Bouquet tidak ditemukan.");
}

if (
    $custom['status_custom'] !== 'diterima' ||
    $custom['harga_penawaran'] === null ||
    (float)$custom['harga_penawaran'] <= 0
) {
    die("Pengajuan ini belum dapat dilanjutkan ke checkout.");
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<?php include __DIR__ . '/../components/novbar.php'; ?>

<style>
.checkout-custom {
    max-width: 750px;
    margin: 45px auto;
    padding: 30px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.07);
    font-family: Arial, sans-serif;
    color: #493b36;
}

.checkout-custom h2 {
    color: #bd654d;
    margin-bottom: 10px;
}

.checkout-custom .deskripsi {
    color: #777;
    line-height: 1.6;
    margin-bottom: 25px;
}

.checkout-custom .ringkasan {
    background: #fff8f5;
    border: 1px solid #f1ddd5;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.checkout-custom .ringkasan p {
    margin: 8px 0;
}

.checkout-custom label {
    display: block;
    font-weight: bold;
    margin: 17px 0 8px;
}

.checkout-custom input,
.checkout-custom textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

.checkout-custom textarea {
    min-height: 100px;
    resize: vertical;
}

.checkout-custom button {
    margin-top: 22px;
    padding: 13px 22px;
    border: none;
    border-radius: 8px;
    background: #bd654d;
    color: white;
    font-weight: bold;
    cursor: pointer;
    font-size: 14px;
}

.checkout-custom button:hover {
    background: #a9543e;
}

.checkout-custom .catatan {
    color: #777;
    font-size: 13px;
    line-height: 1.5;
    margin-top: 10px;
}
</style>

<div class="checkout-custom">

    <h2>Detail Pengiriman Custom Bouquet</h2>

    <p class="deskripsi">
        Penawaran buket kamu sudah diterima.
        Lengkapi informasi pengiriman berikut agar pesanan dapat diproses.
    </p>

    <div class="ringkasan">
        <p><strong>Kode Custom:</strong> <?= e($custom['kode_custom']); ?></p>
        <p><strong>Nama Pelanggan:</strong> <?= e($custom['nama_pelanggan']); ?></p>
        <p><strong>Nomor WhatsApp:</strong> <?= e($custom['no_whatsapp']); ?></p>
        <p><strong>Harga Penawaran:</strong>
            <strong style="color:#bd654d;">
                Rp <?= number_format((float)$custom['harga_penawaran'], 0, ',', '.'); ?>
            </strong>
        </p>
    </div>

    <form action="../proses/proses_checkout_custom.php" method="POST">

        <input type="hidden" name="kode_custom"
               value="<?= e($custom['kode_custom']); ?>">

        <label for="tanggal_pengiriman">Tanggal Pengiriman</label>
        <input
            type="date"
            id="tanggal_pengiriman"
            name="tanggal_pengiriman"
            min="<?= date('Y-m-d'); ?>"
            required
        >

        <label for="alamat_pengiriman">Alamat Pengiriman</label>
        <textarea
            id="alamat_pengiriman"
            name="alamat_pengiriman"
            placeholder="Masukkan alamat lengkap tujuan pengiriman..."
            maxlength="2000"
            required
        ></textarea>

        <label for="catatan_kartu">Pesan pada Kartu (Opsional)</label>
        <textarea
            id="catatan_kartu"
            name="catatan_kartu"
            placeholder="Tuliskan pesan yang ingin disertakan pada buket..."
            maxlength="1000"
        ></textarea>

        <p class="catatan">
            Pastikan tanggal dan alamat pengiriman sudah benar sebelum melanjutkan.
        </p>

        <button type="submit">
            Lanjutkan Pesanan
        </button>

    </form>

</div>
