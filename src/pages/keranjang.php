<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghubungkan database
require_once __DIR__ . '/../config/koneksi.php';

function resolveCartKeyAndUkuran($raw_key, $item)
{
    $key_str = (string) $raw_key;
    $id_produk = is_array($item) ? (int) ($item['id_produk'] ?? 0) : (int) $key_str;
    $ukuran = is_array($item) ? strtolower(trim((string) ($item['ukuran'] ?? ''))) : '';

    if ($ukuran === '' && strpos($key_str, '_') !== false) {
        $parts = explode('_', $key_str, 2);
        if ($id_produk <= 0) {
            $id_produk = (int) $parts[0];
        }
        $ukuran = strtolower(trim($parts[1] ?? 'kecil'));
    }

    if (!in_array($ukuran, ['kecil', 'menengah', 'besar'], true)) {
        $ukuran = 'kecil';
    }

    return [$id_produk, $ukuran, $id_produk . '_' . $ukuran];
}

function hitungHargaKeranjangUkuran($harga_dasar, $ukuran)
{
    $multipliers = [
        'kecil'    => 1.0,
        'menengah' => 1.3,
        'besar'    => 1.6,
    ];
    $mult = $multipliers[$ukuran] ?? 1.0;
    return (float)(round(((float)$harga_dasar * $mult) / 5000) * 5000);
}

// Menghapus produk dari keranjang
if (isset($_GET['hapus'])) {
    $hapus_key = trim((string) $_GET['hapus']);

    if ($hapus_key !== '' && isset($_SESSION['keranjang'][$hapus_key])) {
        unset($_SESSION['keranjang'][$hapus_key]);
        $_SESSION['pesan_keranjang'] = 'Buket berhasil dihapus dari keranjang.';
    }

    header("Location: keranjang.php");
    exit;
}

// Memastikan keranjang berbentuk array
if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Memperbarui jumlah produk
if (isset($_POST['update']) && isset($_POST['jumlah']) && is_array($_POST['jumlah'])) {
    foreach ($_POST['jumlah'] as $key_item => $jumlah) {
        $key_item = (string) $key_item;
        $jumlah = max(1, (int) $jumlah);

        if ($key_item !== '' && isset($_SESSION['keranjang'][$key_item])) {
            $stok = isset($_SESSION['keranjang'][$key_item]['stok']) ? (int) $_SESSION['keranjang'][$key_item]['stok'] : $jumlah;
            $stok = max(1, $stok);
            $_SESSION['keranjang'][$key_item]['jumlah'] = min($jumlah, $stok);
        }
    }

    $_SESSION['pesan_keranjang'] = 'Jumlah buket di keranjang berhasil diperbarui.';
    header("Location: keranjang.php");
    exit;
}

// Memperbarui data produk berdasarkan database
$keranjang_bersih = [];
foreach ($_SESSION['keranjang'] as $key_item => $item) {
    [$id_produk, $ukuran, $normalized_key] = resolveCartKeyAndUkuran($key_item, $item);

    if ($id_produk <= 0) {
        continue;
    }

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_produk, nama_produk, harga, stok, gambar, status_produk
         FROM produk
         WHERE id_produk = ?
         LIMIT 1"
    );

    if (!$stmt) {
        continue;
    }

    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $produk = $result ? mysqli_fetch_assoc($result) : null;

    mysqli_stmt_close($stmt);

    if (
        !$produk ||
        $produk['status_produk'] !== 'tersedia' ||
        (int) $produk['stok'] <= 0
    ) {
        continue;
    }

    $jumlah = is_array($item) ? (int) ($item['jumlah'] ?? 1) : (int) $item;
    $jumlah = max(1, min($jumlah, (int) $produk['stok']));
    $harga_ukuran = hitungHargaKeranjangUkuran($produk['harga'], $ukuran);

    if (isset($keranjang_bersih[$normalized_key])) {
        $keranjang_bersih[$normalized_key]['jumlah'] = min(
            (int) $produk['stok'],
            (int) $keranjang_bersih[$normalized_key]['jumlah'] + $jumlah
        );
    } else {
        $keranjang_bersih[$normalized_key] = [
            'id_produk' => (int) $produk['id_produk'],
            'nama'      => $produk['nama_produk'],
            'ukuran'    => $ukuran,
            'harga'     => $harga_ukuran,
            'gambar'    => $produk['gambar'],
            'jumlah'    => $jumlah,
            'stok'      => (int) $produk['stok'],
        ];
    }
}

