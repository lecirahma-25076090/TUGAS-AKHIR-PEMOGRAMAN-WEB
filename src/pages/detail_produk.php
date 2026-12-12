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

function hitungHargaUkuran($harga_dasar, $ukuran)
{
    $multipliers = [
        'kecil'    => 1.0,
        'menengah' => 1.3,
        'besar'    => 1.6,
    ];
    $mult = $multipliers[$ukuran] ?? 1.0;
    return (int)(round(((float)$harga_dasar * $mult) / 5000) * 5000);
}

$harga_kecil    = hitungHargaUkuran($produk['harga'], 'kecil');
$harga_menengah = hitungHargaUkuran($produk['harga'], 'menengah');
$harga_besar    = hitungHargaUkuran($produk['harga'], 'besar');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $qty = max(1, min((int)$produk['stok'], (int)($_POST['jumlah'] ?? 1)));
    $ukuran_dipilih = strtolower(trim($_POST['ukuran'] ?? 'kecil'));
    if (!in_array($ukuran_dipilih, ['kecil', 'menengah', 'besar'], true)) {
        $ukuran_dipilih = 'kecil';
    }
    $harga_ukuran = hitungHargaUkuran($produk['harga'], $ukuran_dipilih);
    $cart_key = $id . '_' . $ukuran_dipilih;

    if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    $sekarang = 0;
    if (isset($_SESSION['keranjang'][$cart_key])) {
        $sekarang = is_array($_SESSION['keranjang'][$cart_key])
            ? (int)($_SESSION['keranjang'][$cart_key]['jumlah'] ?? 0)
            : (int)$_SESSION['keranjang'][$cart_key];
    }

    $jumlah_baru = min((int)$produk['stok'], $sekarang + $qty);
    $_SESSION['keranjang'][$cart_key] = [
        'id_produk' => (int)$produk['id_produk'],
        'nama'      => $produk['nama_produk'],
        'ukuran'    => $ukuran_dipilih,
        'harga'     => (float)$harga_ukuran,
        'gambar'    => $produk['gambar'],
        'jumlah'    => $jumlah_baru,
        'stok'      => (int)$produk['stok'],
    ];
    header("Location: keranjang.php");
    exit;
}

include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT DETAIL PRODUK — SOFT LAVENDER & MULTI-SIDE
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.bc-detail-page {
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
    padding: 32px 6% 72px;
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    color: var(--lav-ink);
    overflow-x: clip;
}

.bc-detail-page *,
.bc-detail-page *::before,
.bc-detail-page *::after {
    box-sizing: border-box;
}

.bc-detail-inner {
    max-width: 1140px;
    margin: 0 auto;
}

.bc-detail-page .back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    margin-bottom: 22px;
    border-radius: 999px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    color: var(--lav-ink);
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(88, 28, 135, 0.1);
    animation: bcDetailFromTop 0.6s var(--lav-ease) both;
    transition: transform 0.25s var(--lav-spring), background-color 0.22s ease, color 0.22s ease, border-color 0.22s ease;
}

.bc-detail-page .back-link:hover {
    background: var(--lav-primary);
    border-color: var(--lav-primary);
    color: #ffffff;
    transform: translate3d(-3px, -2px, 0);
}

.bc-detail-page .detail-product-box {
    position: relative;
    overflow: hidden;
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.15fr);
    gap: 32px;
    align-items: center;
    padding: 32px;
    border-radius: 26px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 36px rgba(88, 28, 135, 0.14);
    animation: bcDetailFromBottom 0.68s var(--lav-ease) 0.06s both;
}

.bc-detail-page .detail-product-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.bc-detail-page .detail-img-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    background: linear-gradient(145deg, rgba(252, 246, 255, 0.95) 0%, rgba(235, 217, 250, 0.92) 100%);
    border: 1.5px solid var(--lav-border);
    padding: 16px;
    box-shadow: 0 12px 26px rgba(88, 28, 135, 0.1);
    animation: bcDetailFromLeft 0.72s var(--lav-ease) 0.12s both;
}

.bc-detail-page .detail-img {
    display: block;
    width: 100%;
    max-height: 400px;
    object-fit: cover;
    border-radius: 14px;
    transition: transform 0.38s var(--lav-spring);
}

.bc-detail-page .detail-img-wrap:hover .detail-img {
    transform: scale(1.04);
}

.bc-detail-page .detail-info {
    display: flex;
    flex-direction: column;
    animation: bcDetailFromRight 0.72s var(--lav-ease) 0.16s both;
}

.bc-detail-page .product-cat {
    display: inline-block;
    width: fit-content;
    padding: 6px 14px;
    margin-bottom: 12px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    animation: bcDetailFromTop 0.6s var(--lav-ease) 0.2s both;
}

.bc-detail-page .detail-info h1 {
    margin: 0 0 10px;
    font-family: Georgia, serif;
    font-size: clamp(26px, 3.4vw, 36px);
    font-weight: 700;
    line-height: 1.2;
    color: var(--lav-ink);
}

.bc-detail-page .detail-price {
    margin: 0 0 10px;
    font-size: 22px;
    font-weight: 800;
    color: var(--lav-primary);
}

.bc-detail-page .product-stock {
    margin: 0 0 16px;
    font-size: 13px;
    font-weight: 600;
    color: var(--lav-muted);
}

.bc-detail-page .product-stock strong {
    color: var(--lav-ink);
    font-weight: 800;
}

.bc-detail-page .detail-desc {
    margin: 0 0 20px;
    padding: 16px 18px;
    border-radius: 16px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
    font-size: 13.5px;
    line-height: 1.75;
    color: var(--lav-body);
    font-weight: 500;
}

