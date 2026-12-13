
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil kode pesanan dari URL
$kode = trim($_GET['kode'] ?? '');
$pesanan = null;
$boleh_bayar = false;

// Mengambil data pesanan dan pelanggan
if ($kode !== '') {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT
            pesanan.kode_pesanan,
            pelanggan.nama_pelanggan,
            pesanan.tanggal_pengiriman,
            pesanan.total_harga,
            pesanan.status_pesanan,
            pesanan.metode_pengiriman,
            pesanan.nama_zona_pengiriman,
            pesanan.ongkir,
            pesanan.status_validasi_ongkir,
            pesanan.status_persetujuan_ongkir
        FROM pesanan
        JOIN pelanggan
            ON pesanan.id_pelanggan = pelanggan.id_pelanggan
        WHERE pesanan.kode_pesanan = ?
        LIMIT 1"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $kode);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $pesanan = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
    }

    // Memeriksa apakah pesanan sudah boleh melakukan pembayaran
    if ($pesanan) {

        // Ambil sendiri tidak memerlukan validasi ongkir
        if ($pesanan['metode_pengiriman'] === 'ambil_sendiri') {
            $boleh_bayar = true;
        }

        // Pengiriman harus divalidasi admin terlebih dahulu
        elseif (
            $pesanan['metode_pengiriman'] === 'diantar' &&
            $pesanan['status_validasi_ongkir'] === 'disetujui' &&
            in_array(
                $pesanan['status_persetujuan_ongkir'],
                ['tidak diperlukan', 'disetujui'],
                true
            )
        ) {
            $boleh_bayar = true;
        }
    }
}

// Memanggil navbar
include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT KONFIRMASI PESANAN — SOFT LAVENDER & MULTI-SIDE
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.bc-info-page {
    --lav-bg: #d8c3f8;
    --lav-bg-grad: linear-gradient(135deg, #cbb2f5 0%, #e2d1fc 52%, #f5d9ec 100%);
    --lav-card: rgba(251, 246, 255, 0.92);
    --lav-soft-card: rgba(243, 232, 255, 0.88);
    --lav-border: rgba(139, 92, 246, 0.32);
    --lav-border-soft: rgba(255, 255, 255, 0.78);
    --lav-ink: #190830;
    --lav-body: #361863;
    --lav-muted: #5b3a8c;
    --lav-primary: #6d28d9;
    --lav-accent: #c026d3;
    --lav-rose: #be185d;
    --lav-btn: linear-gradient(135deg, #6d28d9 0%, #c026d3 100%);
    --lav-ease: cubic-bezier(0.22, 1, 0.36, 1);
    --lav-spring: cubic-bezier(0.34, 1.45, 0.64, 1);

    min-height: 75vh;
    background-color: var(--lav-bg);
    background-image:
        radial-gradient(circle at 82% 85%, rgba(255, 228, 242, 0.85) 0%, transparent 45%),
        radial-gradient(circle at 18% 15%, rgba(167, 139, 250, 0.55) 0%, transparent 50%),
        var(--lav-bg-grad);
    padding: 40px 6% 80px;
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    color: var(--lav-ink);
    overflow-x: clip;
}

.bc-info-page *,
.bc-info-page *::before,
.bc-info-page *::after {
    box-sizing: border-box;
}

.bc-info-page .container {
    max-width: 740px;
    margin: 0 auto;
    padding: 0;
}

.bc-info-page .confirm-box {
    position: relative;
    overflow: hidden;
    padding: 36px 34px;
    border-radius: 26px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 36px rgba(88, 28, 135, 0.14);
    text-align: center;
    animation: bcInfoFromBottom 0.68s var(--lav-ease) both;
}

.bc-info-page .confirm-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.bc-info-page .confirm-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 68px;
    height: 68px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 32px;
    box-shadow: 0 10px 22px rgba(109, 40, 217, 0.18);
    animation: bcInfoFromTop 0.65s var(--lav-spring) 0.08s both, bcInfoFloat 3.8s ease-in-out 0.8s infinite;
}

.bc-info-page .confirm-box h1 {
    margin: 0 0 10px;
    font-family: Georgia, serif;
    font-size: clamp(26px, 3.6vw, 34px);
    font-weight: 700;
    color: var(--lav-ink);
    animation: bcInfoFromLeft 0.65s var(--lav-ease) 0.12s both;
}

.bc-info-page .confirm-box > p {
    margin: 0 auto 20px;
    max-width: 520px;
    font-size: 13.5px;
    line-height: 1.7;
    color: var(--lav-body);
    font-weight: 500;
    animation: bcInfoFromRight 0.65s var(--lav-ease) 0.16s both;
}

.bc-info-page .kode-box {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 13px 26px;
    margin: 0 auto 24px;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(252, 246, 255, 0.98) 0%, rgba(239, 222, 252, 0.96) 100%);
    border: 1.5px dashed var(--lav-primary);
    color: var(--lav-primary);
    font-family: 'Plus Jakarta Sans', monospace;
    font-size: 18px;
    font-weight: 800;
    letter-spacing: 1.4px;
    cursor: pointer;
    box-shadow: 0 10px 22px rgba(109, 40, 217, 0.14);
    animation: bcInfoFromTop 0.68s var(--lav-spring) 0.2s both;
    transition: transform 0.26s var(--lav-spring), box-shadow 0.24s ease, background-color 0.22s ease;
}

