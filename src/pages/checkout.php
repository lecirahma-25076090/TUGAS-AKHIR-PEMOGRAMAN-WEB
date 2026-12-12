<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!function_exists('formatRupiah')) {
    function formatRupiah($angka)
    {
        return 'Rp ' . number_format((int) $angka, 0, ',', '.');
    }
}

function parseCheckoutKeyAndSize($raw_key, $raw_val)
{
    $key_str = (string) $raw_key;
    $id_produk = is_array($raw_val) ? (int) ($raw_val['id_produk'] ?? 0) : (int) $key_str;
    $ukuran = is_array($raw_val) ? strtolower(trim((string) ($raw_val['ukuran'] ?? ''))) : '';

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

    $qty = is_array($raw_val) ? (int) ($raw_val['jumlah'] ?? 0) : (is_numeric($raw_val) ? (int) $raw_val : 0);

    return [$id_produk, $ukuran, $qty];
}

function hitungHargaCheckoutUkuran($harga_dasar, $ukuran)
{
    $multipliers = [
        'kecil'    => 1.0,
        'menengah' => 1.3,
        'besar'    => 1.6,
    ];
    $mult = $multipliers[$ukuran] ?? 1.0;
    return (int)(round(((float)$harga_dasar * $mult) / 5000) * 5000);
}

// Memastikan keranjang tersedia
if (empty($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    header("Location: keranjang.php");
    exit;
}

$parsed_entries = [];
$ids = [];
foreach ($_SESSION['keranjang'] as $raw_key => $raw_val) {
    [$id_p, $ukuran, $raw_qty] = parseCheckoutKeyAndSize($raw_key, $raw_val);
    if ($id_p > 0 && $raw_qty > 0) {
        $parsed_entries[] = [
            'id_produk' => $id_p,
            'ukuran'    => $ukuran,
            'qty'       => $raw_qty,
        ];
        $ids[$id_p] = $id_p;
    }
}

if (empty($ids)) {
    header("Location: keranjang.php");
    exit;
}
$id_list = implode(',', array_values($ids));

// Mengambil data produk dari database
$q_items = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk IN ($id_list)");

$produk_map = [];
if ($q_items) {
    while ($row = mysqli_fetch_assoc($q_items)) {
        $produk_map[(int) $row['id_produk']] = $row;
    }
}

$items = [];
$total_harga = 0;

foreach ($parsed_entries as $entry) {
    $id_p = $entry['id_produk'];
    if (!isset($produk_map[$id_p])) {
        continue;
    }
    $row = $produk_map[$id_p];
    $qty = min((int) $entry['qty'], (int) $row['stok']);

    if ($qty > 0) {
        $harga_satuan = hitungHargaCheckoutUkuran($row['harga'], $entry['ukuran']);
        $subtotal = $harga_satuan * $qty;
        $total_harga += $subtotal;

        $item_view = $row;
        $item_view['ukuran'] = $entry['ukuran'];
        $item_view['harga_ukuran'] = $harga_satuan;
        $item_view['qty'] = $qty;
        $item_view['subtotal'] = $subtotal;

        $items[] = $item_view;
    }
}

// Memastikan produk masih tersedia
if (empty($items)) {
    header("Location: keranjang.php");
    exit;
}

$tgl_besok = date('Y-m-d', strtotime('+1 day'));
$tgl_lusa = date('Y-m-d', strtotime('+2 days'));
$tgl_3hari = date('Y-m-d', strtotime('+3 days'));

// Memanggil Navbar
include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT CHECKOUT — SOFT LAVENDER & MULTI-SIDE
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.bc-co-gift {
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
    --tulip-ease: cubic-bezier(0.22, 1, 0.36, 1);
    --tulip-spring: cubic-bezier(0.34, 1.45, 0.64, 1);

    max-width: 1180px;
    margin: 32px auto 54px;
    padding: 0 5.5%;
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    color: var(--lav-ink);
}

.bc-co-gift *,
.bc-co-gift *::before,
.bc-co-gift *::after {
    box-sizing: border-box;
}

/* Header Amplop / Banner Soft Lavender */
.bc-co-hero {
    position: relative;
    padding: 26px 30px;
    border-radius: 24px;
    background: var(--lav-banner-grad);
    color: var(--lav-ink);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 34px rgba(88, 28, 135, 0.14);
    margin-bottom: 26px;
    overflow: hidden;
    animation: bcGiftFromTop 0.65s var(--tulip-ease) both;
}

.bc-co-hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.bc-co-hero::after {
    content: "✿";
    position: absolute;
    right: 26px;
    top: 18px;
    font-family: Georgia, serif;
    font-size: 32px;
    color: var(--lav-rose);
    opacity: 0.45;
    animation: bcGiftFloat 4s ease-in-out infinite;
}

.bc-co-hero h1 {
    margin: 0 0 6px;
    font-family: Georgia, serif;
    font-style: italic;
    font-size: 26px;
    font-weight: 700;
    color: var(--lav-ink);
    animation: bcGiftFromLeft 0.65s var(--tulip-ease) 0.08s both;
}

.bc-co-hero p {
    margin: 0;
    font-size: 13px;
    color: var(--lav-body);
    font-weight: 500;
    animation: bcGiftFromBottom 0.65s var(--tulip-ease) 0.14s both;
}

/* Skeleton Screen Checkout */
.bc-co-skel {
    display: none;
    grid-template-columns: minmax(0, 1.42fr) minmax(0, 1fr);
    gap: 26px;
}

.bc-co-skel.is-active {
    display: grid;
}

.bc-co-body.is-loading {
    display: none;
}

.bc-co-skel-panel {
    padding: 26px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.bc-co-bar {
    height: 16px;
    border-radius: 999px;
    background: linear-gradient(90deg, rgba(243, 232, 255, 0.75) 0%, rgba(216, 180, 254, 0.55) 48%, rgba(243, 232, 255, 0.75) 100%);
    background-size: 220% 100%;
    animation: bcGiftShimmer 1.35s ease-in-out infinite;
}

.bc-co-bar.h { width: 54%; height: 22px; }
.bc-co-bar.f { width: 100%; height: 42px; border-radius: 12px; }
.bc-co-bar.b { width: 100%; height: 48px; border-radius: 999px; }

/* Grid Utama Multi-Side Motion */
.bc-co-gift .checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.42fr) minmax(0, 1fr);
    gap: 26px;
    align-items: start;
}

