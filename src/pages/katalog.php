```php
<?php
// Menghubungkan halaman katalog dengan database
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil input kategori dari URL
$kategori = isset($_GET['kategori'])
    ? trim($_GET['kategori'])
    : '';
    if ($kategori === 'Custom Bouquet') {
    header("Location: custom_bouquet.php");
    exit;
}

// Mengambil input pencarian dari URL
$cari = isset($_GET['cari'])
    ? trim($_GET['cari'])
    : '';

// Query dasar untuk mengambil produk yang tersedia
$sql = "SELECT * FROM produk WHERE stok > 0";
$sql .= " AND status_produk = 'tersedia'";

// Filter kategori dengan prepared statement
$params = [];
$types = "";

if ($kategori !== '' && $kategori !== 'All') {
    $sql .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= "s";
}

// Filter pencarian dengan prepared statement
if ($cari !== '') {
    $like = "%" . $cari . "%";
    $sql .= " AND (nama_produk LIKE ? OR deskripsi LIKE ?)";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

// Urutkan agar beberapa buket dalam satu kategori tersusun rapi
$sql .= " ORDER BY kategori ASC, id_produk DESC";

$q_produk = false;
if (!empty($params)) {
    $stmt_produk = mysqli_prepare($conn, $sql);
    if ($stmt_produk) {
        mysqli_stmt_bind_param($stmt_produk, $types, ...$params);
        mysqli_stmt_execute($stmt_produk);
        $q_produk = mysqli_stmt_get_result($stmt_produk);
    }
} else {
    $q_produk = mysqli_query($conn, $sql);
}

$total_produk = ($q_produk) ? mysqli_num_rows($q_produk) : 0;
$kategori_aktif = ($kategori !== '') ? $kategori : 'All';

// Daftar kategori (English)
$daftar_kategori = [
    'All',
    'Fresh Flowers',
    'Money Bouquet',
    'Snack Bouquet',
    'Gift Bouquet',
    'Artificial Flowers',
    'Custom Bouquet'
];

$ikon = [
    'All' => '▦',
    'Fresh Flowers' => '🌸',
    'Money Bouquet' => '💰',
    'Snack Bouquet' => '🎁',
    'Gift Bouquet' => '🎀',
    'Artificial Flowers' => '🌿',
    'Custom Bouquet' => '⭐'
];

$tagline_kategori = [
    'All' => 'Temukan buket cantik penuh makna untuk orang tersayang ♡',
    'Fresh Flowers' => 'Keharuman kelopak Fresh Flowers pilihan yang mekar menyampaikan rasa sayangmu ♡',
    'Money Bouquet' => 'Kejutan elegan dari Money Bouquet bernilai istimewa untuk setiap pencapaian ♡',
    'Snack Bouquet' => 'Rangkaian manis Snack Bouquet penuh keceriaan yang bikin hari mereka makin berwarna ♡',
    'Gift Bouquet' => 'Hadiah spesial yang dirangkai cantik untuk orang-orang tersayang ♡',
    'Artificial Flowers' => 'Keindahan abadi Artificial Flowers yang tetap menawan dan bisa disimpan selamanya ♡',
    'Custom Bouquet' => 'Custom Bouquet dirangkai khusus sesuai ceritamu, menjadikan setiap detail terasa personal ♡'
];

$tagline_aktif = $tagline_kategori[$kategori_aktif] ?? 'Temukan buket cantik untuk orang tersayang ♡';

$produk_rows = [];
if ($q_produk && $total_produk > 0) {
    while ($row_item = mysqli_fetch_assoc($q_produk)) {
        $produk_rows[] = $row_item;
    }
}

$kelompok_kategori = [];
foreach ($produk_rows as $item_row) {
    $kat_item = $item_row['kategori'] ?: 'Lainnya';
    if (!isset($kelompok_kategori[$kat_item])) {
        $kelompok_kategori[$kat_item] = [];
    }
    $kelompok_kategori[$kat_item][] = $item_row;
}

// Memanggil navbar
include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT KATALOG — SOFT LAVENDER & MULTI-SIDE
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.catalog-page.container {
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
    --lav-soft-pill: rgba(243, 232, 255, 0.92);
    --lav-ease: cubic-bezier(0.22, 1, 0.36, 1);
    --lav-spring: cubic-bezier(0.34, 1.45, 0.64, 1);

    width: 100% !important;
    max-width: 100% !important;
    min-height: 82vh;
    margin: 0 !important;
    padding: 38px 5.5% 84px !important;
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

.catalog-page.container *,
.catalog-page.container *::before,
.catalog-page.container *::after {
    box-sizing: border-box;
}

/* Banner Katalog */
.catalog-banner {
    position: relative;
    overflow: hidden;
    max-width: 1240px;
    min-height: 225px;
    margin: 0 auto 24px;
    padding: 36px 44px;
    border-radius: 26px;
    border: 1.5px solid var(--lav-border-soft);
    background: var(--lav-banner-grad);
    box-shadow: 0 16px 34px rgba(88, 28, 135, 0.14);
    display: flex;
    justify-content: space-between;
    align-items: center;
    animation: bcCatFromTop 0.68s var(--lav-ease) both;
}

.catalog-banner::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.catalog-banner-content {
    position: relative;
    z-index: 2;
    max-width: 680px;
    animation: bcCatFromLeft 0.7s var(--lav-ease) 0.1s both;
}

.catalog-subtitle {
    display: inline-block;
    padding: 7px 15px;
    margin-bottom: 12px;
    border-radius: 999px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.85);
    color: var(--lav-primary);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2.2px;
    text-transform: uppercase;
}

.catalog-banner h1 {
    margin: 0 0 10px;
    font-family: Georgia, serif;
    font-size: clamp(32px, 4.2vw, 45px);
    font-weight: 600;
    line-height: 1.18;
    color: var(--lav-ink);
}

.catalog-banner h1 span {
    display: inline-block;
    color: var(--lav-rose);
    animation: bcHeartBeat 2.8s ease-in-out infinite;
}

.catalog-banner p {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.75;
    color: var(--lav-body);
    font-weight: 500;
}

.catalog-banner-decoration {
    position: relative;
    z-index: 1;
    width: 132px;
    height: 132px;
    border-radius: 50%;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.65);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Georgia, serif;
    font-size: 46px;
    color: var(--lav-rose);
    box-shadow: 0 0 0 12px rgba(255, 255, 255, 0.25);
    animation: bcCatArtFromRight 0.78s var(--lav-spring) 0.14s both, bcFloatGentle 4.2s ease-in-out 0.9s infinite;
}

/* Filter Kategori & Pencarian */
.catalog-filter {
    max-width: 1240px;
    margin: 0 auto 24px;
    padding: 22px 26px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 12px 28px rgba(88, 28, 135, 0.1);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    animation: bcCatFromBottom 0.68s var(--lav-ease) 0.12s both;
}

.catalog-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    animation: bcCatFromLeft 0.65s var(--lav-ease) 0.18s both;
}

.catalog-category {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 999px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.85);
    color: var(--lav-body);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.28s var(--lav-spring), background-color 0.24s ease, border-color 0.24s ease, color 0.24s ease, box-shadow 0.24s ease;
}

.catalog-category .cat-icon {
    display: inline-block;
    transition: transform 0.28s var(--lav-spring);
}

.catalog-category:hover {
    transform: translate3d(0, -2px, 0);
    border-color: var(--lav-primary);
    background: var(--lav-soft-pill);
    color: var(--lav-ink);
}

.catalog-category:hover .cat-icon {
    transform: scale(1.16) rotate(-6deg);
}

.catalog-category:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

.catalog-category.active {
    background: var(--lav-btn);
    border-color: transparent;
    color: #ffffff;
    font-weight: 700;
    box-shadow: 0 8px 20px -4px rgba(109, 40, 217, 0.42);
}

.catalog-search {
    position: relative;
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1 1 280px;
    max-width: 380px;
    animation: bcCatFromRight 0.68s var(--lav-ease) 0.2s both;
}

.catalog-search .search-icon {
    position: absolute;
    left: 15px;
    color: var(--lav-muted);
    font-size: 15px;
    pointer-events: none;
    transition: color 0.2s ease;
}

.catalog-search input[type="text"]:focus + .search-icon,
.catalog-search:focus-within .search-icon {
    color: var(--lav-primary);
}

.catalog-search input[type="text"] {
    width: 100%;
    height: 42px;
    padding: 0 16px 0 38px;
    border-radius: 999px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.88);
    color: var(--lav-ink);
    font-size: 13px;
    font-weight: 500;
    outline: none;
    transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
}

.catalog-search input[type="text"]:focus {
    background: #ffffff;
    border-color: var(--lav-primary);
    box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.16);
}

.catalog-search button {
    height: 42px;
    padding: 0 20px;
    border: none;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    box-shadow: 0 8px 18px -4px rgba(109, 40, 217, 0.38);
    transition: transform 0.26s var(--lav-spring), box-shadow 0.22s ease, opacity 0.2s ease;
}

.catalog-search button:hover {
    transform: translate3d(0, -2px, 0) scale(1.02);
    box-shadow: 0 12px 22px -4px rgba(192, 38, 211, 0.48);
}

.catalog-search button:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

/* Visual Feedback Status Bar */
.catalog-status-bar {
    max-width: 1240px;
    margin: 0 auto 20px;
    padding: 12px 18px;
    border-radius: 16px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 10px 24px rgba(88, 28, 135, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    font-size: 12.5px;
    color: var(--lav-body);
    animation: bcCatFromLeft 0.65s var(--lav-ease) 0.16s both;
}

.catalog-status-badges {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.catalog-status-pill {
    padding: 4px 12px;
    border-radius: 999px;
    background: var(--lav-soft-pill);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-weight: 700;
    font-size: 11.5px;
}

.catalog-reset-link {
    color: var(--lav-primary);
    font-weight: 700;
    text-decoration: none;
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid var(--lav-border);
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.22s var(--lav-spring);
}

.catalog-reset-link:hover {
    background: var(--lav-primary);
    color: #ffffff;
    transform: translate3d(0, -1px, 0);
}

/* Heading Bagian Koleksi */
.catalog-section-heading {
    max-width: 1240px;
    margin: 0 auto 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 12px;
    flex-wrap: wrap;
    animation: bcCatFromRight 0.65s var(--lav-ease) 0.18s both;
}

.catalog-section-heading span {
    display: block;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--lav-primary);
    margin-bottom: 4px;
}

.catalog-section-heading h2 {
    margin: 0;
    font-family: Georgia, serif;
    font-size: 25px;
    font-weight: 600;
    color: var(--lav-ink);
}

.catalog-section-heading p {
    margin: 0;
    font-size: 13px;
    color: var(--lav-body);
    font-weight: 500;
}

/* Pengelompokan per Kategori */
.catalog-group-wrap {
    max-width: 1240px;
    margin: 0 auto 32px;
}

.catalog-group-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    padding: 12px 18px;
    border-radius: 16px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
}

.catalog-group-title {
    margin: 0;
    font-family: Georgia, serif;
    font-size: 19px;
    font-weight: 600;
    color: var(--lav-ink);
}

.catalog-group-count {
    padding: 4px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 11.5px;
    font-weight: 700;
}

/* Grid Produk & Multi-Side Micro Animation Stagger */
.catalog-product-grid {
    max-width: 1240px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 22px;
}

.catalog-product-card {
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 12px 28px rgba(88, 28, 135, 0.1);
    display: flex;
    flex-direction: column;
    opacity: 0;
    transform: translate3d(0, 20px, 0);
    transition: transform 0.32s var(--lav-spring), box-shadow 0.32s var(--lav-ease), border-color 0.25s ease;
}

.catalog-product-card:nth-child(odd) {
    transform: translate3d(-24px, 14px, 0);
}

.catalog-product-card:nth-child(even) {
    transform: translate3d(24px, 14px, 0);
}

.catalog-product-card.is-ready {
    animation: bcCardMultiReveal 0.6s var(--lav-ease) forwards;
    animation-delay: calc(var(--card-idx, 0) * 65ms);
}

.catalog-product-card:hover {
    transform: translate3d(0, -6px, 0);
    border-color: var(--lav-primary);
    box-shadow: 0 18px 36px rgba(109, 40, 217, 0.18);
}

.catalog-product-card.is-selected {
    border-color: var(--lav-primary);
    box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.2), 0 16px 32px rgba(88, 28, 135, 0.16);
}

/* Area Gambar */
.catalog-image-wrapper {
    position: relative;
    aspect-ratio: 4 / 4.2;
    overflow: hidden;
    background: linear-gradient(145deg, rgba(252, 246, 255, 0.95) 0%, rgba(235, 217, 250, 0.92) 100%);
}

.catalog-image-wrapper .product-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.45s var(--lav-spring);
}

.catalog-product-card:hover .product-img {
    transform: scale(1.05);
}

.catalog-product-cat {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(6px);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    box-shadow: 0 4px 12px rgba(88, 28, 135, 0.08);
}

.catalog-product-card .product-body {
    padding: 18px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.catalog-product-card .product-body h3 {
    margin: 0 0 8px;
    font-family: Georgia, serif;
    font-size: 17px;
    font-weight: 600;
    color: var(--lav-ink);
    line-height: 1.35;
}

.catalog-product-card .product-price {
    margin: 0 0 8px;
    font-size: 15px;
    font-weight: 800;
    color: var(--lav-primary);
}

.catalog-product-card .product-stock {
    margin: 0 0 16px;
    font-size: 12px;
    font-weight: 600;
    color: var(--lav-muted);
    display: flex;
    align-items: center;
    gap: 6px;
}

.catalog-product-card .product-stock .stock-dot {
    color: var(--lav-rose);
    font-size: 9px;
    animation: bcDotPulse 2.4s ease-in-out infinite;
}

.catalog-product-actions {
    margin-top: auto;
    display: flex;
    gap: 8px;
}

.catalog-product-actions .btn-outline,
.catalog-product-actions .btn-primary {
    flex: 1;
    min-height: 38px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: transform 0.26s var(--lav-spring), background-color 0.22s ease, box-shadow 0.22s ease;
}

.catalog-product-actions .btn-outline {
    background: rgba(255, 255, 255, 0.85);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-ink);
}

.catalog-product-actions .btn-outline:hover {
    background: var(--lav-soft-pill);
    border-color: var(--lav-primary);
    transform: translate3d(0, -2px, 0);
}

.catalog-product-actions .btn-primary {
    background: var(--lav-btn);
    border: none;
    color: #ffffff;
    box-shadow: 0 8px 18px -4px rgba(109, 40, 217, 0.38);
}

.catalog-product-actions .btn-primary:hover {
    transform: translate3d(0, -2px, 0);
    box-shadow: 0 12px 22px -4px rgba(192, 38, 211, 0.48);
}

.catalog-product-actions .btn-outline:active,
.catalog-product-actions .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

.catalog-product-actions .btn-primary.is-added {
    background: linear-gradient(135deg, #4c1d95 0%, #7e22ce 100%);
    transform: scale(1.02);
}

/* Skeleton Screen (Shimmer Soft Lavender) */
.catalog-skeleton-grid {
    max-width: 1240px;
    margin: 0 auto 24px;
    display: none;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 22px;
}

.catalog-skeleton-grid.is-active {
    display: grid;
}

.catalog-product-grid.is-loading {
    display: none;
}

.catalog-groups-container.is-loading {
    display: none;
}

.skeleton-card {
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    border-radius: 22px;
    overflow: hidden;
    padding-bottom: 18px;
}

.shimmer-box {
    background: linear-gradient(
        90deg,
        rgba(243, 232, 255, 0.75) 0%,
        rgba(216, 180, 254, 0.55) 48%,
        rgba(243, 232, 255, 0.75) 100%
    );
    background-size: 220% 100%;
    animation: bcShimmer 1.35s ease-in-out infinite;
}

.skeleton-img {
    width: 100%;
    aspect-ratio: 4 / 4.2;
}

.skeleton-line {
    height: 14px;
    margin: 16px 18px 0;
    border-radius: 999px;
}

.skeleton-line.short {
    width: 55%;
    margin-top: 10px;
}

.skeleton-line.price {
    width: 42%;
    height: 16px;
    margin-top: 12px;
}

.skeleton-actions {
    display: flex;
    gap: 8px;
    margin: 18px 18px 0;
}

.skeleton-btn {
    flex: 1;
    height: 38px;
    border-radius: 999px;
}

/* Visual Feedback Toast */
.catalog-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 9999;
    padding: 13px 20px;
    border-radius: 999px;
    background: var(--lav-ink);
    color: #ffffff;
    border: 1.5px solid rgba(255, 255, 255, 0.75);
    box-shadow: 0 12px 28px rgba(25, 8, 48, 0.28);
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

.catalog-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

.catalog-page.container .empty-note {
    grid-column: 1 / -1;
    text-align: center;
    padding: 42px 24px;
    border-radius: 20px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    color: var(--lav-body);
    font-weight: 600;
    font-size: 14px;
    animation: bcCatFromBottom 0.55s var(--lav-ease) both;
}

@keyframes bcCatFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCatFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCatFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCatFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCatArtFromRight {
    from { opacity: 0; transform: translate3d(36px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcCardMultiReveal {
    from { opacity: 0; }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcFloatGentle {
    0%, 100% { transform: translate3d(0, 0, 0); }
    50% { transform: translate3d(0, -6px, 0); }
}

@keyframes bcHeartBeat {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.16); }
}

@keyframes bcDotPulse {
    0%, 100% { opacity: 0.55; }
    50% { opacity: 1; }
}

@keyframes bcShimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

@media (prefers-reduced-motion: reduce) {
    .catalog-page.container *,
    .catalog-page.container *::before,
    .catalog-page.container *::after {
        animation: none !important;
        transition: none !important;
    }
    .catalog-product-card {
        opacity: 1;
        transform: none;
    }
}

@media (max-width: 768px) {
    .catalog-page.container {
        padding: 24px 4% 64px !important;
    }

    .catalog-banner {
        padding: 26px 22px;
        border-radius: 20px;
        min-height: auto;
    }

    .catalog-banner-decoration {
        display: none;
    }

    .catalog-filter {
        padding: 18px 16px;
        border-radius: 18px;
    }

    .catalog-search {
        max-width: 100%;
    }
}
</style>

<div class="container catalog-page">

    <section class="catalog-banner">
        <div class="catalog-banner-content">
            <span class="catalog-subtitle">
                SPECIAL FOR EVERY MOMENT
            </span>

            <h1>Katalog Buket <span>♡</span></h1>

            <p>
                Pilih buket terbaik untuk wisuda, ulang tahun,
                anniversary, atau momen spesial lainnya ♡
            </p>
        </div>

        <div class="catalog-banner-decoration" aria-hidden="true">♡</div>
    </section>

    <section class="catalog-filter">

        <div class="catalog-categories">
            <?php foreach ($daftar_kategori as $kat): ?>

                <a
                    href="<?= $kat === 'Custom Bouquet'
                     ? 'custom_bouquet.php'
                     : 'katalog.php?kategori=' . urlencode($kat) . '&cari=' . urlencode($cari) ?>"
                    class="catalog-category js-filter-trigger <?=
                        ($kategori === $kat || ($kategori === '' && $kat === 'All'))
                        ? 'active' : ''
                    ?>"
                >
                    <span class="cat-icon"><?= $ikon[$kat] ?></span>
                    <?= htmlspecialchars($kat) ?>
                </a>

            <?php endforeach; ?>
        </div>

        <form method="GET" class="catalog-search js-search-form">

            <input
                type="hidden"
                name="kategori"
                value="<?= htmlspecialchars($kategori) ?>"
            >

            <span class="search-icon" aria-hidden="true">⌕</span>

            <input
                type="text"
                name="cari"
                id="catalogSearchInput"
                placeholder="Cari produk..."
                value="<?= htmlspecialchars($cari) ?>"
            >

            <button type="submit" id="catalogSearchBtn">Cari</button>

        </form>

    </section>

    <div class="catalog-status-bar" id="catalogStatusBar">
        <div class="catalog-status-badges">
            <span class="catalog-status-pill" id="catalogCountPill">
                <?= (int) $total_produk ?> Buket Tersedia
            </span>
            <span class="catalog-status-pill">
                Kategori: <?= htmlspecialchars($kategori_aktif) ?>
            </span>
            <?php if ($cari !== ''): ?>
                <span class="catalog-status-pill">
                    Kata kunci: "<?= htmlspecialchars($cari) ?>"
                </span>
            <?php endif; ?>
        </div>

        <?php if ($kategori_aktif !== 'All' || $cari !== ''): ?>
            <a href="katalog.php" class="catalog-reset-link js-filter-trigger">
                ↺ Reset Filter
            </a>
        <?php endif; ?>
    </div>

    <div class="catalog-section-heading">
        <div>
            <span>OUR COLLECTION</span>
            <h2>Pilihan Buket</h2>
        </div>

        <p><?= htmlspecialchars($tagline_aktif) ?></p>
    </div>

    <!-- Skeleton Screen saat memuat atau berpindah filter -->
    <div class="catalog-skeleton-grid" id="catalogSkeleton" aria-hidden="true">
        <?php for ($s = 0; $s < 4; $s++): ?>
            <div class="skeleton-card">
                <div class="skeleton-img shimmer-box"></div>
                <div class="skeleton-line shimmer-box"></div>
                <div class="skeleton-line short shimmer-box"></div>
                <div class="skeleton-line price shimmer-box"></div>
                <div class="skeleton-actions">
                    <div class="skeleton-btn shimmer-box"></div>
                    <div class="skeleton-btn shimmer-box"></div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <?php if ($kategori_aktif === 'All' && !empty($kelompok_kategori)): ?>
        <div class="catalog-groups-container is-loading" id="catalogGrid">
            <?php $idx = 0; ?>
            <?php foreach ($kelompok_kategori as $nama_kat => $items_kat): ?>
                <section class="catalog-group-wrap">
                    <div class="catalog-group-header">
                        <h3 class="catalog-group-title"><?= htmlspecialchars($nama_kat) ?></h3>
                        <span class="catalog-group-count"><?= count($items_kat) ?> Buket</span>
                    </div>
                    <div class="product-grid catalog-product-grid">
                        <?php foreach ($items_kat as $p): ?>
                            <div
                                class="product-card catalog-product-card"
                                style="--card-idx: <?= $idx++ ?>;"
                            >
                                <div class="catalog-image-wrapper">
                                    <img
                                        src="../assets/images/<?= htmlspecialchars($p['gambar'] ?? '') ?>"
                                        alt="<?= htmlspecialchars($p['nama_produk']) ?>"
                                        class="product-img"
                                        loading="lazy"
                                    >
                                    <span class="product-cat catalog-product-cat">
                                        <?= htmlspecialchars($p['kategori']) ?>
                                    </span>
                                </div>
                                <div class="product-body">
                                    <h3>
                                        <?= htmlspecialchars($p['nama_produk']) ?>
                                    </h3>
                                    <p class="product-price">
                                        <?= formatRupiah((int) $p['harga']) ?>
                                    </p>
                                    <p class="product-stock">
                                        <span class="stock-dot">●</span>
                                        Stok: <?= (int) $p['stok'] ?>
                                    </p>
                                    <div class="product-actions catalog-product-actions">
                                        <a
                                            href="detail_produk.php?id=<?= (int) $p['id_produk'] ?>"
                                            class="btn-outline js-detail-link"
                                            data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
                                        >
                                            ⌕ Detail
                                        </a>
                                        <a
                                            href="../proses/proses_keranjang.php?id=<?= (int) $p['id_produk'] ?>"
                                            class="btn-primary js-add-cart"
                                            data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
                                        >
                                            🛒 + Keranjang
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="product-grid catalog-product-grid is-loading" id="catalogGrid">
            <?php if (!empty($produk_rows)): ?>
                <?php $idx = 0; ?>
                <?php foreach ($produk_rows as $p): ?>
                    <div
                        class="product-card catalog-product-card"
                        style="--card-idx: <?= $idx++ ?>;"
                    >
                        <div class="catalog-image-wrapper">
                            <img
                                src="../assets/images/<?= htmlspecialchars($p['gambar'] ?? '') ?>"
                                alt="<?= htmlspecialchars($p['nama_produk']) ?>"
                                class="product-img"
                                loading="lazy"
                            >
                            <span class="product-cat catalog-product-cat">
                                <?= htmlspecialchars($p['kategori']) ?>
                            </span>
                        </div>
                        <div class="product-body">
                            <h3>
                                <?= htmlspecialchars($p['nama_produk']) ?>
                            </h3>
                            <p class="product-price">
                                <?= formatRupiah((int) $p['harga']) ?>
                            </p>
                            <p class="product-stock">
                                <span class="stock-dot">●</span>
                                Stok: <?= (int) $p['stok'] ?>
                            </p>
                            <div class="product-actions catalog-product-actions">
                                <a
                                    href="detail_produk.php?id=<?= (int) $p['id_produk'] ?>"
                                    class="btn-outline js-detail-link"
                                    data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
                                >
                                    ⌕ Detail
                                </a>
                                <a
                                    href="../proses/proses_keranjang.php?id=<?= (int) $p['id_produk'] ?>"
                                    class="btn-primary js-add-cart"
                                    data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
                                >
                                    🛒 + Keranjang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-note">
                    Produk buket tidak ditemukan.
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<div class="catalog-toast" id="catalogToast" role="status" aria-live="polite">
    <span>♡</span>
    <span id="catalogToastText">Buket ditambahkan ke keranjang</span>
</div>

<script>
(function () {
    const skeleton = document.getElementById('catalogSkeleton');
    const grid = document.getElementById('catalogGrid');
    const cards = grid ? Array.from(grid.querySelectorAll('.catalog-product-card')) : [];
    const toast = document.getElementById('catalogToast');
    const toastText = document.getElementById('catalogToastText');
    const searchBtn = document.getElementById('catalogSearchBtn');

    function showSkeleton() {
        if (skeleton && grid) {
            grid.classList.add('is-loading');
            skeleton.classList.add('is-active');
        }
    }

    function revealGrid() {
        if (skeleton && grid) {
            skeleton.classList.remove('is-active');
            grid.classList.remove('is-loading');
        }
        cards.forEach((card) => {
            card.classList.add('is-ready');
        });
    }

    function showFeedback(message) {
        if (!toast || !toastText) return;
        toastText.textContent = message;
        toast.classList.add('show');
        clearTimeout(showFeedback._timer);
        showFeedback._timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    }

    // Tampilkan skeleton singkat lalu reveal kartu produk secara bertahap
    showSkeleton();
    requestAnimationFrame(() => {
        setTimeout(revealGrid, 220);
    });

    // Visual feedback saat pindah kategori atau reset filter
    document.querySelectorAll('.js-filter-trigger').forEach((link) => {
        link.addEventListener('click', function () {
            showSkeleton();
            showFeedback('Memuat pilihan buket...');
        });
    });

    // Visual feedback saat submit pencarian
    const searchForm = document.querySelector('.js-search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function () {
            if (searchBtn) {
                searchBtn.textContent = 'Mencari...';
                searchBtn.style.opacity = '0.85';
            }
            showSkeleton();
            showFeedback('Mencari buket pilihanmu...');
        });
    }

    // Visual feedback saat membuka detail produk
    document.querySelectorAll('.js-detail-link').forEach((link) => {
        link.addEventListener('click', function () {
            const namaBuket = this.getAttribute('data-nama') || 'buket';
            showFeedback('Membuka detail ' + namaBuket + '...');
        });
    });

    // Visual feedback saat menambah produk ke keranjang
    document.querySelectorAll('.js-add-cart').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            const namaBuket = this.getAttribute('data-nama') || 'Buket';
            const parentCard = this.closest('.catalog-product-card');
            if (parentCard) {
                parentCard.classList.add('is-selected');
            }
            this.classList.add('is-added');
            this.textContent = '✓ Masuk Keranjang';
            showFeedback(namaBuket + ' ditambahkan ke keranjang ♡');

            if (this.dataset.async === 'true') {
                e.preventDefault();
                fetch(this.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .catch(() => {});
            }
        });
    });
})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>
