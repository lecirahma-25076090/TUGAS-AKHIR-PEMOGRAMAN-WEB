<?php
require_once __DIR__ . '/../config/koneksi.php';

// Mengambil kata kunci pencarian.
// Tetap mendukung URL lama yang menggunakan parameter ?kode=
$cari = trim($_GET['cari'] ?? $_GET['kode'] ?? '');

$pesanan = null;
$items = [];
$pembayaran = null;

$hasil_pesanan = [];
$hasil_custom = [];
$custom_ditemukan = null;

// Fungsi untuk menjalankan pencarian berdasarkan kode pesanan.
function cariPesanan($conn, $kode)
{
    $query = "SELECT ps.*, pl.nama_pelanggan
              FROM pesanan ps
              JOIN pelanggan pl ON ps.id_pelanggan = pl.id_pelanggan
              WHERE ps.kode_pesanan = ?
              LIMIT 1";

    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = $result ? mysqli_fetch_assoc($result) : null;

    mysqli_stmt_close($stmt);

    return $data;
}

// Fungsi untuk mencari pengajuan Custom Bouquet.
function cariCustom($conn, $kode)
{
    $query = "SELECT *
              FROM custom_bouquet
              WHERE kode_custom = ?
              LIMIT 1";

    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = $result ? mysqli_fetch_assoc($result) : null;

    mysqli_stmt_close($stmt);

    return $data;
}

if ($cari !== '') {

    // Pencarian menggunakan kode Custom Bouquet.
    if (stripos($cari, 'CUS-') === 0) {

        $custom_ditemukan = cariCustom($conn, $cari);

    // Pencarian menggunakan kode pesanan biasa.
    } elseif (stripos($cari, 'BKT-') === 0) {

        $pesanan = cariPesanan($conn, $cari);

    // Selain kode BKT/CUS, pencarian dianggap sebagai nomor WhatsApp.
    } else {

        // Mencari seluruh pesanan berdasarkan nomor WhatsApp.
        $query_pesanan = "SELECT
                            ps.id_pesanan,
                            ps.kode_pesanan,
                            ps.tanggal_pesan,
                            ps.tanggal_pengiriman,
                            ps.status_pesanan,
                            pl.nama_pelanggan
                          FROM pesanan ps
                          JOIN pelanggan pl
                            ON ps.id_pelanggan = pl.id_pelanggan
                          WHERE pl.no_whatsapp = ?
                          ORDER BY ps.tanggal_pesan DESC";

        $stmt = mysqli_prepare($conn, $query_pesanan);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $cari);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            while ($result && ($data = mysqli_fetch_assoc($result))) {
                $hasil_pesanan[] = $data;
            }

            mysqli_stmt_close($stmt);
        }

        // Mencari seluruh pengajuan Custom Bouquet berdasarkan WhatsApp.
        $query_custom = "SELECT
                            id_custom,
                            kode_custom,
                            nama_pelanggan,
                            no_whatsapp,
                            status_custom,
                            harga_penawaran,
                            tanggal_pengajuan
                         FROM custom_bouquet
                         WHERE no_whatsapp = ?
                         ORDER BY tanggal_pengajuan DESC";

        $stmt = mysqli_prepare($conn, $query_custom);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $cari);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            while ($result && ($data = mysqli_fetch_assoc($result))) {
                $hasil_custom[] = $data;
            }

            mysqli_stmt_close($stmt);
        }
    }

    // Jika pesanan ditemukan, ambil rincian dan pembayarannya.
    if ($pesanan) {

        $id_psn = (int) $pesanan['id_pesanan'];

        // LEFT JOIN diperlukan agar rincian Custom Bouquet
        // yang tidak memiliki id_produk tetap dapat ditampilkan.
        $query_detail = "SELECT
                            dp.*,
                            COALESCE(
                                p.nama_produk,
                                CONCAT('Custom Bouquet - ', cb.kode_custom)
                            ) AS nama_produk
                         FROM detail_pesanan dp
                         LEFT JOIN produk p
                            ON dp.id_produk = p.id_produk
                         LEFT JOIN custom_bouquet cb
                            ON dp.id_custom = cb.id_custom
                         WHERE dp.id_pesanan = ?";

        $stmt_detail = mysqli_prepare($conn, $query_detail);

        if ($stmt_detail) {
            mysqli_stmt_bind_param($stmt_detail, "i", $id_psn);
            mysqli_stmt_execute($stmt_detail);

            $result_detail = mysqli_stmt_get_result($stmt_detail);

            while ($result_detail && ($d = mysqli_fetch_assoc($result_detail))) {
                $items[] = $d;
            }

            mysqli_stmt_close($stmt_detail);
        }

        // Mengambil informasi pembayaran.
        $query_pembayaran = "SELECT *
                             FROM pembayaran
                             WHERE id_pesanan = ?
                             LIMIT 1";

        $stmt_pembayaran = mysqli_prepare($conn, $query_pembayaran);

        if ($stmt_pembayaran) {
            mysqli_stmt_bind_param($stmt_pembayaran, "i", $id_psn);
            mysqli_stmt_execute($stmt_pembayaran);

            $result_pembayaran = mysqli_stmt_get_result($stmt_pembayaran);
            $pembayaran = $result_pembayaran
                ? mysqli_fetch_assoc($result_pembayaran)
                : null;

            mysqli_stmt_close($stmt_pembayaran);
        }
    }
}