.bc-info-page .kode-box:hover {
    transform: translate3d(0, -3px, 0) scale(1.02);
    box-shadow: 0 14px 28px rgba(109, 40, 217, 0.22);
}

.bc-info-page .kode-box:active {
    transform: translate3d(0, 1px, 0) scale(0.97);
}

.bc-info-page .confirm-details {
    text-align: left;
    padding: 18px 22px;
    margin-bottom: 26px;
    border-radius: 20px;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-border);
    animation: bcInfoFromLeft 0.68s var(--lav-ease) 0.24s both;
}

.bc-info-page .confirm-details p {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin: 0;
    padding: 11px 0;
    border-bottom: 1px dashed var(--lav-border);
    font-size: 13.5px;
    color: var(--lav-body);
    font-weight: 600;
    transition: padding-left 0.2s var(--lav-ease);
}

.bc-info-page .confirm-details p:hover {
    padding-left: 4px;
}

.bc-info-page .confirm-details p:last-child {
    border-bottom: none;
}

.bc-info-page .confirm-details strong {
    color: var(--lav-ink);
    font-weight: 700;
}

.bc-info-page .confirm-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    animation: bcInfoFromRight 0.68s var(--lav-ease) 0.28s both;
}

.bc-info-page .btn-primary {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 46px;
    padding: 0 24px;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
    transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease, filter 0.22s ease;
}

.bc-info-page .btn-primary:hover {
    transform: translate3d(0, -2px, 0) scale(1.02);
    box-shadow: 0 14px 26px -5px rgba(192, 38, 211, 0.5);
    filter: brightness(1.04);
}

.bc-info-page .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

.bc-info-page .btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 46px;
    padding: 0 22px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.88);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-ink);
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.26s var(--lav-spring), background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease;
}

.bc-info-page .btn-outline:hover {
    background: var(--lav-soft-card);
    border-color: var(--lav-primary);
    color: var(--lav-primary);
    transform: translate3d(0, -2px, 0);
}

.bc-info-page .btn-outline:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

/* Visual Feedback Toast */
.bc-info-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 9999;
    padding: 12px 18px;
    border-radius: 999px;
    background: #190830;
    color: #ffffff;
    border: 1.5px solid rgba(255, 255, 255, 0.75);
    box-shadow: 0 12px 26px rgba(25, 8, 48, 0.28);
    font-size: 12.5px;
    font-weight: 600;
    opacity: 0;
    transform: translate3d(0, 14px, 0);
    pointer-events: none;
    transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}

.bc-info-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

@keyframes bcInfoFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcInfoFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcInfoFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcInfoFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcInfoFloat {
    0%, 100% { transform: translate3d(0, 0, 0); }
    50% { transform: translate3d(0, -6px, 0); }
}