.bc-co-gift .form-card {
    padding: 26px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 14px 30px rgba(88, 28, 135, 0.12);
    animation: bcGiftFromLeft 0.68s var(--tulip-ease) 0.1s both;
    transition: transform 0.28s var(--tulip-ease), border-color 0.25s ease, box-shadow 0.28s ease;
}

.bc-co-gift .summary-card {
    padding: 26px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 14px 30px rgba(88, 28, 135, 0.12);
    animation: bcGiftFromRight 0.68s var(--tulip-ease) 0.16s both;
    transition: transform 0.28s var(--tulip-ease), border-color 0.25s ease, box-shadow 0.28s ease;
}

.bc-co-gift .form-card:hover,
.bc-co-gift .summary-card:hover {
    border-color: var(--lav-primary);
    box-shadow: 0 18px 36px rgba(109, 40, 217, 0.18);
}

.bc-co-gift .form-group {
    margin-bottom: 16px;
    transition: transform 0.22s var(--tulip-ease);
}

.bc-co-gift .form-group:focus-within {
    transform: translate3d(4px, 0, 0);
}

.bc-co-gift .form-group label {
    display: block;
    margin-bottom: 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--lav-body);
}

.bc-co-gift .form-input {
    width: 100%;
    padding: 11px 14px;
    border-radius: 12px;
    border: 1.5px solid var(--lav-border);
    background: rgba(255, 255, 255, 0.88);
    color: var(--lav-ink);
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
}

.bc-co-gift .form-input:hover {
    border-color: var(--lav-primary);
}

.bc-co-gift .form-input:focus {
    outline: none;
    background: #ffffff;
    border-color: var(--lav-primary);
    box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.16);
}

/* Chip Tanggal Pengiriman Cepat */
.bc-date-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.bc-date-chip {
    padding: 6px 12px;
    border-radius: 999px;
    border: 1.5px solid var(--lav-border);
    background: var(--lav-soft-card);
    color: var(--lav-ink);
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.24s var(--tulip-spring), background-color 0.2s ease, color 0.2s ease;
}

.bc-date-chip:hover {
    transform: translate3d(0, -2px, 0);
    background: #ffffff;
    border-color: var(--lav-primary);
}

.bc-date-chip.is-active {
    background: var(--lav-btn);
    color: #ffffff;
    border-color: transparent;
}

/* Tombol Submit */
.bc-co-gift .btn-primary {
    position: relative;
    overflow: hidden;
    width: 100%;
    margin-top: 8px;
    padding: 13px 22px;
    border: none;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 10px 22px -5px rgba(109, 40, 217, 0.42);
    transition: transform 0.28s var(--tulip-spring), box-shadow 0.25s ease, filter 0.2s ease;
}