include __DIR__ . '/../components/novbar.php';
?>

<style>
/* =====================================================
   BLOOMCRAFT TRACKING — SOFT LAVENDER & MULTI-SIDE MOTION
   (Selaras dengan Admin • Tanpa mengubah struktur & logika)
===================================================== */

.tracking-page.container {
    --lav-bg: #d8c3f8;
    --lav-bg-grad: linear-gradient(135deg, #cbb2f5 0%, #e2d1fc 52%, #f5d9ec 100%);
    --lav-banner-grad: linear-gradient(145deg, rgba(252, 248, 255, 0.94) 0%, rgba(242, 228, 252, 0.92) 58%, rgba(228, 210, 242, 0.92) 100%);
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

    width: 100% !important;
    max-width: 100% !important;
    min-height: 75vh;
    margin: 0 !important;
    padding: 36px 7% 84px !important;
    box-sizing: border-box;
    background-color: var(--lav-bg);
    background-image:
        radial-gradient(circle at 82% 85%, rgba(255, 228, 242, 0.85) 0%, transparent 45%),
        radial-gradient(circle at 18% 15%, rgba(167, 139, 250, 0.55) 0%, transparent 50%),
        var(--lav-bg-grad);
    font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
    color: var(--lav-ink);
    overflow-x: clip;
}

.tracking-page.container * {
    box-sizing: border-box;
}

.tracking-banner {
    position: relative;
    overflow: hidden;
    max-width: 1140px;
    min-height: 230px;
    margin: 0 auto 24px;
    padding: 38px 46px;
    border-radius: 22px;
    border: 1.5px solid var(--lav-border-soft);
    background: var(--lav-banner-grad);
    box-shadow: 0 14px 32px rgba(88, 28, 135, 0.14);
    display: flex;
    flex-direction: column;
    justify-content: center;
    animation: bcTrackFromTop 0.68s var(--lav-ease) both;
}

.tracking-banner::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.tracking-banner-art {
    position: absolute;
    right: 48px;
    top: 50%;
    transform: translate3d(0, -50%, 0);
    width: 170px;
    height: 170px;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    z-index: 0;
    animation: bcTrackArtFromRight 0.78s var(--lav-spring) 0.12s both, bcTrackFloat 4.2s ease-in-out 0.9s infinite;
}

.tracking-banner-art .flower-bg {
    position: absolute;
    font-family: 'Georgia', serif;
    font-size: 168px;
    line-height: 1;
    color: rgba(109, 40, 217, 0.22);
    user-select: none;
}

.tracking-banner-art .heart-center {
    position: relative;
    z-index: 1;
    font-family: 'Georgia', serif;
    font-size: 44px;
    line-height: 1;
    color: var(--lav-rose);
    transform: translate3d(2px, 3px, 0);
    user-select: none;
}

.tracking-eyebrow {
    position: relative;
    z-index: 1;
    display: inline-block;
    width: fit-content;
    padding: 6px 14px;
    margin-bottom: 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.85);
    border: 1.5px solid var(--lav-border);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2.2px;
    text-transform: uppercase;
    color: var(--lav-primary);
    animation: bcTrackFromLeft 0.6s var(--lav-ease) 0.08s both;
}

.tracking-banner h1 {
    position: relative;
    z-index: 1;
    margin: 0 0 10px;
    font-family: 'Georgia', serif;
    font-size: clamp(32px, 4.2vw, 44px);
    font-weight: 600;
    line-height: 1.18;
    color: var(--lav-ink);
    animation: bcTrackFromLeft 0.68s var(--lav-ease) 0.14s both;
}

.tracking-title-heart {
    display: inline-block;
    margin-left: 6px;
    font-family: 'Georgia', serif;
    font-weight: 400;
    font-size: 0.86em;
    color: var(--lav-rose);
    transition: transform 0.28s var(--lav-spring);
}

.tracking-banner:hover .tracking-title-heart {
    transform: scale(1.16);
}

.tracking-banner p {
    position: relative;
    z-index: 1;
    margin: 0;
    max-width: 660px;
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--lav-body);
    font-weight: 500;
    animation: bcTrackFromBottom 0.68s var(--lav-ease) 0.2s both;
}

