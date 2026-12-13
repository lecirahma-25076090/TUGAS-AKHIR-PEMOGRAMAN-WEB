<?php
require_once __DIR__ . '/../config/koneksi.php';

$kode = isset($_GET['kode']) ? trim($_GET['kode']) : '';

if ($kode === '') {
    header("Location: custom_bouquet.php");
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
    die("Data Custom Bouquet tidak ditemukan.");
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$status = $custom['status_custom'];
$harga = $custom['harga_penawaran'];
?>

<?php include __DIR__ . '/../components/novbar.php'; ?>

<style>
.status-custom {
    max-width: 850px;
    margin: 50px auto;
    padding: 30px;
    background: #FDEFEF;
    border: 1.5px solid #f4d8d8;
    border-radius: 16px;
    box-shadow: 0 5px 25px rgba(81, 16, 16, 0.08);
    font-family: Arial, sans-serif;
    color: #511010;
}

.status-custom h2 {
    color: #8B1E1E;
    margin-bottom: 8px;
}

.status-custom .kode {
    color: #8B1E1E;
    margin-bottom: 25px;
}

.status-custom .info {
    background: #FCE9E9;
    border: 1px solid #ecc6c6;
    border-radius: 10px;
    padding: 18px;
    margin-bottom: 20px;
}

.status-custom .info h3 {
    margin-top: 0;
    color: #511010;
}

.status-custom .info p {
    margin: 9px 0;
    line-height: 1.5;
}

.status-label {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    background: #F8D7D7;
    color: #8B1E1E;
    border: 1px solid #ecc6c6;
    font-size: 13px;
    font-weight: bold;
}

.harga {
    font-size: 25px;
    font-weight: bold;
    color: #8B1E1E;
    margin: 12px 0;
}

.tombol {
    display: inline-block;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
    margin: 8px 5px 0 0;
    font-size: 14px;
}

.terima {
    background: #8B1E1E;
    color: white;
}

.terima:hover {
    background: #511010;
}

.tolak {
    background: #F8D7D7;
    color: #511010;
    border: 1px solid #C74D4D;
}

.checkout {
    background: #8B1E1E;
    color: white;
}

.checkout:hover {
    background: #511010;
}

.kembali {
    background: #FCE9E9;
    color: #8B1E1E;
    border: 1px solid #ecc6c6;
}

.pesan {
    background: #FCE9E9;
    border: 1px solid #ecc6c6;
    padding: 16px;
    border-radius: 10px;
    line-height: 1.6;
    margin-top: 20px;
    color: #511010;
}
</style>

<div class="status-custom">

    <h2>Status Custom Bouquet</h2>

    <p class="kode">
        Kode pengajuan:
        <strong><?= e($custom['kode_custom']); ?></strong>
    </p>

    <div class="info">
        <p><strong>Nama pelanggan:</strong> <?= e($custom['nama_pelanggan']); ?></p>
        <p><strong>Nomor WhatsApp:</strong> <?= e($custom['no_whatsapp']); ?></p>
        <p><strong>Warna buket:</strong> <?= e($custom['warna_buket'] ?: '-'); ?></p>
        <p><strong>Jenis bunga:</strong> <?= e($custom['jenis_bunga'] ?: '-'); ?></p>
        <p><strong>Ukuran buket:</strong> <?= e($custom['ukuran_buket'] ?: '-'); ?></p>
        <p><strong>Isi buket:</strong> <?= nl2br(e($custom['isi_buket'] ?: '-')); ?></p>
        <p><strong>Catatan desain:</strong> <?= nl2br(e($custom['catatan_desain'] ?: '-')); ?></p>

        <p><strong>Budget pelanggan:</strong>
            <?= $custom['budget'] !== null
                ? 'Rp ' . number_format((float)$custom['budget'], 0, ',', '.')
                : '-'; ?>
        </p>
    </div>

    <p><strong>Status pengajuan:</strong></p>

    <span class="status-label">
        <?= e(ucwords($status)); ?>
    </span>

    <?php if ($harga !== null && $harga !== ''): ?>

        <div class="info" style="margin-top:20px;">
            <h3>Penawaran Harga dari BloomCraft</h3>

            <div class="harga">
                Rp <?= number_format((float)$harga, 0, ',', '.'); ?>
            </div>

            <p><strong>Catatan admin:</strong></p>

            <p>
                <?= nl2br(e($custom['catatan_admin'] ?: 'Tidak ada catatan tambahan.')); ?>
            </p>
        </div>

    <?php endif; ?>

    <?php if ($status === 'menunggu review'): ?>

        <div class="pesan">
            Pengajuan buket kamu sedang diperiksa oleh tim BloomCraft.
            Silakan cek kembali halaman ini setelah admin memberikan penawaran harga.
        </div>

    <?php elseif ($status === 'menunggu persetujuan pelanggan'): ?>

        <div class="pesan">
            Tim BloomCraft sudah memberikan penawaran harga.
            Silakan pilih apakah kamu menerima atau menolak penawaran tersebut.
        </div>

        <form action="../proses/proses_respon_custom.php" method="POST">

            <input type="hidden" name="id_custom"
                   value="<?= (int)$custom['id_custom']; ?>">

            <button type="submit" name="aksi" value="terima"
                    class="tombol terima">
                Terima Penawaran
            </button>

            <button type="submit" name="aksi" value="tolak"
                    class="tombol tolak"
                    onclick="return confirm('Apakah kamu yakin ingin menolak penawaran ini?')">
                Tolak Penawaran
            </button>

        </form>

    <?php elseif ($status === 'diterima'): ?>

        <?php if (empty($custom['id_pesanan'])): ?>

            <div class="pesan">
                Penawaran sudah kamu terima. Silakan lanjutkan checkout
                dengan melengkapi tanggal pengiriman dan alamat tujuan.
            </div>

            <a href="checkout_custom_bouquet.php?kode=<?= urlencode($custom['kode_custom']); ?>"
               class="tombol checkout">
                Lanjutkan Checkout
            </a>

        <?php else: ?>

            <div class="pesan">
                Custom Bouquet kamu sudah masuk ke pesanan.
                Silakan lanjutkan pembayaran menggunakan kode pesanan
                yang sudah dibuat.
            </div>

            <a href="pembayaran.php?kode=<?= urlencode($custom['id_pesanan'] ? '' : ''); ?>"
               class="tombol checkout"
               onclick="return false;">
                Pesanan sudah dibuat
            </a>

        <?php endif; ?>

    <?php elseif ($status === 'ditolak'): ?>

        <div class="pesan">
            Penawaran ini sudah ditolak. Jika masih ingin memesan buket,
            kamu dapat mengajukan desain Custom Bouquet yang baru.
        </div>

    <?php else: ?>

        <div class="pesan">
            Status pengajuan saat ini: <?= e($status); ?>.
            Silakan hubungi tim BloomCraft jika membutuhkan informasi lebih lanjut.
        </div>

    <?php endif; ?>

    <a href="katalog.php" class="tombol kembali">
        Kembali ke Katalog
    </a>

</div>