.bc-co-gift .btn-primary:hover {
    transform: translate3d(0, -2px, 0) scale(1.015);
    box-shadow: 0 14px 26px -5px rgba(192, 38, 211, 0.5);
    filter: brightness(1.04);
}

.bc-co-gift .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(0.96);
}

/* Kartu Ucapan Live Preview */
.bc-co-gift .summary-card {
    position: sticky;
    top: 88px;
}

.bc-co-gift .summary-card h3 {
    margin: 0 0 14px;
    font-family: Georgia, serif;
    font-size: 18px;
    font-weight: 600;
    color: var(--lav-ink);
}

.bc-gift-preview {
    padding: 16px 18px;
    margin-bottom: 16px;
    border-radius: 16px;
    background: linear-gradient(145deg, rgba(252, 246, 255, 0.96) 0%, rgba(239, 222, 252, 0.94) 100%);
    border: 1.5px dashed var(--lav-primary);
    transition: transform 0.26s var(--tulip-spring);
}

.bc-gift-preview:hover {
    transform: scale(1.015);
}

.bc-gift-preview-tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.8px;
    margin-bottom: 8px;
}

.bc-gift-preview-to {
    font-size: 12px;
    font-weight: 700;
    color: var(--lav-body);
    margin-bottom: 4px;
}

.bc-gift-preview-msg {
    font-family: Georgia, serif;
    font-style: italic;
    font-size: 13px;
    line-height: 1.6;
    color: var(--lav-ink);
    word-break: break-word;
}

.bc-co-gift .summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 9px 10px;
    margin: 0 -10px 4px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: var(--lav-body);
    transition: background-color 0.2s ease, transform 0.22s var(--tulip-ease);
}

.bc-co-gift .summary-row:not(.total-row):hover {
    background: var(--lav-soft-card);
    transform: translate3d(3px, 0, 0);
}

.bc-co-gift .summary-row strong {
    color: var(--lav-ink);
    white-space: nowrap;
}

.bc-co-gift .sep {
    border: none;
    border-top: 1.5px dashed var(--lav-border);
    margin: 14px 0;
}

.bc-co-gift .total-row {
    padding: 12px 14px;
    margin: 0 -14px;
    border-radius: 14px;
    background: var(--lav-soft-card);
    border: 1px solid var(--lav-border);
    font-size: 14.5px;
    font-weight: 700;
    color: var(--lav-ink);
    animation: bcGiftFromBottom 0.65s var(--tulip-ease) 0.2s both;
}

.bc-co-gift .total-row strong {
    font-size: 16px;
    font-weight: 800;
    color: var(--lav-primary);
}

/* Toast Feedback */
.bc-co-toast {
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
    opacity: 0;
    transform: translate3d(0, 14px, 0);
    pointer-events: none;
    transition: opacity 0.28s var(--tulip-ease), transform 0.28s var(--tulip-ease);
}

.bc-co-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

@keyframes bcGiftFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcGiftFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcGiftFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcGiftFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcGiftFloat {
    0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
    50% { transform: translate3d(0, -5px, 0) rotate(8deg); }
}

@keyframes bcGiftShimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

@media (prefers-reduced-motion: reduce) {
    .bc-co-gift,
    .bc-co-gift *,
    .bc-co-gift *::before,
    .bc-co-gift *::after {
        animation: none !important;
        transition: none !important;
    }
}

@media (max-width: 900px) {
    .bc-co-gift .checkout-layout,
    .bc-co-skel {
        grid-template-columns: minmax(0, 1fr);
    }

    .bc-co-gift .summary-card {
        position: static;
    }
}

@media (max-width: 600px) {
    .bc-co-gift {
        margin: 20px auto 38px;
        padding: 0 4.5%;
    }

    .bc-co-gift .bc-co-hero,
    .bc-co-gift .form-card,
    .bc-co-gift .summary-card {
        padding: 18px;
        border-radius: 16px;
    }
}
</style>