.tracking-banner p .inline-heart {
    font-family: 'Georgia', serif;
    color: var(--lav-rose);
}

.tracking-search {
    max-width: 1140px;
    margin: 0 auto 24px;
    padding: 26px 32px;
    border-radius: 20px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 12px 28px rgba(88, 28, 135, 0.1);
    animation: bcTrackFromBottom 0.7s var(--lav-ease) 0.12s both;
}

.tracking-search-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.tracking-search label {
    margin: 0;
    font-family: 'Georgia', serif;
    font-size: 18px;
    font-weight: 600;
    color: var(--lav-ink);
    animation: bcTrackFromLeft 0.65s var(--lav-ease) 0.18s both;
}

.tracking-search label .label-heart {
    color: var(--lav-rose);
    margin-left: 4px;
}

.tracking-search-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1 1 420px;
    max-width: 620px;
    animation: bcTrackFromRight 0.68s var(--lav-ease) 0.22s both;
}

.tracking-search .form-input {
    flex: 1;
    min-width: 0;
    height: 46px;
    margin: 0 !important;
    padding: 0 18px !important;
    border-radius: 999px !important;
    border: 1.5px solid var(--lav-border) !important;
    background: rgba(255, 255, 255, 0.88) !important;
    color: var(--lav-ink) !important;
    font-size: 13.5px !important;
    font-weight: 600;
    line-height: 46px;
    outline: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
}

.tracking-search .form-input:focus {
    background: #ffffff !important;
    border-color: var(--lav-primary) !important;
    box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.16);
}

.tracking-search .btn-primary {
    position: relative;
    overflow: hidden;
    height: 46px;
    margin: 0 !important;
    padding: 0 24px !important;
    border: none !important;
    border-radius: 999px !important;
    background: var(--lav-btn) !important;
    color: #ffffff !important;
    font-size: 13px;
    font-weight: 700;
    line-height: 46px;
    white-space: nowrap;
    cursor: pointer;
    box-shadow: 0 8px 20px -4px rgba(109, 40, 217, 0.42);
    transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease;
}

.tracking-search .btn-primary:hover {
    transform: translate3d(0, -2px, 0) scale(1.02);
    box-shadow: 0 12px 24px -4px rgba(192, 38, 211, 0.5);
}

.tracking-search .btn-primary:active {
    transform: translate3d(0, 1px, 0) scale(0.95);
}

.tracking-search small {
    display: block;
    margin-top: 12px;
    font-size: 12.5px;
    line-height: 1.6;
    color: var(--lav-muted);
    font-weight: 600;
    animation: bcTrackFromBottom 0.65s var(--lav-ease) 0.26s both;
}

.tracking-skeleton {
    max-width: 1140px;
    margin: 0 auto 24px;
    padding: 28px 34px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    display: none;
    flex-direction: column;
    gap: 14px;
}

.tracking-skeleton.is-active {
    display: flex;
}

.tracking-result-wrap.is-loading {
    display: none;
}

.track-shimmer {
    height: 16px;
    border-radius: 999px;
    background: linear-gradient(
        90deg,
        rgba(243, 232, 255, 0.75) 0%,
        rgba(216, 180, 254, 0.55) 48%,
        rgba(243, 232, 255, 0.75) 100%
    );
    background-size: 220% 100%;
    animation: bcTrackShimmer 1.35s ease-in-out infinite;
}

.track-shimmer.title {
    width: 38%;
    height: 24px;
}

.track-shimmer.mid {
    width: 72%;
}

.track-shimmer.short {
    width: 48%;
}

.tracking-not-found {
    max-width: 1140px;
    margin: 0 auto 24px;
    padding: 28px 32px;
    border-radius: 20px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 12px 26px rgba(88, 28, 135, 0.1);
    text-align: center;
    animation: bcTrackFromBottom 0.55s var(--lav-ease) both;
}

.tracking-not-found span {
    display: inline-block;
    font-family: 'Georgia', serif;
    font-size: 24px;
    color: var(--lav-rose);
    margin-bottom: 6px;
}

.tracking-not-found h3 {
    margin: 0 0 8px;
    font-family: 'Georgia', serif;
    font-size: 20px;
    color: var(--lav-ink);
}

.tracking-not-found p {
    margin: 0;
    font-size: 14px;
    line-height: 1.65;
    color: var(--lav-body);
    font-weight: 500;
}

.tracking-card {
    position: relative;
    overflow: hidden;
    max-width: 1140px;
    margin: 0 auto;
    padding: 32px 34px;
    border-radius: 22px;
    background: var(--lav-card);
    border: 1.5px solid var(--lav-border-soft);
    box-shadow: 0 16px 34px rgba(88, 28, 135, 0.14);
    animation: bcTrackFromBottom 0.65s var(--lav-ease) both;
}

.tracking-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
}