@media (prefers-reduced-motion: reduce) {
    .bc-info-page,
    .bc-info-page *,
    .bc-info-page *::before,
    .bc-info-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

@media (max-width: 600px) {
    .bc-info-page {
        padding: 24px 4.5% 60px;
    }

    .bc-info-page .confirm-box {
        padding: 24px 18px;
        border-radius: 20px;
    }

    .bc-info-page .kode-box {
        font-size: 15.5px;
        padding: 11px 20px;
    }

    .bc-info-page .confirm-actions {
        flex-direction: column;
        align-items: stretch;
    }
}
</style>

<div class="bc-info-page">
    <div class="container">
        <div class="confirm-box">

            <?php if ($pesanan): ?>

                <i class="fa-solid fa-circle-check confirm-icon"></i>

                <h1>Pesanan Berhasil Dibuat</h1>

                <p>
                    Simpan kode pesanan berikut untuk melakukan
                    pembayaran dan melacak status pesanan:
                </p>

                <div class="kode-box" id="bcKodeBox" title="Klik untuk menyalin kode pesanan">
                    <?= htmlspecialchars($pesanan['kode_pesanan']) ?>
                </div>

                <div class="confirm-details">

                    <p>
                        <strong>Nama:</strong>
                        <?= htmlspecialchars($pesanan['nama_pelanggan']) ?>
                    </p>

                    <p>
                        <strong>Tanggal Kirim:</strong>
                        <?= htmlspecialchars($pesanan['tanggal_pengiriman']) ?>
                    </p>

                    <p>
                        <strong>Metode Pengiriman:</strong>
                        <?= $pesanan['metode_pengiriman'] === 'ambil_sendiri'
                            ? 'Ambil Sendiri'
                            : ($pesanan['metode_pengiriman'] === 'diantar'
                                ? 'Diantar'
                                : 'Belum ditentukan') ?>
                    </p>

                    <?php if ($pesanan['metode_pengiriman'] === 'diantar'): ?>

                        <p>
                            <strong>Zona Pengiriman:</strong>
                            <?= htmlspecialchars($pesanan['nama_zona_pengiriman'] ?? '-') ?>
                        </p>

                        <p>
                            <strong>Biaya Ongkir:</strong>
                            <?= formatRupiah((int)$pesanan['ongkir']) ?>
                        </p>

                        <p>
                            <strong>Status Validasi Ongkir:</strong>
                            <?= htmlspecialchars($pesanan['status_validasi_ongkir']) ?>
                        </p>

                        <p>
                            <strong>Persetujuan Ongkir:</strong>
                            <?= htmlspecialchars($pesanan['status_persetujuan_ongkir']) ?>
                        </p>

                    <?php else: ?>

                        <p>
                            <strong>Biaya Ongkir:</strong>
                            <?= formatRupiah(0) ?>
                        </p>

                    <?php endif; ?>

                    <p>
                        <strong>Total Pembayaran:</strong>
                        <?= formatRupiah((int)$pesanan['total_harga']) ?>
                    </p>

                    <p>
                        <strong>Status Pesanan:</strong>
                        <?= htmlspecialchars($pesanan['status_pesanan']) ?>
                    </p>

                </div>

                <?php if ($boleh_bayar): ?>

                    <p>
                        Pesanan sudah dapat dilanjutkan ke tahap pembayaran.
                    </p>

                    <div class="confirm-actions">

                        <a
                            href="pembayaran.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                            class="btn-primary js-info-toast"
                            data-msg="Membuka halaman upload bukti pembayaran..."
                        >
                            Upload Bukti Pembayaran
                        </a>

                        <a
                            href="tracking.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                            class="btn-outline js-info-toast"
                            data-msg="Membuka halaman lacak pesanan..."
                        >
                            Lacak Pesanan
                        </a>

                    </div>

                <?php else: ?>

                    <p>
                        <?php if ($pesanan['metode_pengiriman'] === 'diantar'): ?>

                            Pesanan kamu sedang menunggu validasi ongkir dari admin.
                            Pembayaran belum dapat dilakukan sampai admin menyelesaikan
                            validasi alamat dan biaya pengiriman.

                        <?php else: ?>

                            Pesanan belum dapat dilanjutkan ke pembayaran.
                            Silakan hubungi admin untuk mendapatkan informasi lebih lanjut.

                        <?php endif; ?>
                    </p>

                    <div class="confirm-actions">

                        <a
                            href="tracking.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                            class="btn-primary js-info-toast"
                            data-msg="Membuka halaman lacak pesanan..."
                        >
                            Lacak Pesanan
                        </a>

                    </div>

                <?php endif; ?>

            <?php else: ?>

                <h1>Kode Pesanan Tidak Ditemukan</h1>

                <p>
                    Silakan periksa kembali kode pesanan kamu
                    atau cek pada halaman lacak pesanan.
                </p>

                <a
                    href="tracking.php"
                    class="btn-primary js-info-toast"
                    data-msg="Membuka halaman lacak pesanan..."
                >
                    Ke Halaman Lacak Pesanan
                </a>

            <?php endif; ?>

        </div>
    </div>
</div>

<div class="bc-info-toast" id="bcInfoToast" role="status" aria-live="polite"></div>

<script>
(function () {
    const kodeBox = document.getElementById('bcKodeBox');
    const toast = document.getElementById('bcInfoToast');

    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg + ' ♡';
        toast.classList.add('show');
        clearTimeout(showToast._t);
        showToast._t = setTimeout(() => toast.classList.remove('show'), 2100);
    }

    if (kodeBox) {
        kodeBox.addEventListener('click', function () {
            const kodeText = this.textContent.trim();

            if (navigator.clipboard && kodeText) {
                navigator.clipboard.writeText(kodeText).catch(() => {});
            }

            showToast('Kode ' + kodeText + ' disalin');
        });
    }

    document.querySelectorAll('.js-info-toast').forEach((link) => {
        link.addEventListener('click', function () {
            showToast(this.getAttribute('data-msg') || 'Membuka halaman...');
        });
    });
})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>
