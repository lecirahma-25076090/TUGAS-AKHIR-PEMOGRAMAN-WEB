<?php
require_once __DIR__ . '/../config/koneksi.php';

$total_item_keranjang = 0;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($_SESSION['keranjang']) && is_array($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        if (is_array($item)) {
            $total_item_keranjang += (int) ($item['jumlah'] ?? 1);
        } else {
            $total_item_keranjang += (int) $item;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Pemesanan | Bloomify</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    /* =====================================================
       BLOOMIFY CARA PEMESANAN — SOFT LAVENDER & MULTI-SIDE
       (Selaras dengan Admin • Tanpa mengubah struktur & logika)
    ===================================================== */

    .bl-order-guide {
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
        --tulip-ease: cubic-bezier(0.22, 1, 0.36, 1);
        --tulip-spring: cubic-bezier(0.34, 1.45, 0.64, 1);

        position: relative;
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

    .bl-order-guide *,
    .bl-order-guide *::before,
    .bl-order-guide *::after {
        box-sizing: border-box;
    }

    /* Bunga di Background */
    .bl-floral-bg {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .bl-flower-svg {
        position: absolute;
        color: #6d28d9;
        opacity: 0.14;
        animation: blFlowerSway 7.5s ease-in-out infinite;
    }

    .bl-flower-svg.f1 {
        width: 205px;
        top: 78px;
        left: -28px;
        animation-delay: 0s;
    }

    .bl-flower-svg.f2 {
        width: 245px;
        top: 125px;
        right: -42px;
        animation-delay: -2.1s;
    }

    .bl-flower-svg.f3 {
        width: 180px;
        bottom: 92px;
        left: 6%;
        animation-delay: -4.2s;
    }

    .bl-flower-svg.f4 {
        width: 220px;
        bottom: 66px;
        right: 7%;
        animation-delay: -1.5s;
    }

    /* Navbar */
    .bl-order-guide .navbar {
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
        animation: blFromTop 0.58s var(--tulip-ease) both;
    }

    .bl-order-guide .logo {
        font-family: Georgia, serif;
        font-style: italic;
        font-size: 23px;
        font-weight: 700;
        color: var(--lav-ink);
        letter-spacing: -0.3px;
    }

    .bl-order-guide .logo span {
        color: var(--lav-primary);
    }

    .bl-order-guide .navbar nav {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .bl-order-guide .navbar nav a {
        padding: 8px 13px;
        border-radius: 999px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--lav-body);
        transition: transform 0.24s var(--tulip-spring), background-color 0.2s ease, color 0.2s ease;
    }

    .bl-order-guide .navbar nav a:hover {
        background: rgba(252, 231, 243, 0.95);
        color: var(--lav-rose);
        transform: translate3d(0, -2px, 0);
    }

    .bl-order-guide .navbar nav a.active {
        background: var(--lav-soft-card);
        color: var(--lav-primary);
        border: 1px solid var(--lav-border);
        font-weight: 700;
    }

    .bl-order-guide .btn-cart {
        position: relative;
        overflow: hidden;
        padding: 9px 16px;
        border-radius: 999px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 700;
        color: #ffffff;
        background: var(--lav-btn);
        box-shadow: 0 8px 20px -4px rgba(109, 40, 217, 0.42);
        transition: transform 0.28s var(--tulip-spring), box-shadow 0.25s ease;
    }

    .bl-order-guide .btn-cart:hover {
        transform: translate3d(0, -2px, 0) scale(1.02);
        box-shadow: 0 12px 24px -4px rgba(192, 38, 211, 0.5);
    }

    .bl-order-guide .btn-cart:active {
        transform: translate3d(0, 1px, 0) scale(0.95);
    }

    /* Section Cara Pemesanan */
    .bl-order-guide .cara-pemesanan {
        position: relative;
        z-index: 2;
        max-width: 1120px;
        width: 92%;
        margin: 28px auto 58px;
        flex: 1;
    }

    /* Banner Soft Lavender */
    .bl-order-guide .bl-guide-hero {
        position: relative;
        overflow: hidden;
        padding: 24px 30px !important;
        border-radius: 24px !important;
        background: linear-gradient(145deg, rgba(252, 248, 255, 0.94) 0%, rgba(242, 228, 252, 0.92) 56%, rgba(232, 212, 248, 0.92) 100%) !important;
        border: 1.5px solid var(--lav-border-soft) !important;
        box-shadow: 0 16px 34px rgba(88, 28, 135, 0.14) !important;
        margin-bottom: 26px !important;
        color: var(--lav-ink) !important;
        animation: blFromTop 0.68s var(--tulip-ease) both;
    }

    .bl-order-guide .bl-guide-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #6d28d9, #c026d3, #be185d);
    }

    .bl-guide-toprow {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 4px;
    }

    .bl-order-guide .bl-guide-hero .subtitle {
        margin: 0 !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        letter-spacing: 0.18em !important;
        color: var(--lav-primary) !important;
        animation: blFromLeft 0.62s var(--tulip-ease) 0.08s both;
    }

    .bl-guide-flourish {
        font-family: Georgia, serif;
        font-size: 14px;
        letter-spacing: 4px;
        color: var(--lav-rose);
        animation: blFromRight 0.62s var(--tulip-ease) 0.1s both;
    }

    .bl-order-guide .bl-guide-hero h2 {
        margin: 0 0 5px !important;
        font-family: Georgia, serif !important;
        font-size: 29px !important;
        font-weight: 600 !important;
        color: var(--lav-ink) !important;
        animation: blFromLeft 0.68s var(--tulip-ease) 0.14s both;
    }

    .bl-order-guide .bl-guide-hero > p:last-child {
        margin: 0 !important;
        font-size: 13px !important;
        color: var(--lav-body) !important;
        font-weight: 500;
        animation: blFromBottom 0.68s var(--tulip-ease) 0.2s both;
    }

    /* Skeleton Screen */
    .bl-steps-skel {
        display: none;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px 36px;
    }

    .bl-steps-skel.is-active {
        display: grid;
    }

    .bl-steps-main.is-loading {
        display: none;
    }

    .bl-skel-rect {
        min-height: 152px;
        padding: 24px 26px;
        border-radius: 24px;
        background: rgba(251, 246, 255, 0.72);
        border: 1.5px solid var(--lav-border-soft);
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .bl-skel-badge {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        flex-shrink: 0;
        background: linear-gradient(90deg, rgba(243, 232, 255, 0.75) 0%, rgba(216, 180, 254, 0.55) 48%, rgba(243, 232, 255, 0.75) 100%);
        background-size: 220% 100%;
        animation: blShimmer 1.35s ease-in-out infinite;
    }

    .bl-skel-lines {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .bl-shimmer {
        height: 14px;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(243, 232, 255, 0.75) 0%, rgba(216, 180, 254, 0.55) 48%, rgba(243, 232, 255, 0.75) 100%);
        background-size: 220% 100%;
        animation: blShimmer 1.35s ease-in-out infinite;
    }

    .bl-shimmer.t { width: 46%; height: 20px; }
    .bl-shimmer.b { width: 86%; }

    /* Grid Langkah Multi-Side Motion 1 - 4 */
    .bl-order-guide .steps {
        position: relative;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px 36px;
    }

    .bl-order-guide .step {
        position: relative;
        overflow: hidden;
        min-height: 152px;
        padding: 22px 26px;
        border-radius: 24px;
        background: var(--lav-card);
        border: 1.5px solid var(--lav-border-soft);
        box-shadow: 0 14px 30px rgba(88, 28, 135, 0.12);
        display: flex;
        align-items: center;
        gap: 18px;
        cursor: pointer;
        transition: transform 0.3s var(--tulip-spring), border-color 0.25s ease, box-shadow 0.3s ease;
    }

    .bl-order-guide .step:nth-child(1) {
        animation: blFromLeft 0.65s var(--tulip-ease) 0.1s both;
    }

    .bl-order-guide .step:nth-child(2) {
        animation: blFromRight 0.65s var(--tulip-ease) 0.16s both;
    }

    .bl-order-guide .step:nth-child(3) {
        animation: blFromLeft 0.68s var(--tulip-ease) 0.22s both;
    }

    .bl-order-guide .step:nth-child(4) {
        animation: blFromRight 0.68s var(--tulip-ease) 0.28s both;
    }

    /* Kilau pantulan diagonal (glossy sheen) */
    .bl-order-guide .step::before {
        content: "";
        position: absolute;
        top: -35%;
        left: -65%;
        width: 52%;
        height: 170%;
        background: linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.6) 50%,
            rgba(255, 255, 255, 0) 100%
        );
        transform: rotate(22deg);
        transition: left 0.65s var(--tulip-ease);
        pointer-events: none;
        z-index: 1;
    }

    .bl-order-guide .step:hover::before {
        left: 125%;
    }

    /* Penghubung halus antar kartu */
    .bl-order-guide .step:nth-child(1)::after,
    .bl-order-guide .step:nth-child(3)::after {
        content: "· ✿ ·";
        position: absolute;
        right: -28px;
        top: 50%;
        transform: translate3d(0, -50%, 0);
        z-index: 3;
        font-family: Georgia, serif;
        font-size: 11px;
        font-weight: 700;
        color: var(--lav-primary);
        opacity: 0.85;
        pointer-events: none;
    }

    .bl-order-guide .step:nth-child(2)::after {
        content: "⋮\A✿\A⋮";
        white-space: pre;
        position: absolute;
        left: 50%;
        bottom: -22px;
        transform: translate3d(-50%, 0, 0);
        z-index: 3;
        font-family: Georgia, serif;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        color: var(--lav-primary);
        opacity: 0.85;
        pointer-events: none;
    }

    .bl-order-guide .step:hover {
        transform: translate3d(0, -5px, 0);
        border-color: var(--lav-primary);
        box-shadow: 0 20px 38px rgba(109, 40, 217, 0.2);
    }

    .bl-order-guide .step:active {
        transform: translate3d(0, 1px, 0) scale(0.97);
    }

    .bl-order-guide .step.is-active {
        border-color: var(--lav-primary);
        background: linear-gradient(145deg, rgba(252, 245, 255, 0.98) 0%, rgba(239, 222, 252, 0.96) 100%);
        box-shadow: 0 20px 38px rgba(109, 40, 217, 0.22);
    }

    .bl-rect-num {
        position: relative;
        z-index: 2;
        width: 48px;
        height: 48px;
        border-radius: 16px;
        flex-shrink: 0;
        background: var(--lav-soft-card);
        border: 1.5px solid var(--lav-border);
        box-shadow: 0 8px 16px rgba(88, 28, 135, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 700;
        color: var(--lav-primary);
        transition: transform 0.28s var(--tulip-spring), background 0.25s ease, color 0.25s ease;
    }

    .bl-order-guide .step:hover .bl-rect-num {
        transform: scale(1.08);
    }

    .bl-order-guide .step.is-active .bl-rect-num {
        background: var(--lav-btn);
        border-color: transparent;
        color: #ffffff;
    }

    .bl-rect-body {
        position: relative;
        z-index: 2;
        flex: 1;
        min-width: 0;
    }

    .bl-rect-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 5px;
    }

    .bl-order-guide .step h3 {
        margin: 0;
        font-family: Georgia, serif;
        font-size: 18px;
        font-weight: 600;
        color: var(--lav-ink);
    }

    .bl-rect-petal {
        font-family: Georgia, serif;
        font-size: 13px;
        color: var(--lav-rose);
        transition: transform 0.28s var(--tulip-spring);
    }

    .bl-order-guide .step:hover .bl-rect-petal,
    .bl-order-guide .step.is-active .bl-rect-petal {
        transform: rotate(22deg) scale(1.16);
    }

    .bl-order-guide .step p {
        margin: 0;
        font-size: 12.8px;
        line-height: 1.6;
        color: var(--lav-body);
        font-weight: 500;
    }

    /* Footer */
    .bl-order-guide > footer {
        position: relative;
        z-index: 2;
        padding: 20px 5.5%;
        text-align: center;
        font-size: 12.5px;
        font-weight: 600;
        color: #ffffff;
        background: rgba(54, 24, 99, 0.72);
        border-top: 1px solid var(--lav-border-soft);
        animation: blFromBottom 0.62s var(--tulip-ease) both;
    }

    .bl-order-guide > footer p {
        margin: 0;
    }

    /* Visual Feedback Toast */
    .bl-toast {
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
        transition: opacity 0.26s var(--tulip-ease), transform 0.26s var(--tulip-ease);
    }

    .bl-toast.show {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }

    @keyframes blFromTop {
        from { opacity: 0; transform: translate3d(0, -24px, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blFromBottom {
        from { opacity: 0; transform: translate3d(0, 24px, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blFromLeft {
        from { opacity: 0; transform: translate3d(-32px, 0, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blFromRight {
        from { opacity: 0; transform: translate3d(32px, 0, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes blFlowerSway {
        0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
        50% { transform: translate3d(0, -7px, 0) rotate(4deg); }
    }

    @keyframes blShimmer {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .bl-order-guide,
        .bl-order-guide *,
        .bl-order-guide *::before,
        .bl-order-guide *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 820px) {
        .bl-order-guide .steps,
        .bl-steps-skel {
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .bl-order-guide .step:nth-child(n)::after {
            display: none;
        }

        .bl-order-guide .step {
            padding: 18px 20px;
            gap: 14px;
        }

        .bl-order-guide .navbar {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    </style>
</head>
<body class="bl-order-guide">

    <!-- ORNAMEN BUNGA HALUS DI BACKGROUND -->
    <div class="bl-floral-bg" aria-hidden="true">
        <svg class="bl-flower-svg f1" viewBox="0 0 120 120" fill="none">
            <ellipse cx="60" cy="30" rx="16" ry="24" fill="currentColor"/>
            <ellipse cx="60" cy="90" rx="16" ry="24" fill="currentColor"/>
            <ellipse cx="30" cy="60" rx="24" ry="16" fill="currentColor"/>
            <ellipse cx="90" cy="60" rx="24" ry="16" fill="currentColor"/>
            <circle cx="60" cy="60" r="11" fill="#190830"/>
        </svg>
        <svg class="bl-flower-svg f2" viewBox="0 0 120 120" fill="none">
            <path d="M60 18C72 34 76 54 60 72C44 54 48 34 60 18Z" fill="currentColor"/>
            <path d="M36 32C52 40 62 56 56 76C38 70 30 50 36 32Z" fill="currentColor"/>
            <path d="M84 32C68 40 58 56 64 76C82 70 90 50 84 32Z" fill="currentColor"/>
            <path d="M60 72V106" stroke="#190830" stroke-width="3.5" stroke-linecap="round"/>
        </svg>
        <svg class="bl-flower-svg f3" viewBox="0 0 120 120" fill="none">
            <circle cx="60" cy="34" r="16" fill="currentColor"/>
            <circle cx="85" cy="52" r="16" fill="currentColor"/>
            <circle cx="75" cy="82" r="16" fill="currentColor"/>
            <circle cx="45" cy="82" r="16" fill="currentColor"/>
            <circle cx="35" cy="52" r="16" fill="currentColor"/>
            <circle cx="60" cy="60" r="10" fill="#190830"/>
        </svg>
        <svg class="bl-flower-svg f4" viewBox="0 0 120 120" fill="none">
            <path d="M60 20C71 36 74 55 60 72C46 55 49 36 60 20Z" fill="currentColor"/>
            <path d="M38 35C53 42 61 57 56 75C39 69 32 51 38 35Z" fill="currentColor"/>
            <path d="M82 35C67 42 59 57 64 75C81 69 88 51 82 35Z" fill="currentColor"/>
            <path d="M60 72V105" stroke="#190830" stroke-width="3.5" stroke-linecap="round"/>
        </svg>
    </div>

    <header class="navbar">
        <div class="logo">Bloomify<span>.</span></div>

        <nav>
            <a href="../index.php" class="js-nav-tip" data-msg="Membuka Beranda...">Beranda</a>
            <a href="katalog.php" class="js-nav-tip" data-msg="Membuka Katalog...">Katalog</a>
            <a href="cara_pemesanan.php" class="active">Cara Pemesanan</a>
            <a href="tentang_kami.php" class="js-nav-tip" data-msg="Membuka Tentang Kami...">Tentang Kami</a>
        </nav>

        <a href="keranjang.php" class="btn-cart js-nav-tip" data-msg="Membuka Keranjang...">
            Keranjang<?= $total_item_keranjang > 0 ? ' (' . $total_item_keranjang . ')' : '' ?>
        </a>
    </header>

    <section class="cara-pemesanan" id="cara-pemesanan">
        <div class="bl-guide-hero">
            <div class="bl-guide-toprow">
                <p class="subtitle">HOW TO ORDER</p>
                <span class="bl-guide-flourish">✿ ❀</span>
            </div>
            <h2>Cara Pemesanan</h2>
            <p>Ikuti langkah mudah berikut untuk memesan buket favoritmu di Bloomify.</p>
        </div>

        <!-- SKELETON SCREEN -->
        <div class="bl-steps-skel is-active" id="blStepsSkel" aria-hidden="true">
            <div class="bl-skel-rect">
                <div class="bl-skel-badge"></div>
                <div class="bl-skel-lines">
                    <div class="bl-shimmer t"></div>
                    <div class="bl-shimmer b"></div>
                </div>
            </div>
            <div class="bl-skel-rect">
                <div class="bl-skel-badge"></div>
                <div class="bl-skel-lines">
                    <div class="bl-shimmer t"></div>
                    <div class="bl-shimmer b"></div>
                </div>
            </div>
            <div class="bl-skel-rect">
                <div class="bl-skel-badge"></div>
                <div class="bl-skel-lines">
                    <div class="bl-shimmer t"></div>
                    <div class="bl-shimmer b"></div>
                </div>
            </div>
            <div class="bl-skel-rect">
                <div class="bl-skel-badge"></div>
                <div class="bl-skel-lines">
                    <div class="bl-shimmer t"></div>
                    <div class="bl-shimmer b"></div>
                </div>
            </div>
        </div>

        <div class="bl-steps-main is-loading" id="blStepsMain">
            <div class="steps">
                <div class="step" data-step="Pilih Buket">
                    <span class="bl-rect-num">1</span>
                    <div class="bl-rect-body">
                        <div class="bl-rect-head">
                            <h3>Pilih Buket</h3>
                            <span class="bl-rect-petal" aria-hidden="true">✿</span>
                        </div>
                        <p>Buka halaman katalog dan pilih buket sesuai keinginanmu.</p>
                    </div>
                </div>

                <div class="step" data-step="Masukkan Keranjang">
                    <span class="bl-rect-num">2</span>
                    <div class="bl-rect-body">
                        <div class="bl-rect-head">
                            <h3>Masukkan Keranjang</h3>
                            <span class="bl-rect-petal" aria-hidden="true">❀</span>
                        </div>
                        <p>Masukkan buket pilihan ke keranjang untuk melanjutkan pemesanan.</p>
                    </div>
                </div>

                <div class="step" data-step="Checkout">
                    <span class="bl-rect-num">3</span>
                    <div class="bl-rect-body">
                        <div class="bl-rect-head">
                            <h3>Checkout</h3>
                            <span class="bl-rect-petal" aria-hidden="true">✿</span>
                        </div>
                        <p>Lengkapi data diri dan alamat pengiriman pada halaman checkout.</p>
                    </div>
                </div>

                <div class="step" data-step="Lakukan Pembayaran">
                    <span class="bl-rect-num">4</span>
                    <div class="bl-rect-body">
                        <div class="bl-rect-head">
                            <h3>Lakukan Pembayaran</h3>
                            <span class="bl-rect-petal" aria-hidden="true">❀</span>
                        </div>
                        <p>Lakukan pembayaran sesuai petunjuk dan tunggu pesanan diproses.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> Bloomify. Buket untuk setiap momen.</p>
    </footer>

    <div class="bl-toast" id="blToast" role="status" aria-live="polite"></div>

    <script>
    (function () {
        const skel = document.getElementById('blStepsSkel');
        const main = document.getElementById('blStepsMain');
        const toast = document.getElementById('blToast');
        const stepCards = Array.from(document.querySelectorAll('.step'));

        function showToast(msg) {
            if (!toast) return;
            toast.textContent = msg + ' ♡';
            toast.classList.add('show');
            clearTimeout(showToast._t);
            showToast._t = setTimeout(() => toast.classList.remove('show'), 2000);
        }

        requestAnimationFrame(() => {
            setTimeout(() => {
                if (skel && main) {
                    skel.classList.remove('is-active');
                    main.classList.remove('is-loading');
                }
            }, 170);
        });

        stepCards.forEach((card) => {
            card.addEventListener('click', function () {
                const isSelected = this.classList.toggle('is-active');
                const label = this.getAttribute('data-step') || 'Langkah';
                showToast(isSelected ? label : label + ' nonaktif');
            });
        });

        document.querySelectorAll('.js-nav-tip').forEach((link) => {
            link.addEventListener('click', function () {
                showToast(this.getAttribute('data-msg') || 'Membuka halaman...');
            });
        });
    })();
    </script>

</body>
</html>