.tracking-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding-bottom: 20px;
    margin-bottom: 24px;
    border-bottom: 1.5px solid var(--lav-border);
    animation: bcTrackFromTop 0.62s var(--lav-ease) 0.08s both;
}

.tracking-card-label {
    display: inline-block;
    margin-bottom: 6px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--lav-primary);
    text-transform: uppercase;
}

.tracking-top h2 {
    margin: 0 0 8px;
    font-family: 'Georgia', serif;
    font-size: 26px;
    color: var(--lav-ink);
}

.tracking-top p {
    margin: 4px 0 0;
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--lav-body);
    font-weight: 600;
}

.status-pill {
    padding: 8px 16px;
    border-radius: 999px;
    background: var(--lav-soft-card);
    border: 1.5px solid var(--lav-border);
    color: var(--lav-primary);
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
    animation: bcTrackFromRight 0.65s var(--lav-spring) 0.12s both;
}

.tracking-information {
    padding-top: 20px;
    margin-top: 20px;
    border-top: 1.5px solid var(--lav-border);
    transition: transform 0.25s var(--lav-ease);
}

.tracking-information:nth-of-type(1) {
    animation: bcTrackFromLeft 0.65s var(--lav-ease) 0.16s both;
}

.tracking-information:nth-of-type(2) {
    animation: bcTrackFromRight 0.65s var(--lav-ease) 0.22s both;
}

.tracking-information:nth-of-type(3) {
    animation: bcTrackFromBottom 0.65s var(--lav-ease) 0.28s both;
}

.tracking-information:first-of-type {
    padding-top: 0;
    margin-top: 0;
    border-top: none;
}

.tracking-information h3 {
    margin: 0 0 12px;
    font-family: 'Georgia', serif;
    font-size: 18px;
    color: var(--lav-ink);
}

.tracking-information > p {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
    color: var(--lav-body);
    font-weight: 500;
}

.track-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.track-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px dashed var(--lav-border);
    font-size: 14px;
    font-weight: 600;
    color: var(--lav-ink);
    transition: padding-left 0.22s var(--lav-ease);
}

.track-list li:hover {
    padding-left: 6px;
}

.track-list li:last-child {
    border-bottom: none;
}

.track-list li small {
    color: var(--lav-muted);
    margin-left: 6px;
}

.track-total,
.payment-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
    font-size: 14px;
    font-weight: 600;
    color: var(--lav-body);
}

.track-total {
    margin-top: 10px;
    padding-top: 14px;
    border-top: 1.5px solid var(--lav-border);
    font-size: 15px;
    color: var(--lav-ink);
}

.track-total strong {
    color: var(--lav-primary);
    font-weight: 800;
}

.tracking-alert {
    margin-top: 14px;
    padding: 14px 18px;
    border-radius: 14px;
    background: rgba(252, 231, 243, 0.92);
    border: 1.5px solid var(--lav-rose);
    color: #831843;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.6;
}

.tracking-reupload {
    display: inline-block;
    margin-top: 12px;
    padding: 11px 22px;
    border-radius: 999px;
    background: var(--lav-btn);
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 8px 20px -4px rgba(109, 40, 217, 0.42);
    transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease;
}

.tracking-reupload:hover {
    transform: translate3d(0, -2px, 0) scale(1.02);
    box-shadow: 0 12px 24px -4px rgba(192, 38, 211, 0.5);
}