$_SESSION['keranjang'] = $keranjang_bersih;

// Ambil data terbaru
$keranjang = $_SESSION['keranjang'] ?? [];
$total = 0;
$total_kuantitas = 0;

foreach ($keranjang as $it) {
    $total_kuantitas += (int) ($it['jumlah'] ?? 1);
}

// Memanggil navbar
include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT KERANJANG — SOFT LAVENDER & MULTI-SIDE
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.cart-page {
    --lav-bg: #d8c3f8;
    --lav-bg-grad: linear-gradient(135deg, #cbb2f5 0%, #e2d1fc 52%, #f5d9ec 100%);
    --lav-banner-grad: linear-gradient(145deg, rgba(252, 248, 255, 0.94) 0%, rgba(242, 228, 252, 0.92) 56%, rgba(232, 212, 248, 0.92) 100%);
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

    width: 100%;
    max-width: 100% !important;
    min-height: 82vh;
    margin: 0 !important;
    padding: 40px 5.5% 84px !important;
    box-sizing: border-box;
    background-color: var(--lav-bg);
    background-image:
        radial-gradient(circle at 82% 85%, rgba(255, 228, 242, 0.85) 0%, transparent 45%),
        radial-gradient(circle at 18% 15%, rgba(167, 139, 250, 0.55) 0%, transparent 50%),
        var(--lav-bg-grad);
    color: var(--lav-ink);
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    overflow-x: clip;
}

.cart-page * {
    box-sizing: border-box;
}

.cart-inner {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
}

/* HERO BANNER */
.cart-heading {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 235px;
    padding: 38px 5%;
    margin-bottom: 24px;
    overflow: hidden;
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 26px;
    background: var(--lav-banner-grad);
    box-shadow: 0 16px 34px rgba(88, 28, 135, 0.14);
    animation: bcCartFromTop 0.68s var(--lav-ease) both;
}

.cart-heading::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.cart-heading-content {
    position: relative;
    z-index: 2;
    animation: bcCartFromLeft 0.7s var(--lav-ease) 0.1s both;
}

.cart-heading > .cart-heading-content > span {
    display: inline-block;
    padding: 8px 16px;
    margin-bottom: 14px;
    border: 1.5px solid var(--lav-border);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    color: var(--lav-primary);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2.2px;
    text-transform: uppercase;
}

.cart-heading h1 {
    margin: 0 0 10px;
    color: var(--lav-ink);
    font-family: Georgia, serif;
    font-size: clamp(32px, 4vw, 45px);
    font-weight: 600;
    line-height: 1.18;
    letter-spacing: -0.6px;
}

.cart-heading h1 .title-heart {
    display: inline-block;
    margin-left: 6px;
    font-family: Georgia, serif;
    font-weight: 400;
    font-size: 0.85em;
    color: var(--lav-rose);
    animation: bcCartPulse 2.8s ease-in-out infinite;
}

.cart-heading p {
    margin: 0;
    max-width: 620px;
    color: var(--lav-body);
    font-size: 13.5px;
    line-height: 1.75;
    font-weight: 500;
}

.cart-heading p .inline-heart {
    font-family: Georgia, serif;
    color: var(--lav-rose);
}

.cart-heading-decoration {
    position: relative;
    z-index: 1;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 170px;
    height: 170px;
    margin-right: 4%;
    border: 1.5px solid var(--lav-border);
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.65);
    box-shadow:
        0 0 0 12px rgba(255, 255, 255, 0.22),
        0 0 0 24px rgba(255, 255, 255, 0.12);
    pointer-events: none;
    animation: bcCartArtFromRight 0.78s var(--lav-spring) 0.14s both, bcCartFloat 4s ease-in-out 0.9s infinite;
}

.cart-heading-decoration .flower-icon {
    font-family: Georgia, serif;
    font-size: 118px;
    line-height: 1;
    color: rgba(109, 40, 217, 0.24);
    user-select: none;
}