<div class="container bc-co-gift">
    <div class="bc-co-hero">
        <h1>Checkout & Kartu Ucapan Buket</h1>
        <p>Rangkai detail pengiriman dan pesan spesial untuk buket pilihanmu.</p>
    </div>

    <!-- SKELETON SCREEN -->
    <div class="bc-co-skel is-active" id="bcCoSkel" aria-hidden="true">
        <div class="bc-co-skel-panel">
            <div class="bc-co-bar h"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar b"></div>
        </div>
        <div class="bc-co-skel-panel">
            <div class="bc-co-bar h"></div>
            <div class="bc-co-bar f"></div>
            <div class="bc-co-bar f"></div>
        </div>
    </div>

    <div class="bc-co-body is-loading" id="bcCoBody">
        <div class="checkout-layout">

            <!-- Form data pelanggan -->
            <form method="POST" action="../proses/proses_checkout.php" class="form-card" id="bcGiftForm">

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

                    <div class="bc-date-chips">
                        <button type="button" class="bc-date-chip" data-date="<?= $tgl_besok ?>" data-label="Besok">Besok</button>
                        <button type="button" class="bc-date-chip" data-date="<?= $tgl_lusa ?>" data-label="Lusa">Lusa</button>
                        <button type="button" class="bc-date-chip" data-date="<?= $tgl_3hari ?>" data-label="3 Hari Lagi">3 Hari Lagi</button>
                    </div>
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

                <button type="submit" class="btn-primary" id="bcGiftSubmit">
                    Buat Pesanan
                </button>

            </form>

            <!-- Ringkasan pesanan + Pratinjau Kartu Ucapan -->
            <div class="summary-card">
                <h3>Ringkasan Pesanan</h3>

                <div class="bc-gift-preview">
                    <span class="bc-gift-preview-tag">KARTU UCAPAN BUKET</span>
                    <div class="bc-gift-preview-to" id="bcPreviewTo">Untuk: Penerima Spesial</div>
                    <div class="bc-gift-preview-msg" id="bcPreviewMsg">
                        "Selamat wisuda ya, semoga sukses selalu!"
                    </div>
                </div>

                <?php foreach ($items as $it): ?>
                    <div class="summary-row">
                        <span>
                            <?= htmlspecialchars($it['nama_produk']) ?>
                            (<?= htmlspecialchars(ucfirst($it['ukuran'])) ?>, x<?= (int) $it['qty'] ?>)
                        </span>

                        <strong>
                            <?= formatRupiah((int) $it['subtotal']) ?>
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
</div>

<div class="bc-co-toast" id="bcCoToast" role="status" aria-live="polite"></div>

<script>
(function () {
    const skel = document.getElementById('bcCoSkel');
    const body = document.getElementById('bcCoBody');
    const namaInput = document.getElementById('nama_pelanggan');
    const catatanInput = document.getElementById('catatan_kartu');
    const tglInput = document.getElementById('tanggal_kirim');
    const previewTo = document.getElementById('bcPreviewTo');
    const previewMsg = document.getElementById('bcPreviewMsg');
    const form = document.getElementById('bcGiftForm');
    const submitBtn = document.getElementById('bcGiftSubmit');
    const toast = document.getElementById('bcCoToast');

    function showCoToast(msg) {
        if (!toast) return;
        toast.textContent = msg + ' ♡';
        toast.classList.add('show');
        clearTimeout(showCoToast._t);
        showCoToast._t = setTimeout(() => toast.classList.remove('show'), 2100);
    }

    requestAnimationFrame(() => {
        setTimeout(() => {
            if (skel && body) {
                skel.classList.remove('is-active');
                body.classList.remove('is-loading');
            }
        }, 180);
    });

    if (namaInput && previewTo) {
        namaInput.addEventListener('input', function () {
            const val = this.value.trim();
            previewTo.textContent = 'Untuk: ' + (val || 'Penerima Spesial');
        });
    }

    if (catatanInput && previewMsg) {
        catatanInput.addEventListener('input', function () {
            const val = this.value.trim();
            previewMsg.textContent = '"' + (val || 'Selamat wisuda ya, semoga sukses selalu!') + '"';
        });
    }

    document.querySelectorAll('.bc-date-chip').forEach((chip) => {
        chip.addEventListener('click', function () {
            const chosen = this.getAttribute('data-date');
            const label = this.getAttribute('data-label') || chosen;
            if (tglInput && chosen) {
                tglInput.value = chosen;
            }
            document.querySelectorAll('.bc-date-chip').forEach((c) => c.classList.remove('is-active'));
            this.classList.add('is-active');
            showCoToast('Tanggal kirim: ' + label);
        });
    });

    if (form) {
        form.addEventListener('submit', function () {
            if (submitBtn) {
                submitBtn.textContent = 'Membuat Pesanan...';
                submitBtn.disabled = true;
            }
            showCoToast('Menyimpan pesanan BloomCraft...');
        });
    }
})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>