.tracking-toast {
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

.tracking-toast.show {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

@keyframes bcTrackFromTop {
    from { opacity: 0; transform: translate3d(0, -24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcTrackFromBottom {
    from { opacity: 0; transform: translate3d(0, 24px, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcTrackFromLeft {
    from { opacity: 0; transform: translate3d(-32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcTrackFromRight {
    from { opacity: 0; transform: translate3d(32px, 0, 0); }
    to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes bcTrackArtFromRight {
    from { opacity: 0; transform: translate3d(42px, -50%, 0); }
    to { opacity: 1; transform: translate3d(0, -50%, 0); }
}

@keyframes bcTrackFloat {
    0%, 100% { transform: translate3d(0, -50%, 0); }
    50% { transform: translate3d(0, calc(-50% - 6px), 0); }
}

@keyframes bcTrackShimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

@media (prefers-reduced-motion: reduce) {
    .tracking-page.container *,
    .tracking-page.container *::before,
    .tracking-page.container *::after {
        animation: none !important;
        transition: none !important;
    }
}

@media (max-width: 768px) {
    .tracking-page.container {
        padding: 24px 4% 64px !important;
    }

    .tracking-banner {
        min-height: 195px;
        padding: 28px 22px;
        border-radius: 18px;
    }

    .tracking-banner-art {
        right: 14px;
        width: 118px;
        height: 118px;
    }

    .tracking-banner-art .flower-bg {
        font-size: 116px;
    }

    .tracking-banner-art .heart-center {
        font-size: 30px;
    }

    .tracking-search,
    .tracking-card,
    .tracking-not-found,
    .tracking-skeleton {
        padding: 22px 18px;
        border-radius: 18px;
    }

    .tracking-search-row {
        flex-direction: column;
        align-items: stretch;
        max-width: 100%;
    }

    .tracking-search .form-input,
    .tracking-search .btn-primary {
        width: 100%;
    }

    .tracking-top {
        flex-direction: column;
    }
}
</style>

<div class="container tracking-page">

    <section class="tracking-banner">
        <span class="tracking-eyebrow">BLOOMCRAFT ORDER SERVICE</span>

        <h1>
            Lacak Status Pesanan
            <span class="tracking-title-heart">♡</span>
        </h1>

        <p>
            Setiap buket punya cerita. Yuk, lihat sampai mana pesanan spesialmu sedang diproses
            <span class="inline-heart">♡</span>
        </p>

        <div class="tracking-banner-art" aria-hidden="true">
            <span class="flower-bg">❀</span>
            <span class="heart-center">♡</span>
        </div>
    </section>

    <form method="GET" class="tracking-search js-track-form">

        <div class="tracking-search-top">
            <label for="kode-pesanan">
                Masukkan Kode Pesanan atau Nomor WhatsApp
                <span class="label-heart">♡</span>
            </label>

            <div class="tracking-search-row">
                <input
                    type="text"
                    id="kode-pesanan"
                    name="cari"
                    class="form-input"
                    placeholder="Contoh: BKT-... / CUS-... / 08xxxxxxxxxx"
                    value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <button type="submit" class="btn-primary">
                    Lacak Pesanan
                </button>
            </div>
        </div>

        <small>
            Masukkan kode pesanan, kode pengajuan Custom Bouquet,
            atau nomor WhatsApp yang digunakan saat memesan.
        </small>

    </form>

    <div class="tracking-skeleton" id="trackingSkeleton" aria-hidden="true">
        <div class="track-shimmer title"></div>
        <div class="track-shimmer mid"></div>
        <div class="track-shimmer short"></div>
        <div class="track-shimmer mid"></div>
    </div>

    <div class="tracking-result-wrap" id="trackingResultWrap">

        <?php if ($cari !== '' && stripos($cari, 'CUS-') === 0): ?>

            <?php if ($custom_ditemukan): ?>

                <section class="tracking-card">
                    <div class="tracking-top">
                        <div>
                            <span class="tracking-card-label">CUSTOM BOUQUET INFORMATION</span>
                            <h2><?= htmlspecialchars($custom_ditemukan['kode_custom']); ?></h2>
                            <p>
                                Pelanggan:
                                <?= htmlspecialchars($custom_ditemukan['nama_pelanggan']); ?>
                            </p>
                        </div>

                        <span class="status-pill">
                            <?= htmlspecialchars($custom_ditemukan['status_custom']); ?>
                        </span>
                    </div>

                    <div class="tracking-information">
                        <h3>Informasi Pengajuan</h3>
                        <p>
                            Nomor WhatsApp:
                            <?= htmlspecialchars($custom_ditemukan['no_whatsapp']); ?>
                        </p>

                        <p>
                            Harga Penawaran:
                            <?= $custom_ditemukan['harga_penawaran'] !== null
                                ? formatRupiah((int)$custom_ditemukan['harga_penawaran'])
                                : 'Belum tersedia'; ?>
                        </p>

                        <a
                            href="status_custom_bouquet.php?kode=<?= urlencode($custom_ditemukan['kode_custom']); ?>"
                            class="tracking-reupload"
                        >
                            Lihat Detail dan Status Pengajuan
                        </a>
                    </div>
                </section>

            <?php else: ?>

                <div class="tracking-not-found">
                    <span>♡</span>
                    <h3>Pengajuan Custom Bouquet Tidak Ditemukan</h3>
                    <p>
                        Kode pengajuan
                        <strong><?= htmlspecialchars($cari); ?></strong>
                        tidak ditemukan. Periksa kembali kode yang kamu masukkan.
                    </p>
                </div>

            <?php endif; ?>

        <?php elseif ($cari !== '' && stripos($cari, 'BKT-') === 0): ?>

            <?php if ($pesanan): ?>

                <?php
                // Mengambil informasi pengiriman dari data pesanan.
                $metode_pengiriman = $pesanan['metode_pengiriman'] ?? '';
                $status_validasi = $pesanan['status_validasi_ongkir'] ?? '';
                $status_persetujuan = $pesanan['status_persetujuan_ongkir'] ?? '';
                $nama_zona = $pesanan['nama_zona_pengiriman'] ?? '';
                $ongkir = (float) ($pesanan['ongkir'] ?? 0);

                $ambil_sendiri = ($metode_pengiriman === 'ambil_sendiri');

                $perlu_persetujuan = (
                    !$ambil_sendiri &&
                    $status_validasi === 'disetujui' &&
                    $status_persetujuan === 'menunggu persetujuan'
                );
                // Memeriksa apakah pesanan sudah memenuhi syarat untuk pembayaran.
$status_pembayaran = $pembayaran['status_pembayaran'] ?? '';

$boleh_bayar = (
    $ambil_sendiri ||
    (
        $status_validasi === 'disetujui' &&
        in_array(
            $status_persetujuan,
            ['tidak diperlukan', 'disetujui'],
            true
        )
    )
);

// Pembayaran hanya dapat dilakukan jika:
// 1. Ongkir sudah memenuhi ketentuan.
// 2. Belum ada pembayaran, atau pembayaran sebelumnya ditolak.
$boleh_upload_pembayaran = (
    $boleh_bayar &&
    (
        !$pembayaran ||
        $status_pembayaran === 'tidak valid'
    )
);
                ?>

                <section class="tracking-card">

                    <div class="tracking-top">
                        <div>
                            <span class="tracking-card-label">ORDER INFORMATION</span>

                            <h2>
                                <?= htmlspecialchars($pesanan['kode_pesanan']) ?>
                            </h2>

                            <p>
                                Pelanggan:
                                <?= htmlspecialchars($pesanan['nama_pelanggan']) ?>
                            </p>

                            <p>
                                Tanggal Kirim:
                                <?= htmlspecialchars($pesanan['tanggal_pengiriman']) ?>
                            </p>
                        </div>

                        <span class="status-pill">
                            <?= htmlspecialchars($pesanan['status_pesanan']) ?>
                        </span>
                    </div>

                    <!-- Informasi Pengiriman dan Validasi Ongkir -->
                    <div class="tracking-information">
                        <h3>Informasi Pengiriman</h3>

                        <div class="payment-detail-row">
                            <span>Metode Pengiriman</span>
                            <strong>
                                <?= $ambil_sendiri ? 'Ambil Sendiri' : 'Diantar' ?>
                            </strong>
                        </div>

                        <?php if ($ambil_sendiri): ?>

                            <div class="payment-detail-row">
                                <span>Biaya Pengiriman</span>
                                <strong>Rp0</strong>
                            </div>

                            <div class="tracking-alert">
                                Pesanan menggunakan metode ambil sendiri.
                                Tidak diperlukan validasi alamat maupun persetujuan biaya pengiriman.
                            </div>

                        <?php else: ?>

                            <p>
                                <strong>Alamat Pengiriman:</strong><br>
                                <?= nl2br(htmlspecialchars($pesanan['alamat_pengiriman'] ?? 'Belum tersedia')) ?>
                            </p>

                            <div class="payment-detail-row">
                                <span>Zona Pengiriman</span>
                                <strong>
                                    <?= htmlspecialchars($nama_zona !== '' ? $nama_zona : 'Belum ditentukan') ?>
                                </strong>
                            </div>

                            <div class="payment-detail-row">
                                <span>Biaya Pengiriman</span>
                                <strong>
                                    <?= formatRupiah((int) $ongkir) ?>
                                </strong>
                            </div>

                            <div class="payment-detail-row">
                                <span>Status Validasi Admin</span>
                                <strong>
                                    <?= htmlspecialchars($status_validasi !== '' ? $status_validasi : 'Belum diproses') ?>
                                </strong>
                            </div>

                            <div class="payment-detail-row">
                                <span>Status Persetujuan Biaya</span>
                                <strong>
                                    <?= htmlspecialchars($status_persetujuan !== '' ? $status_persetujuan : 'Belum diproses') ?>
                                </strong>
                            </div>

                            <?php if ($status_validasi !== 'disetujui'): ?>

                                <div class="tracking-alert">
                                    Alamat dan zona pengiriman kamu masih menunggu pemeriksaan admin.
                                    Pembayaran belum dapat dilakukan sebelum proses validasi selesai.
                                </div>

                            <?php elseif ($perlu_persetujuan): ?>

                                <div class="tracking-alert">
                                    Admin telah memeriksa alamat pengiriman dan menetapkan biaya pengiriman
                                    sebesar <strong><?= formatRupiah((int) $ongkir) ?></strong>.
                                    Silakan periksa biaya tersebut dan berikan persetujuan agar kamu dapat
                                    melanjutkan ke tahap pembayaran.
                                </div>

                                <form
                                    method="POST"
                                    action="../proses/proses_persetujuan_ongkir.php"
                                    onsubmit="return confirm('Apakah kamu menyetujui biaya pengiriman tersebut?');"
                                >
                                    <input
                                        type="hidden"
                                        name="id_pesanan"
                                        value="<?= (int) $pesanan['id_pesanan'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="kode_pesanan"
                                        value="<?= htmlspecialchars($pesanan['kode_pesanan'], ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="aksi"
                                        value="setujui"
                                        class="tracking-reupload"
                                        style="border: none; cursor: pointer;"
                                    >
                                        Setujui Biaya Pengiriman
                                    </button>
                                </form>

                            <?php elseif ($status_persetujuan === 'disetujui'): ?>

                                <div class="tracking-alert">
                                    Biaya pengiriman telah kamu setujui.
                                    Kamu dapat melanjutkan ke tahap pembayaran apabila pesanan
                                    sudah memenuhi ketentuan pembayaran.
                                </div>

                            <?php elseif ($status_persetujuan === 'tidak diperlukan'): ?>

                                <div class="tracking-alert">
                                    Validasi pengiriman telah disetujui oleh admin.
                                    Tidak ada perubahan biaya pengiriman yang memerlukan persetujuan tambahan.
                                </div>

                            <?php endif; ?>

                        <?php endif; ?>
                    </div>

                    <div class="tracking-information">
                        <h3>Rincian Buket</h3>

                        <ul class="track-list">

                            <?php foreach ($items as $it): ?>

                                <li>
                                    <span>
                                        <?= htmlspecialchars($it['nama_produk']) ?>
                                        <small><?= (int) $it['jumlah'] ?> buah</small>
                                    </span>

                                    <strong>
                                        <?= formatRupiah((int) $it['subtotal']) ?>
                                    </strong>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                        <div class="track-total">
                            <span>Total Pesanan</span>

                            <strong>
                                <?= formatRupiah((int) $pesanan['total_harga']) ?>
                            </strong>
                        </div>
                    </div>

                    <div class="tracking-information">
    <h3>Informasi Pembayaran</h3>

    <?php if ($pembayaran): ?>

        <div class="payment-detail-row">
            <span>Metode Pembayaran</span>
            <strong>
                <?= htmlspecialchars($pembayaran['metode_pembayaran'] ?? '-') ?>
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Nama Pengirim</span>
            <strong>
                <?= htmlspecialchars($pembayaran['nama_pengirim'] ?? '-') ?>
            </strong>
        </div>

        <div class="payment-detail-row">
            <span>Status Pembayaran</span>
            <strong>
                <?= htmlspecialchars($status_pembayaran) ?>
            </strong>
        </div>

        <?php if ($status_pembayaran === 'tidak valid'): ?>

            <div class="tracking-alert">
                Bukti pembayaran kamu ditolak oleh admin.
                Silakan periksa kembali bukti pembayaran dan upload ulang.
            </div>

            <?php if ($boleh_upload_pembayaran): ?>

                <a
                    href="pembayaran.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                    class="btn-primary tracking-reupload js-track-toast-link"
                    data-toast="Membuka halaman upload ulang bukti pembayaran..."
                >
                    Upload Ulang Bukti Pembayaran
                </a>

            <?php else: ?>

                <div class="tracking-alert">
                    Upload ulang pembayaran belum dapat dilakukan karena
                    validasi atau persetujuan biaya pengiriman belum selesai.
                </div>

            <?php endif; ?>

        <?php elseif ($status_pembayaran === 'valid'): ?>

            <div class="tracking-alert">
                Pembayaran kamu sudah dinyatakan valid oleh admin.
                Silakan pantau perkembangan pesanan melalui halaman ini.
            </div>

        <?php else: ?>

            <div class="tracking-alert">
                Bukti pembayaran sudah tercatat dan sedang menunggu
                pemeriksaan admin.
            </div>

        <?php endif; ?>

    <?php else: ?>

        <p>Belum ada pembayaran yang tercatat.</p>

        <?php if ($boleh_upload_pembayaran): ?>

            <div class="tracking-alert">
                Pesanan sudah memenuhi ketentuan pengiriman.
                Kamu dapat melanjutkan ke tahap pembayaran.
            </div>

            <a
                href="pembayaran.php?kode=<?= urlencode($pesanan['kode_pesanan']) ?>"
                class="btn-primary tracking-reupload js-track-toast-link"
                data-toast="Membuka halaman pembayaran..."
            >
                Lanjutkan Pembayaran
            </a>

        <?php else: ?>

            <div class="tracking-alert">
                Pembayaran belum dapat dilakukan.

                <?php if (!$ambil_sendiri && $status_validasi !== 'disetujui'): ?>
                    Alamat dan zona pengiriman masih menunggu validasi admin.
                <?php elseif ($perlu_persetujuan): ?>
                    Silakan setujui biaya pengiriman terlebih dahulu.
                <?php else: ?>
                    Persetujuan biaya pengiriman masih belum selesai.
                <?php endif; ?>
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

                </section>

            <?php else: ?>

                <div class="tracking-not-found">
                    <span>♡</span>
                    <h3>Pesanan Tidak Ditemukan</h3>
                    <p>
                        Kode pesanan
                        <strong><?= htmlspecialchars($cari); ?></strong>
                        tidak ditemukan. Periksa kembali kode yang kamu masukkan.
                    </p>
                </div>

            <?php endif; ?>

        <?php elseif ($cari !== ''): ?>

            <?php if (count($hasil_pesanan) > 0 || count($hasil_custom) > 0): ?>

                <section class="tracking-card">
                    <div class="tracking-top">
                        <div>
                            <span class="tracking-card-label">SEARCH RESULTS</span>
                            <h2>Hasil Pencarian</h2>
                            <p>
                                Nomor WhatsApp:
                                <?= htmlspecialchars($cari); ?>
                            </p>
                        </div>
                    </div>

                    <?php if (count($hasil_pesanan) > 0): ?>

                        <div class="tracking-information">
                            <h3>Pesanan</h3>

                            <ul class="track-list">
                                <?php foreach ($hasil_pesanan as $hasil): ?>
                                    <li>
                                        <span>
                                            <strong>
                                                <?= htmlspecialchars($hasil['kode_pesanan']); ?>
                                            </strong>
                                            <br>
                                            <small>
                                                Status:
                                                <?= htmlspecialchars($hasil['status_pesanan']); ?>
                                            </small>
                                        </span>

                                        <a
                                            href="tracking.php?cari=<?= urlencode($hasil['kode_pesanan']); ?>"
                                            class="tracking-reupload"
                                        >
                                            Lihat Detail
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                    <?php endif; ?>

                    <?php if (count($hasil_custom) > 0): ?>

                        <div class="tracking-information">
                            <h3>Pengajuan Custom Bouquet</h3>

                            <ul class="track-list">
                                <?php foreach ($hasil_custom as $hasil): ?>
                                    <li>
                                        <span>
                                            <strong>
                                                <?= htmlspecialchars($hasil['kode_custom']); ?>
                                            </strong>
                                            <br>
                                            <small>
                                                Status:
                                                <?= htmlspecialchars($hasil['status_custom']); ?>
                                            </small>
                                        </span>

                                        <a
                                            href="status_custom_bouquet.php?kode=<?= urlencode($hasil['kode_custom']); ?>"
                                            class="tracking-reupload"
                                        >
                                            Lihat Status
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                    <?php endif; ?>
                </section>

            <?php else: ?>

                <div class="tracking-not-found">
                    <span>♡</span>
                    <h3>Data Tidak Ditemukan</h3>
                    <p>
                        Tidak ditemukan pesanan atau pengajuan Custom Bouquet
                        dengan nomor WhatsApp
                        <strong><?= htmlspecialchars($cari); ?></strong>.
                        Periksa kembali nomor yang kamu masukkan.
                    </p>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>

<div class="tracking-toast" id="trackingToast" role="status" aria-live="polite">
    <span>♡</span>
    <span id="trackingToastText">Melacak pesanan...</span>
</div>

<script>
(function () {
    const form = document.querySelector('.js-track-form');
    const input = document.getElementById('kode-pesanan');
    const skeleton = document.getElementById('trackingSkeleton');
    const resultWrap = document.getElementById('trackingResultWrap');
    const toast = document.getElementById('trackingToast');
    const toastText = document.getElementById('trackingToastText');

    function showToast(msg) {
        if (!toast || !toastText) return;

        toastText.textContent = msg;
        toast.classList.add('show');

        clearTimeout(showToast._timer);

        showToast._timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    }

    <?php if ($cari !== ''): ?>

        if (skeleton && resultWrap) {
            resultWrap.classList.add('is-loading');
            skeleton.classList.add('is-active');

            setTimeout(() => {
                skeleton.classList.remove('is-active');
                resultWrap.classList.remove('is-loading');

                <?php if ($pesanan || $custom_ditemukan || count($hasil_pesanan) > 0 || count($hasil_custom) > 0): ?>

                    showToast('Data berhasil ditemukan ♡');

                <?php else: ?>

                    showToast('Data belum ditemukan');

                <?php endif; ?>

            }, 450);
        }

    <?php endif; ?>

    if (form) {
        form.addEventListener('submit', function () {
            const val = input ? input.value.trim() : '';

            if (skeleton && resultWrap) {
                resultWrap.classList.add('is-loading');
                skeleton.classList.add('is-active');
            }

            showToast(val ? ('Melacak kode ' + val + '...') : 'Melacak status pesanan...');
        });
    }

    document.querySelectorAll('.js-track-toast-link').forEach((link) => {
        link.addEventListener('click', function () {
            showToast(this.getAttribute('data-toast') || 'Mengalihkan halaman...');
        });
    });
})();
</script>

<?php include __DIR__ . '/../components/footer.php'; ?>