.bc-size-group {
    margin-bottom: 18px;
}

.bc-size-label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--lav-body);
}

.bc-size-options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.bc-size-btn {
    padding: 9px 16px;
    border-radius: 999px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.88);
    color: var(--lav-ink);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.24s var(--lav-spring), background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
}

.bc-size-btn:hover {
    transform: translate3d(0, -2px, 0);
    border-color: var(--lav-primary);
}

.bc-size-btn.active {
    background: var(--lav-btn);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 8px 18px -4px rgba(109, 40, 217, 0.4);
}

.bc-detail-page .add-cart-form {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    animation: bcDetailFromBottom 0.68s var(--lav-ease) 0.24s both;
}

.bc-detail-page .add-cart-form label {
    font-size: 13px;
    font-weight: 700;
    color: var(--lav-body);
}

.bc-detail-page .qty-input {
    width: 82px;
    height: 46px;
    padding: 0 12px;
    border-radius: 14px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.9);
    color: var(--lav-ink);
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    text-align: center;
    outline: none;
    transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
}

.bc-detail-page .qty-input:focus {
    background: #ffffff;
    border-color: var(--lav-primary);
    box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.16);
}

.bc-detail-page .btn-primary {
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 46px;
    padding: 0 24px;
    border: none;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
    transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease, filter 0.22s ease;
}

.bc-detail-page .btn-primary::before {
    content: "";
    position: absolute;
    top: 0;
    left: -75%;
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.42), transparent);
    transform: skewX(-25deg);
    animation: bcDetailShine 4.2s infinite;
}

.bc-detail-page .btn-primary:hover {
    transform: translate3d(0, -2px, 0) scale(1.02);
    box-shadow: 0 14px 26px -5px rgba(192, 38, 211, 0.5);
    filter: brightness(1.04);
}

.bc-detail-page .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

.bc-detail-page .alert-warn {
    margin: 0;
    padding: 13px 18px;
    border-radius: 14px;
    background: rgba(252, 231, 243, 0.92);
    border: 1.5px solid var(--lav-rose);
    color: #831843;
    font-size: 13px;
    font-weight: 700;
}

@keyframes bcDetailFromTop {
    from { opacity: 0; transform: translate3d(0, -22px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcDetailFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcDetailFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcDetailFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcDetailShine {
    0%, 65% { left: -75%; }
    100% { left: 135%; }
}

@media (prefers-reduced-motion: reduce) {
    .bc-detail-page,
    .bc-detail-page *,
    .bc-detail-page *::before,
    .bc-detail-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

@media (max-width: 860px) {
    .bc-detail-page .detail-product-box {
        grid-template-columns: minmax(0, 1fr);
        padding: 22px;
        gap: 22px;
    }
}

@media (max-width: 540px) {
    .bc-detail-page {
        padding: 22px 4.5% 56px;
    }

    .bc-detail-page .detail-product-box {
        padding: 18px;
        border-radius: 20px;
    }

    .bc-detail-page .btn-primary {
        width: 100%;
    }
}
</style>

<div class="bc-detail-page">
    <div class="container bc-detail-inner">
        <a href="katalog.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog</a>

        <div class="detail-product-box">
            <div class="detail-img-wrap">
                <img src="../assets/images/<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['nama_produk']) ?>" class="detail-img">
            </div>
            <div class="detail-info">
                <span class="product-cat"><?= htmlspecialchars($produk['kategori']) ?></span>
                <h1><?= htmlspecialchars($produk['nama_produk']) ?></h1>
                <p class="detail-price" id="detailPriceDisplay"><?= formatRupiah($harga_kecil) ?></p>
                <p class="product-stock">Stok tersedia: <strong><?= (int)$produk['stok'] ?></strong></p>
                <p class="detail-desc"><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>

                <?php if ((int)$produk['stok'] > 0): ?>
                    <form method="POST" class="add-cart-form">
                        <div class="bc-size-group" style="width: 100%;">
                            <label class="bc-size-label">Pilih Ukuran Buket:</label>
                            <div class="bc-size-options" id="bcSizeOptions">
                                <button type="button" class="bc-size-btn active" data-size="kecil" data-price="<?= $harga_kecil ?>">Kecil</button>
                                <button type="button" class="bc-size-btn" data-size="menengah" data-price="<?= $harga_menengah ?>">Menengah</button>
                                <button type="button" class="bc-size-btn" data-size="besar" data-price="<?= $harga_besar ?>">Besar</button>
                            </div>
                        </div>
                        <input type="hidden" name="ukuran" id="bcUkuranInput" value="kecil">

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
</div>

<script>
(function () {
    const sizeBtns = document.querySelectorAll('#bcSizeOptions .bc-size-btn');
    const sizeInput = document.getElementById('bcUkuranInput');
    const priceDisplay = document.getElementById('detailPriceDisplay');

    function formatIdr(val) {
        return 'Rp ' + Math.round(val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    sizeBtns.forEach((btn) => {
        btn.addEventListener('click', function () {
            sizeBtns.forEach((b) => b.classList.remove('active'));
            this.classList.add('active');

            const chosenSize = this.getAttribute('data-size') || 'kecil';
            const chosenPrice = Number(this.getAttribute('data-price') || 0);

            if (sizeInput) sizeInput.value = chosenSize;
            if (priceDisplay && chosenPrice > 0) {
                priceDisplay.textContent = formatIdr(chosenPrice);
            }
        });
    });
})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>