.cart-heading-decoration .heart-icon {
    position: absolute;
    font-family: Georgia, serif;
    font-size: 28px;
    line-height: 1;
    color: var(--lav-rose);
    transform: translate3d(0, 2px, 0);
    user-select: none;
}

/* NOTIFICATION */
.cart-message {
    padding: 15px 20px;
    margin-bottom: 22px;
    border: 1.5px solid var(--lav-border);
    border-radius: 16px;
    background: var(--lav-card);
    color: var(--lav-primary);
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 10px 24px rgba(88, 28, 135, 0.1);
    animation: bcCartFromTop 0.52s var(--lav-ease) both;
}

/* SKELETON SCREEN */
.cart-skeleton {
    display: none;
    grid-template-columns: minmax(0, 1.8fr) minmax(285px, 0.8fr);
    gap: 26px;
    margin-bottom: 24px;
}

.cart-skeleton.is-active {
    display: grid;
}

.cart-body-wrap.is-loading {
    display: none;
}

.cart-skel-panel {
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 24px;
    padding: 26px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.cart-shimmer {
    height: 16px;
    border-radius: 999px;
    background: linear-gradient(
        90deg,
        rgba(243, 232, 255, 0.75) 0%,
        rgba(216, 180, 254, 0.55) 48%,
        rgba(243, 232, 255, 0.75) 100%
    );
    background-size: 220% 100%;
    animation: bcCartShimmer 1.35s ease-in-out infinite;
}

.cart-shimmer.title {
    width: 44%;
    height: 24px;
}

.cart-shimmer.row-box {
    height: 68px;
    border-radius: 14px;
}

.cart-shimmer.short {
    width: 62%;
}

/* MAIN CART LAYOUT */
.cart-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(285px, 0.8fr);
    align-items: start;
    gap: 26px;
}

/* TABLE CARD */
.cart-table-wrapper {
    min-width: 0;
    padding: 28px;
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 24px;
    background: var(--lav-card);
    box-shadow: 0 14px 30px rgba(88, 28, 135, 0.12);
    animation: bcCartFromLeft 0.68s var(--lav-ease) 0.1s both;
}

.cart-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.cart-table-heading h2 {
    margin: 0;
    color: var(--lav-ink);
    font-family: Georgia, serif;
    font-size: 23px;
    font-weight: 600;
}

.cart-table-heading span {
    padding: 5px 12px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 11.5px;
    font-weight: 700;
}

.cart-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.tabel-keranjang {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.tabel-keranjang thead th {
    padding: 15px 12px;
    border-bottom: 1.5px solid var(--lav-border);
    background: var(--lav-soft-card);
    color: var(--lav-primary);
    font-size: 11px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

.tabel-keranjang thead th:first-child {
    border-radius: 10px 0 0 10px;
}

.tabel-keranjang thead th:last-child {
    border-radius: 0 10px 10px 0;
}

.tabel-keranjang tbody tr {
    opacity: 0;
    transform: translate3d(-20px, 8px, 0);
    transition: background-color 0.2s ease;
}

.tabel-keranjang tbody tr:nth-child(even) {
    transform: translate3d(20px, 8px, 0);
}

.tabel-keranjang tbody tr.is-ready {
    animation: bcCartRowMultiIn 0.56s var(--lav-ease) forwards;
    animation-delay: calc(var(--row-idx, 0) * 65ms);
}

.tabel-keranjang tbody tr:hover {
    background: rgba(243, 232, 255, 0.55);
}

.tabel-keranjang tbody td {
    padding: 17px 12px;
    border-bottom: 1px solid var(--lav-border);
    color: var(--lav-body);
    font-size: 12.5px;
    font-weight: 600;
    vertical-align: middle;
    white-space: nowrap;
}

.tabel-keranjang tbody tr:last-child td {
    border-bottom: none;
}

.cart-product-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 160px;
    white-space: normal;
}

.cart-product-info img {
    width: 60px;
    height: 65px;
    flex-shrink: 0;
    border: 1.5px solid var(--lav-border);
    border-radius: 11px;
    object-fit: cover;
    background: var(--lav-soft-card);
    transition: transform 0.3s var(--lav-spring);
}

.tabel-keranjang tbody tr:hover .cart-product-info img {
    transform: scale(1.06);
}

.cart-product-info strong {
    display: block;
    max-width: 155px;
    color: var(--lav-ink);
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.5;
}

.cart-size-tag {
    display: inline-block;
    margin-top: 4px;
    padding: 2px 9px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 10.5px;
    font-weight: 700;
}

.cart-quantity {
    width: 66px;
    height: 38px;
    padding: 0 8px;
    border: 1.5px solid var(--lav-border);
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.9);
    color: var(--lav-ink);
    font-weight: 700;
    text-align: center;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.22s var(--lav-spring);
}

