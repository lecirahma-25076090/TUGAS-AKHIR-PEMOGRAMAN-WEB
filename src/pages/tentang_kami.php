
<?php
require_once __DIR__ . '/../config/koneksi.php';

// Nomor WhatsApp dummy untuk pengujian
$nomor_admin = '6281234567890';

// Pesan otomatis ketika pelanggan menghubungi admin
$pesan_wa = 'Halo Admin Bloomify, saya ingin bertanya mengenai pemesanan buket.';

// Membuat tautan WhatsApp
$link_wa = 'https://wa.me/' . $nomor_admin . '?text=' . urlencode($pesan_wa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | Bloomify</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    /* =====================================================
       BLOOMIFY TENTANG KAMI — SOFT LAVENDER & MULTI-SIDE
       (Selaras dengan Admin • Tanpa mengubah struktur & logika)
    ===================================================== */

    .bl-about-page {
        --lav-bg: #d8c3f8;
        --lav-bg-grad: linear-gradient(135deg, #cbb2f5 0%, #e2d1fc 52%, #f5d9ec 100%);
        --lav-banner-grad: linear-gradient(145deg, rgba(252, 248, 255, 0.95) 0%, rgba(242, 228, 252, 0.92) 56%, rgba(232, 212, 248, 0.92) 100%);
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

        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: var(--lav-bg);
        background-image:
            radial-gradient(circle at 82% 85%, rgba(255, 228, 242, 0.85) 0%, transparent 45%),
            radial-gradient(circle at 18% 15%, rgba(167, 139, 250, 0.55) 0%, transparent 50%),
            var(--lav-bg-grad);
        font-family: 'Plus Jakarta Sans', 'Poppins', 'Segoe UI', system-ui, sans-serif;
        color: var(--lav-ink);
        overflow-x: clip;
    }

    .bl-about-page *,
    .bl-about-page *::before,
    .bl-about-page *::after {
        box-sizing: border-box;
    }

    /* Navbar */
    .bl-about-page .navbar {
        position: sticky;
        top: 0;
        z-index: 20;
        max-width: 1180px;
        width: 92%;
        margin: 18px auto 0;
        padding: 12px 22px;
        border-radius: 16px;
        background: rgba(251, 246, 255, 0.92);
        backdrop-filter: blur(12px);
        border: 1.5px solid var(--lav-border-soft);
        box-shadow: 0 12px 28px rgba(88, 28, 135, 0.14);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        animation: blAboutFromTop 0.62s var(--lav-ease) both;
    }

    .bl-about-page .logo {
        font-family: Georgia, serif;
        font-style: italic;
        font-size: 23px;
        font-weight: 700;
        color: var(--lav-ink);
        letter-spacing: -0.3px;
    }

    .bl-about-page .logo span {
        color: var(--lav-primary);
    }

    .bl-about-page .navbar nav {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .bl-about-page .navbar nav a {
        padding: 8px 13px;
        border-radius: 999px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--lav-body);
        transition: transform 0.24s var(--lav-spring), background-color 0.2s ease, color 0.2s ease;
    }

    .bl-about-page .navbar nav a:hover {
        background: rgba(252, 231, 243, 0.95);
        color: var(--lav-rose);
        transform: translate3d(0, -2px, 0);
    }

    .bl-about-page .navbar nav a.active {
        background: var(--lav-soft-card);
        color: var(--lav-primary);
        border: 1px solid var(--lav-border);
        font-weight: 700;
    }

    .bl-about-page .btn-cart {
        padding: 9px 16px;
        border-radius: 999px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 700;
        color: #ffffff;
        background: var(--lav-btn);
        box-shadow: 0 8px 20px -4px rgba(109, 40, 217, 0.42);
        transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease;
    }

    .bl-about-page .btn-cart:hover {
        transform: translate3d(0, -2px, 0) scale(1.02);
        box-shadow: 0 12px 24px -4px rgba(192, 38, 211, 0.5);
    }

    .bl-about-page .btn-cart:active {
        transform: translate3d(0, 1px, 0) scale(0.95);
    }

    /* Section Tentang Kami */
    .bl-about-page .tentang-kami {
        position: relative;
        overflow: hidden;
        max-width: 1040px;
        width: 92%;
        margin: 30px auto 64px;
        padding: 34px 38px 38px;
        border-radius: 28px;
        background: var(--lav-card);
        border: 1.5px solid var(--lav-border-soft);
        box-shadow: 0 18px 38px rgba(88, 28, 135, 0.14);
        flex: 1;
        align-self: center;
        animation: blAboutFromBottom 0.68s var(--lav-ease) 0.06s both;
    }

    .bl-about-page .tentang-kami::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
    }

    .bl-about-hero-box {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        margin-bottom: 22px;
        border-radius: 22px;
        background: var(--lav-banner-grad);
        border: 1.5px solid var(--lav-border);
        box-shadow: 0 10px 24px rgba(88, 28, 135, 0.08);
        animation: blAboutFromTop 0.65s var(--lav-ease) 0.1s both;
    }

    .bl-about-hero-art {
        position: absolute;
        right: 26px;
        top: 50%;
        transform: translate3d(0, -50%, 0);
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.72);
        border: 1.5px solid var(--lav-border);
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        animation: blAboutArtFromRight 0.75s var(--lav-spring) 0.14s both, blAboutFloat 4s ease-in-out 0.9s infinite;
    }

    .bl-about-hero-art .art-flower {
        font-family: Georgia, serif;
        font-size: 74px;
        line-height: 1;
        color: rgba(109, 40, 217, 0.24);
    }

    .bl-about-hero-art .art-heart {
        position: absolute;
        font-family: Georgia, serif;
        font-size: 24px;
        color: var(--lav-rose);
    }

    .bl-about-page .tentang-kami .subtitle {
        position: relative;
        z-index: 1;
        display: inline-block;
        padding: 6px 14px;
        margin: 0 0 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.88);
        border: 1.5px solid var(--lav-border);
        color: var(--lav-primary);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
        animation: blAboutFromLeft 0.62s var(--lav-ease) 0.14s both;
    }

    .bl-about-page .tentang-kami h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        font-family: Georgia, serif;
        font-size: clamp(28px, 3.8vw, 38px);
        font-weight: 700;
        line-height: 1.2;
        color: var(--lav-ink);
        animation: blAboutFromLeft 0.66s var(--lav-ease) 0.18s both;
    }

    .bl-about-tagline {
        position: relative;
        z-index: 1;
        margin: 0;
        max-width: 660px;
        font-size: 13.5px;
        line-height: 1.65;
        color: var(--lav-body);
        font-weight: 600;
        animation: blAboutFromBottom 0.66s var(--lav-ease) 0.2s both;
    }

    .bl-about-story-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .bl-about-page .tentang-kami p:nth-of-type(2) {
        margin: 0;
        padding: 20px 22px;
        border-radius: 20px;
        background: var(--lav-soft-card);
        border: 1.5px solid var(--lav-border);
        font-size: 13.5px;
        line-height: 1.78;
        color: var(--lav-body);
        font-weight: 500;
        animation: blAboutFromLeft 0.68s var(--lav-ease) 0.22s both;
    }

    .bl-about-page .tentang-kami p:nth-of-type(3) {
        margin: 0;
        padding: 20px 22px;
        border-radius: 20px;
        background: var(--lav-soft-card);
        border: 1.5px solid var(--lav-border);
        font-size: 13.5px;
        line-height: 1.78;
        color: var(--lav-body);
        font-weight: 500;
        animation: blAboutFromRight 0.68s var(--lav-ease) 0.26s both;
    }

    /* Kartu Sorotan Koleksi & Nilai Bloomify */
    .bl-about-pillars {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .bl-pillar-card {
        padding: 18px 20px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.86);
        border: 1.5px solid var(--lav-border);
        box-shadow: 0 10px 22px rgba(88, 28, 135, 0.08);
        transition: transform 0.28s var(--lav-spring), border-color 0.22s ease, box-shadow 0.26s ease;
    }

    .bl-pillar-card:nth-child(1) {
        animation: blAboutFromLeft 0.65s var(--lav-ease) 0.24s both;
    }

    .bl-pillar-card:nth-child(2) {
        animation: blAboutFromBottom 0.65s var(--lav-ease) 0.28s both;
    }

    .bl-pillar-card:nth-child(3) {
        animation: blAboutFromRight 0.65s var(--lav-ease) 0.32s both;
    }

    .bl-pillar-card:hover {
        transform: translate3d(0, -4px, 0);
        border-color: var(--lav-primary);
        box-shadow: 0 16px 30px rgba(109, 40, 217, 0.16);
    }

    .bl-pillar-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        margin-bottom: 10px;
        border-radius: 12px;
        background: var(--lav-soft-card);
        border: 1px solid var(--lav-border);
        color: var(--lav-rose);
        font-family: Georgia, serif;
        font-size: 16px;
        font-weight: 700;
    }

    .bl-pillar-card h3 {
        margin: 0 0 6px;
        font-family: Georgia, serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--lav-ink);
    }

    .bl-pillar-card span {
        display: block;
        font-size: 12.5px;
        line-height: 1.65;
        color: var(--lav-body);
        font-weight: 500;
    }

    /* Ajakan CTA di bagian bawah kartu */
    .bl-about-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 22px;
        border-radius: 20px;
        background: var(--lav-banner-grad);
        border: 1.5px solid var(--lav-border);
        animation: blAboutFromBottom 0.68s var(--lav-ease) 0.32s both;
    }

    .bl-about-cta-text strong {
        display: block;
        font-family: Georgia, serif;
        font-size: 15.5px;
        color: var(--lav-ink);
        margin-bottom: 3px;
    }

    .bl-about-cta-text small {
        font-size: 12.5px;
        color: var(--lav-body);
        font-weight: 500;
    }

    .bl-about-cta-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bl-about-btn-main {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0 20px;
        border-radius: 999px;
        background: var(--lav-btn);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 20px -4px rgba(109, 40, 217, 0.42);
        transition: transform 0.28s var(--lav-spring), box-shadow 0.25s ease;
    }

    .bl-about-btn-main:hover {
        transform: translate3d(0, -2px, 0) scale(1.02);
        box-shadow: 0 12px 24px -4px rgba(192, 38, 211, 0.5);
    }

    .bl-about-btn-sec {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0 18px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.88);
        border: 1.5px solid var(--lav-border);
        color: var(--lav-ink);
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.26s var(--lav-spring), background-color 0.22s ease, border-color 0.22s ease;
    }

    .bl-about-btn-sec:hover {
        background: var(--lav-soft-card);
        border-color: var(--lav-primary);
        color: var(--lav-primary);
        transform: translate3d(0, -2px, 0);
    }

    /* Footer */
    .bl-about-page > footer {
        padding: 20px 5.5%;
        text-align: center;
        font-size: 12.5px;
        font-weight: 600;
        color: #ffffff;
        background: rgba(54, 24, 99, 0.72);
        border-top: 1px solid var(--lav-border-soft);
        animation: blAboutFromBottom 0.62s var(--lav-ease) both;
    }

    .bl-about-page > footer p {
        margin: 0;
    }

    /* Visual Feedback Toast */
    .bl-about-toast {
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
        transition: opacity 0.26s var(--lav-ease), transform 0.26s var(--lav-ease);
    }

    .bl-about-toast.show {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }

    @keyframes blAboutFromTop {
        from { opacity: 0; transform: translate3d(0, -24px, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blAboutFromBottom {
        from { opacity: 0; transform: translate3d(0, 24px, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blAboutFromLeft {
        from { opacity: 0; transform: translate3d(-32px, 0, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blAboutFromRight {
        from { opacity: 0; transform: translate3d(32px, 0, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blAboutArtFromRight {
        from { opacity: 0; transform: translate3d(36px, -50%, 0); }
        to { opacity: 1; transform: translate3d(0, -50%, 0); }
    }

    @keyframes blAboutFloat {
        0%, 100% { transform: translate3d(0, -50%, 0); }
        50% { transform: translate3d(0, calc(-50% - 6px), 0); }
    }

    @media (prefers-reduced-motion: reduce) {
        .bl-about-page,
        .bl-about-page *,
        .bl-about-page *::before,
        .bl-about-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 820px) {
        .bl-about-page .tentang-kami {
            margin: 22px auto 48px;
            padding: 24px 20px;
            border-radius: 20px;
        }

        .bl-about-story-grid,
        .bl-about-pillars {
            grid-template-columns: minmax(0, 1fr);
        }

        .bl-about-hero-art {
            display: none;
        }

        .bl-about-page .navbar {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    </style>
</head>
<body class="bl-about-page">

<header class="navbar">
    <div class="logo">Bloomify<span>.</span></div>

    <nav>
        <a href="../index.php" class="js-about-tip" data-msg="Membuka Beranda...">Beranda</a>
        <a href="katalog.php" class="js-about-tip" data-msg="Membuka Katalog...">Katalog</a>
        <a href="cara_pemesanan.php" class="js-about-tip" data-msg="Membuka Cara Pemesanan...">Cara Pemesanan</a>
        <a href="tentang_kami.php" class="active">Tentang Kami</a>
    </nav>

    <a href="keranjang.php" class="btn-cart js-about-tip" data-msg="Membuka Keranjang...">Keranjang</a>
</header>

<section class="tentang-kami" id="tentang-kami">
    <div class="bl-about-hero-box">
        <p class="subtitle">ABOUT BLOOMIFY</p>
        <h2>Tentang Kami</h2>
        <p class="bl-about-tagline">Merangkai cerita hangat lewat setiap kelopak, hadiah kecil, dan kejutan penuh makna.</p>
        <div class="bl-about-hero-art" aria-hidden="true">
            <span class="art-flower">❀</span>
            <span class="art-heart">♡</span>
        </div>
    </div>

    <div class="bl-about-story-grid">
        <p>
            Bloomify merupakan website pemesanan buket yang menyediakan
            berbagai pilihan buket untuk menemani momen spesial.
            Kami menyediakan buket bunga, buket hadiah, dan buket custom
            yang dapat disesuaikan dengan keinginan pelanggan.
        </p>

        <p>
            Melalui Bloomify, pelanggan dapat melihat koleksi buket,
            memilih produk, melakukan pemesanan, dan menikmati
            kemudahan berbelanja secara online.
        </p>
    </div>

    <div class="bl-about-pillars">
        <div class="bl-pillar-card">
            <div class="bl-pillar-badge">✿</div>
            <h3>Buket Bunga & Hadiah</h3>
            <span>Pilihan buket cantik untuk wisuda, ulang tahun, anniversary, hingga ucapan terima kasih.</span>
        </div>

        <div class="bl-pillar-card">
            <div class="bl-pillar-badge">♡</div>
            <h3>Sentuhan Custom</h3>
            <span>Dapat disesuaikan dengan nuansa, pilihan isian, dan kartu ucapan spesial untuk penerima.</span>
        </div>

        <div class="bl-pillar-card">
            <div class="bl-pillar-badge">❀</div>
            <h3>Pemesanan Praktis</h3>
            <span>Pilih buket, atur jadwal kirim, unggah bukti bayar, dan pantau status pesanan dengan mudah.</span>
        </div>
    </div>

    <div class="bl-about-cta">
        <div class="bl-about-cta-text">
            <strong>Siap memilih buket untuk momen spesialmu?</strong>
            <small>Jelajahi koleksi terbaru atau ikuti langkah pemesanan yang praktis.</small>
        </div>
        <div class="bl-about-cta-actions">
            <a href="katalog.php" class="bl-about-btn-main js-about-tip" data-msg="Membuka Katalog...">Lihat Katalog</a>
            <a href="cara_pemesanan.php" class="bl-about-btn-sec js-about-tip" data-msg="Membuka Cara Pemesanan...">Cara Pemesanan</a>

            <!-- Tombol WhatsApp Admin -->
            <a href="<?= htmlspecialchars($link_wa, ENT_QUOTES, 'UTF-8'); ?>"
               target="_blank"
               rel="noopener noreferrer"
               class="bl-about-btn-sec">
                Hubungi Admin via WhatsApp
            </a>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 Bloomify. Buket untuk setiap momen.</p>
</footer>

<div class="bl-about-toast" id="blAboutToast" role="status" aria-live="polite"></div>

<script>
(function () {
    const toast = document.getElementById('blAboutToast');

    function showAboutToast(msg) {
        if (!toast) return;
        toast.textContent = msg + ' ♡';
        toast.classList.add('show');
        clearTimeout(showAboutToast._t);
        showAboutToast._t = setTimeout(() => toast.classList.remove('show'), 2000);
    }

    document.querySelectorAll('.js-about-tip').forEach((link) => {
        link.addEventListener('click', function () {
            showAboutToast(this.getAttribute('data-msg') || 'Membuka halaman...');
        });
    });
})();
</script>

</body>
</html>