.cart-quantity:focus {
    background: #ffffff;
    border-color: var(--lav-primary);
    box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.16);
}

.cart-quantity.is-changed {
    border-color: var(--lav-primary);
    background: var(--lav-soft-card);
    transform: scale(1.05);
}

.cart-subtotal {
    color: var(--lav-primary) !important;
    font-weight: 800;
}

.cart-remove {
    display: inline-block;
    padding: 8px 13px;
    border: 1.5px solid rgba(190, 24, 93, 0.35);
    border-radius: 999px;
    background: rgba(252, 231, 243, 0.9);
    color: var(--lav-rose);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.24s var(--lav-spring), background-color 0.2s ease, color 0.2s ease;
}

.cart-remove:hover {
    background: var(--lav-rose);
    color: #ffffff;
    transform: translate3d(0, -2px, 0);
}

.cart-remove:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

.cart-button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border: none;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease, background-color 0.24s ease;
}

.cart-button-update {
    min-height: 43px;
    padding: 0 22px;
    margin-top: 20px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-ink);
    font-size: 12px;
    font-weight: 700;
}

.cart-button-update:hover {
    background: #ffffff;
    border-color: var(--lav-primary);
    color: var(--lav-primary);
    transform: translate3d(0, -2px, 0);
}

.cart-button-update:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

/* ORDER SUMMARY */
.cart-summary {
    position: sticky;
    top: 25px;
    padding: 29px;
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 24px;
    background: var(--lav-card);
    box-shadow: 0 14px 30px rgba(88, 28, 135, 0.12);
    animation: bcCartFromRight 0.68s var(--lav-ease) 0.16s both;
}

.cart-summary-label {
    display: block;
    margin-bottom: 9px;
    color: var(--lav-primary);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.cart-summary h2 {
    margin: 0 0 24px;
    color: var(--lav-ink);
    font-family: Georgia, serif;
    font-size: 25px;
    font-weight: 600;
}

.cart-summary-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 15px 0;
    border-bottom: 1px solid var(--lav-border);
    color: var(--lav-body);
    font-size: 12.5px;
    font-weight: 600;
}

.cart-summary-line strong {
    color: var(--lav-ink);
    font-weight: 700;
    text-align: right;
}

.cart-summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 21px 0;
    color: var(--lav-ink);
    font-size: 13.5px;
    font-weight: 700;
    animation: bcCartFromBottom 0.65s var(--lav-ease) 0.22s both;
}

.cart-summary-total strong {
    color: var(--lav-primary);
    font-size: 19px;
    font-weight: 800;
}

.cart-checkout {
    width: 100%;
    min-height: 49px;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
}

.cart-checkout:hover {
    transform: translate3d(0, -2px, 0) scale(1.015);
    color: #ffffff;
    box-shadow: 0 14px 26px -5px rgba(192, 38, 211, 0.5);
}

.cart-checkout:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

.cart-continue {
    display: block;
    margin-top: 17px;
    color: var(--lav-body);
    font-size: 11.5px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: color 0.2s ease, transform 0.22s var(--lav-ease);
}

.cart-continue:hover {
    color: var(--lav-primary);
    transform: translate3d(-3px, 0, 0);
}

/* EMPTY CART */
.cart-empty {
    max-width: 850px;
    margin: 0 auto;
    padding: 65px 30px;
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 24px;
    background: var(--lav-card);
    text-align: center;
    box-shadow: 0 14px 30px rgba(88, 28, 135, 0.12);
    animation: bcCartFromBottom 0.62s var(--lav-ease) both;
}

.cart-empty-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 75px;
    height: 75px;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-rose);
    font-family: Georgia, serif;
    font-size: 36px;
    animation: bcCartFloat 3.6s ease-in-out infinite;
}

.cart-empty h2 {
    margin: 0 0 12px;
    color: var(--lav-ink);
    font-family: Georgia, serif;
    font-size: 27px;
}

.cart-empty p {
    max-width: 470px;
    margin: 0 auto 23px;
    color: var(--lav-body);
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.8;
}

.cart-button-primary {
    min-height: 47px;
    padding: 0 25px;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
}

.cart-button-primary:hover {
    transform: translate3d(0, -2px, 0) scale(1.02);
    color: #ffffff;
    box-shadow: 0 14px 26px -5px rgba(192, 38, 211, 0.5);
}

/* Visual Feedback Toast */
.cart-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 9999;
    padding: 12px 18px;
    border-radius: 999px;
    background: var(--lav-ink);
    color: #ffffff;
    border: 1.5px solid rgba(255, 255, 255, 0.75);
    box-shadow: 0 12px 26px rgba(25, 8, 48, 0.28);
    font-size: 12.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    opacity: 0;
    transform: translate3d(0, 14px, 0);
    pointer-events: none;
    transition: opacity 0.28s var(--lav-ease), transform 0.28s var(--lav-ease);
}

.cart-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

@keyframes bcCartFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCartFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCartFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCartFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCartArtFromRight {
    from { opacity: 0; transform: translate3d(36px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCartRowMultiIn {
    from { opacity: 0; }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCartFloat {
    0%, 100% { transform: translate3d(0, 0, 0); }
    50% { transform: translate3d(0, -6px, 0); }
}

@keyframes bcCartPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}

@keyframes bcCartShimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

@media (prefers-reduced-motion: reduce) {
    .cart-page *,
    .cart-page *::before,
    .cart-page *::after {
        animation: none !important;
        transition: none !important;
    }
    .tabel-keranjang tbody tr {
        opacity: 1;
        transform: none;
    }
}

@media (max-width: 900px) {
    .cart-layout,
    .cart-skeleton {
        grid-template-columns: minmax(0, 1fr);
    }

    .cart-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .cart-page {
        padding: 28px 4% 64px !important;
    }

    .cart-heading {
        min-height: auto;
        padding: 28px 22px;
        border-radius: 20px;
    }

    .cart-heading h1 {
        font-size: 32px;
    }

    .cart-heading-decoration {
        display: none;
    }

    .cart-table-wrapper,
    .cart-summary,
    .cart-skel-panel {
        padding: 20px 16px;
        border-radius: 18px;
    }

    .cart-table-heading h2 {
        font-size: 20px;
    }

    .tabel-keranjang {
        min-width: 620px;
    }

    .cart-empty {
        padding: 45px 20px;
    }
}
</style>

<div class="container cart-page">

    <div class="cart-inner">

        <section class="cart-heading">

            <div class="cart-heading-content">
                <span>YOUR FAVORITE BOUQUET</span>

                <h1>
                    Keranjang Belanja
                    <span class="title-heart">♡</span>
                </h1>

                <p>
                    Periksa kembali buket pilihanmu sebelum
                    melanjutkan pemesanan <span class="inline-heart">♡</span>
                </p>
            </div>

            <div class="cart-heading-decoration" aria-hidden="true">
                <span class="flower-icon">❀</span>
                <span class="heart-icon">♡</span>
            </div>

        </section>

        <?php if (isset($_SESSION['pesan_keranjang'])): ?>

            <div class="cart-message" role="status">
                <span>♡</span>
                <span><?= htmlspecialchars($_SESSION['pesan_keranjang']) ?></span>
            </div>

            <?php unset($_SESSION['pesan_keranjang']); ?>

        <?php endif; ?>

        <!-- SKELETON SCREEN KERANJANG -->
        <div class="cart-skeleton is-active" id="cartSkeleton" aria-hidden="true">
            <div class="cart-skel-panel">
                <div class="cart-shimmer title"></div>
                <div class="cart-shimmer row-box"></div>
                <div class="cart-shimmer row-box"></div>
                <div class="cart-shimmer short"></div>
            </div>
            <div class="cart-skel-panel">
                <div class="cart-shimmer title"></div>
                <div class="cart-shimmer"></div>
                <div class="cart-shimmer short"></div>
                <div class="cart-shimmer row-box"></div>
            </div>
        </div>

        <div class="cart-body-wrap is-loading" id="cartBodyWrap">

            <?php if (empty($keranjang)): ?>

                <section class="cart-empty">

                    <div class="cart-empty-icon">♡</div>

                    <h2>Keranjang Kamu Masih Kosong</h2>

                    <p>
                        Sepertinya kamu belum memilih buket.
                        Yuk, temukan buket cantik untuk momen spesialmu!
                    </p>

                    <a href="katalog.php" class="cart-button cart-button-primary js-cart-toast-link" data-toast="Membuka katalog buket...">
                        Jelajahi Katalog
                    </a>

                </section>

            <?php else: ?>

                <div class="cart-layout">

                    <section class="cart-table-wrapper">

                        <div class="cart-table-heading">
                            <h2>Pilihan Buketmu</h2>
                            <span id="cartItemBadge"><?= count($keranjang) ?> produk • <?= $total_kuantitas ?> item</span>
                        </div>

                        <form method="POST" class="js-cart-update-form">

                            <div class="cart-table-scroll">

                                <table class="tabel-keranjang">

                                    <thead>
                                        <tr>
                                            <th>Nama Buket</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php $row_idx = 0; ?>
                                        <?php foreach ($keranjang as $cart_key => $item): ?>

                                            <?php
                                            $nama = $item['nama'];
                                            $ukuran = ucfirst((string) ($item['ukuran'] ?? 'kecil'));
                                            $harga = (float) $item['harga'];
                                            $jumlah = (int) $item['jumlah'];
                                            $subtotal = $harga * $jumlah;

                                            $total += $subtotal;
                                            ?>

                                            <tr class="js-cart-row" style="--row-idx: <?= $row_idx++ ?>;" data-harga="<?= $harga ?>">

                                                <td class="cart-product-name">

                                                    <div class="cart-product-info">

                                                        <?php if (!empty($item['gambar'])): ?>

                                                            <img
                                                                src="../assets/images/<?= htmlspecialchars($item['gambar']) ?>"
                                                                alt="<?= htmlspecialchars($nama) ?>"
                                                            >

                                                        <?php endif; ?>

                                                        <div>
                                                            <strong>
                                                                <?= htmlspecialchars($nama) ?>
                                                            </strong>
                                                            <span class="cart-size-tag">
                                                                Ukuran: <?= htmlspecialchars($ukuran) ?>
                                                            </span>
                                                        </div>

                                                    </div>

                                                </td>

                                                <td>
                                                    Rp <?= number_format($harga, 0, ',', '.') ?>
                                                </td>

                                                <td>

                                                    <input
                                                        type="number"
                                                        name="jumlah[<?= htmlspecialchars((string) $cart_key) ?>]"
                                                        value="<?= $jumlah ?>"
                                                        min="1"
                                                        max="<?= (int) $item['stok'] ?>"
                                                        class="cart-quantity js-qty-input"
                                                        aria-label="Jumlah <?= htmlspecialchars($nama) ?> (<?= htmlspecialchars($ukuran) ?>)"
                                                    >

                                                </td>

                                                <td class="cart-subtotal js-row-subtotal">
                                                    Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                                </td>

                                                <td>

                                                    <a
                                                        href="keranjang.php?hapus=<?= urlencode((string) $cart_key) ?>"
                                                        class="cart-remove js-remove-item"
                                                        data-nama="<?= htmlspecialchars($nama . ' (' . $ukuran . ')') ?>"
                                                        onclick="return confirm('Yakin ingin menghapus buket ini?')"
                                                    >
                                                        Hapus
                                                    </a>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                            <button
                                type="submit"
                                name="update"
                                id="btnUpdateCart"
                                class="cart-button cart-button-update"
                            >
                                Perbarui Keranjang
                            </button>

                        </form>

                    </section>

                    <aside class="cart-summary">

                        <span class="cart-summary-label">
                            ORDER SUMMARY
                        </span>

                        <h2>Ringkasan Belanja</h2>

                        <div class="cart-summary-line">
                            <span>Jumlah jenis buket</span>
                            <strong><?= count($keranjang) ?> produk</strong>
                        </div>

                        <div class="cart-summary-line">
                            <span>Total belanja</span>
                            <strong id="summarySubtotal">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </strong>
                        </div>

                        <div class="cart-summary-total">
                            <span>Total Pembayaran</span>
                            <strong id="summaryTotal">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </strong>
                        </div>

                        <a
                            href="checkout.php"
                            class="cart-button cart-checkout js-cart-toast-link"
                            data-toast="Menuju halaman checkout..."
                        >
                            Lanjut Checkout
                        </a>

                        <a href="katalog.php" class="cart-continue js-cart-toast-link" data-toast="Kembali ke katalog buket...">
                            ← Lanjut Belanja
                        </a>

                    </aside>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<div class="cart-toast" id="cartToast" role="status" aria-live="polite">
    <span>♡</span>
    <span id="cartToastText">Keranjang diperbarui</span>
</div>

<script>
(function () {
    const skeleton = document.getElementById('cartSkeleton');
    const bodyWrap = document.getElementById('cartBodyWrap');
    const toast = document.getElementById('cartToast');
    const toastText = document.getElementById('cartToastText');
    const updateForm = document.querySelector('.js-cart-update-form');
    const updateBtn = document.getElementById('btnUpdateCart');
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryTotal = document.getElementById('summaryTotal');

    function showToast(msg) {
        if (!toast || !toastText) return;
        toastText.textContent = msg;
        toast.classList.add('show');
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    }

    function formatIdr(num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function revealCart() {
        if (skeleton && bodyWrap) {
            skeleton.classList.remove('is-active');
            bodyWrap.classList.remove('is-loading');
        }
        document.querySelectorAll('.js-cart-row').forEach((row) => {
            row.classList.add('is-ready');
        });
    }

    function recalculatePreview() {
        let grandTotal = 0;
        document.querySelectorAll('.js-cart-row').forEach((row) => {
            const harga = parseFloat(row.getAttribute('data-harga') || '0');
            const input = row.querySelector('.js-qty-input');
            const subCell = row.querySelector('.js-row-subtotal');
            const minVal = parseInt(input?.min || '1', 10);
            const maxVal = parseInt(input?.max || '999', 10);
            let qty = parseInt(input?.value || '1', 10);
            if (Number.isNaN(qty)) qty = minVal;
            qty = Math.max(minVal, Math.min(qty, maxVal));
            const sub = harga * qty;
            grandTotal += sub;
            if (subCell) subCell.textContent = formatIdr(sub);
        });

        if (summarySubtotal) summarySubtotal.textContent = formatIdr(grandTotal);
        if (summaryTotal) summaryTotal.textContent = formatIdr(grandTotal);
    }

    requestAnimationFrame(() => {
        setTimeout(revealCart, 200);
    });

    document.querySelectorAll('.js-qty-input').forEach((input) => {
        input.addEventListener('input', function () {
            this.classList.add('is-changed');
            recalculatePreview();
            showToast('Pratinjau subtotal diperbarui — klik "Perbarui Keranjang" untuk menyimpan');
        });
    });

    if (updateForm) {
        updateForm.addEventListener('submit', function () {
            if (updateBtn) {
                updateBtn.textContent = 'Menyimpan...';
            }
            showToast('Memperbarui jumlah keranjang...');
        });
    }

    document.querySelectorAll('.js-remove-item').forEach((link) => {
        link.addEventListener('click', function () {
            const nama = this.getAttribute('data-nama') || 'buket';
            showToast('Menghapus ' + nama + ' dari keranjang...');
        });
    });

    document.querySelectorAll('.js-cart-toast-link').forEach((link) => {
        link.addEventListener('click', function () {
            showToast(this.getAttribute('data-toast') || 'Membuka halaman...');
        });
    });
})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>