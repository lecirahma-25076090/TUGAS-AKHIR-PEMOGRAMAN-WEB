<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url = $is_pages ? '../' : './';

$current_script = basename($_SERVER['PHP_SELF']);
$total_item_keranjang = 0;

if (isset($_SESSION['keranjang']) && is_array($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item_keranjang) {
        if (is_array($item_keranjang)) {
            $total_item_keranjang += (int) ($item_keranjang['jumlah'] ?? 1);
        } else {
            $total_item_keranjang += (int) $item_keranjang;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BloomCraft - Toko Buket & Hadiah</title>

    <!-- CSS UTAMA UNTUK SEMUA HALAMAN -->
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    /* =====================================================
       BLOOMCRAFT NAVBAR — TULIP SOFT LILAC & VIOLET PALETTE
       MICRO ANIMATION • SKELETON SCREEN • VISUAL FEEDBACK
    ===================================================== */

    .bc-navbar.navbar {
        --tulip-bg-start: #f5eef9;
        --tulip-bg-end: #eadff2;
        --tulip-border: #cbb3e2;
        --tulip-ink: #48285c;
        --tulip-muted: #68467d;
        --tulip-accent: #8659ad;
        --tulip-pill: rgba(255, 255, 255, 0.78);
        --tulip-btn: linear-gradient(135deg, #764c9c 0%, #9c72c2 100%);
        --tulip-ease: cubic-bezier(0.22, 1, 0.36, 1);

        position: sticky;
        top: 0;
        z-index: 900;
        width: 100%;
        background: linear-gradient(110deg, var(--tulip-bg-start) 0%, #efe4f7 55%, var(--tulip-bg-end) 100%);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid var(--tulip-border);
        box-shadow: 0 6px 20px rgba(72, 40, 92, 0.08);
        font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
        color: var(--tulip-ink);
        animation: bcNavSlideDown 0.45s var(--tulip-ease) both;
    }

    .bc-navbar.navbar *,
    .bc-navbar.navbar *::before,
    .bc-navbar.navbar *::after {
        box-sizing: border-box;
    }

    .bc-navbar .nav-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 12px 5.5%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    /* Skeleton Screen Navbar */
    .bc-nav-skeleton {
        display: none;
        width: 100%;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .bc-nav-skeleton.is-active {
        display: flex;
    }

    .bc-nav-main.is-loading {
        display: none;
    }

    .bc-nav-shimmer {
        height: 16px;
        border-radius: 999px;
        background: linear-gradient(
            90deg,
            #f3eaf9 0%,
            #dcc8ed 45%,
            #f3eaf9 100%
        );
        background-size: 220% 100%;
        animation: bcNavShimmer 1.3s ease-in-out infinite;
    }

    .bc-nav-skel-logo {
        width: 150px;
        height: 30px;
    }

    .bc-nav-skel-links {
        display: flex;
        gap: 10px;
    }

    .bc-nav-skel-pill {
        width: 84px;
        height: 28px;
    }

    /* Logo */
    .bc-navbar .logo {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: var(--tulip-ink);
        transition: transform 0.24s var(--tulip-ease);
    }

    .bc-navbar .logo:hover {
        transform: translateY(-1px);
    }

    .bc-navbar .logo:active {
        transform: scale(0.97);
    }

    .bc-navbar .logo i {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        background: var(--tulip-pill);
        border: 1px solid var(--tulip-border);
        color: var(--tulip-accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: transform 0.3s var(--tulip-ease), background-color 0.25s ease, color 0.25s ease;
    }

    .bc-navbar .logo:hover i {
        transform: rotate(16deg) scale(1.06);
        background: #e7d8f3;
        color: var(--tulip-ink);
    }

    .bc-navbar .logo span {
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 600;
        color: var(--tulip-ink);
        letter-spacing: -0.3px;
    }

    .bc-navbar .logo small {
        padding: 3px 8px;
        border-radius: 999px;
        background: var(--tulip-pill);
        border: 1px solid var(--tulip-border);
        color: var(--tulip-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    /* Menu Navigasi */
    .bc-navbar .nav-links {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bc-navbar .nav-links li a {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 999px;
        color: var(--tulip-muted);
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.22s var(--tulip-ease), color 0.2s ease, background-color 0.22s ease, box-shadow 0.22s ease;
    }

    .bc-navbar .nav-links li a:hover {
        color: var(--tulip-ink);
        background: rgba(255, 255, 255, 0.72);
        transform: translateY(-1px);
    }

    .bc-navbar .nav-links li a:active {
        transform: scale(0.96);
    }

    .bc-navbar .nav-links li a.is-current {
        color: var(--tulip-ink);
        background: #ffffff;
        border: 1px solid var(--tulip-border);
        font-weight: 600;
    }

    /* Keranjang & Badge */
    .bc-navbar .nav-links li a.cart-link .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: var(--tulip-btn);
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(118, 76, 156, 0.22);
        animation: bcBadgePop 0.35s var(--tulip-ease);
    }

    /* Tombol Admin */
    .bc-navbar .nav-links li a.btn-admin-nav {
        margin-left: 4px;
        background: var(--tulip-btn);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(118, 76, 156, 0.22);
    }

    .bc-navbar .nav-links li a.btn-admin-nav:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 9px 20px rgba(118, 76, 156, 0.3);
    }

    /* Tombol Menu Mobile */
    .bc-navbar .menu-toggle {
        display: none;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: 1px solid var(--tulip-border);
        background: var(--tulip-pill);
        color: var(--tulip-ink);
        font-size: 16px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s var(--tulip-ease), background-color 0.2s ease;
    }

    .bc-navbar .menu-toggle:hover {
        background: #e7d8f3;
    }

    .bc-navbar .menu-toggle:active {
        transform: scale(0.95);
    }

    /* Visual Feedback Toast Navbar */
    .bc-nav-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 9999;
        padding: 12px 18px;
        border-radius: 999px;
        background: #48285c;
        color: #fbf7fe;
        border: 1px solid #cbb3e2;
        box-shadow: 0 12px 26px rgba(72, 40, 92, 0.22);
        font-size: 12.5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        opacity: 0;
        transform: translateY(14px);
        pointer-events: none;
        transition: opacity 0.28s var(--tulip-ease), transform 0.28s var(--tulip-ease);
    }

    .bc-nav-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes bcNavSlideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes bcBadgePop {
        0% { transform: scale(0.7); }
        70% { transform: scale(1.14); }
        100% { transform: scale(1); }
    }

    @keyframes bcNavShimmer {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .bc-navbar.navbar,
        .bc-navbar.navbar *,
        .bc-navbar.navbar *::before,
        .bc-navbar.navbar *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 900px) {
        .bc-navbar .menu-toggle {
            display: inline-flex;
        }

        .bc-nav-skel-links {
            display: none;
        }

        .bc-navbar .nav-links {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 4.5%;
            right: 4.5%;
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
            padding: 14px;
            border-radius: 20px;
            background: #f5eef9;
            border: 1px solid var(--tulip-border);
            box-shadow: 0 16px 32px rgba(72, 40, 92, 0.14);
        }

        .bc-navbar .nav-links.is-open {
            display: flex;
            animation: bcNavSlideDown 0.25s var(--tulip-ease) both;
        }

        .bc-navbar .nav-links li a {
            width: 100%;
            justify-content: space-between;
            padding: 11px 16px;
        }

        .bc-navbar .nav-links li a.btn-admin-nav {
            margin-left: 0;
            justify-content: center;
        }
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar bc-navbar" aria-label="Navigasi Utama BloomCraft">
        <div class="container nav-container">

            <!-- SKELETON SCREEN NAVBAR -->
            <div class="bc-nav-skeleton is-active" id="bcNavSkeleton" aria-hidden="true">
                <div class="bc-nav-shimmer bc-nav-skel-logo"></div>
                <div class="bc-nav-skel-links">
                    <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
                    <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
                    <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
                    <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
                </div>
            </div>

            <div class="bc-nav-main is-loading" id="bcNavMain" style="display:flex; width:100%; align-items:center; justify-content:space-between; gap:18px;">

                <!-- LOGO -->
                <a href="<?= $base_url ?>index.php" class="logo js-nav-toast" data-toast="Kembali ke Beranda BloomCraft...">
                    <i class="fa-solid fa-spa"></i>
                    <span>BloomCraft</span>
                    <small>FLOWER & GIFT</small>
                </a>

                <!-- TOMBOL MENU RESPONSIVE -->
                <button
                    type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Menu"
                    aria-expanded="false"
                    aria-controls="navLinks"
                >
                    <i class="fa-solid fa-bars" id="menuToggleIcon"></i>
                </button>

                <!-- MENU NAVIGASI -->
                <ul class="nav-links" id="navLinks">

                    <li>
                        <a
                            href="<?= $base_url ?>index.php"
                            class="js-nav-toast <?= $current_script === 'index.php' ? 'is-current' : '' ?>"
                            data-toast="Membuka Beranda..."
                        >
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>pages/katalog.php"
                            class="js-nav-toast <?= $current_script === 'katalog.php' ? 'is-current' : '' ?>"
                            data-toast="Membuka Katalog Buket..."
                        >
                            Katalog Buket
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>pages/tracking.php"
                            class="js-nav-toast <?= $current_script === 'tracking.php' ? 'is-current' : '' ?>"
                            data-toast="Membuka Lacak Pesanan..."
                        >
                            Lacak Pesanan
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>pages/keranjang.php"
                            class="cart-link js-nav-toast <?= $current_script === 'keranjang.php' ? 'is-current' : '' ?>"
                            data-toast="Membuka Keranjang Belanja..."
                        >
                            <span>
                                <i class="fa-solid fa-bag-shopping"></i>
                                Keranjang
                            </span>

                            <?php if ($total_item_keranjang > 0): ?>
                                <span class="badge">
                                    <?= $total_item_keranjang ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>admin/login.php"
                            class="btn-admin-nav js-nav-toast"
                            data-toast="Membuka halaman Login Admin..."
                        >
                            <i class="fa-solid fa-user-lock"></i>
                            Admin
                        </a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    <div class="bc-nav-toast" id="bcNavToast" role="status" aria-live="polite">
        <span>♡</span>
        <span id="bcNavToastText">BloomCraft</span>
    </div>

    <script>
    (function () {
        const skel = document.getElementById('bcNavSkeleton');
        const main = document.getElementById('bcNavMain');
        const toggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');
        const toggleIcon = document.getElementById('menuToggleIcon');
        const toast = document.getElementById('bcNavToast');
        const toastText = document.getElementById('bcNavToastText');

        function showNavToast(msg) {
            if (!toast || !toastText) return;
            toastText.textContent = msg;
            toast.classList.add('show');
            clearTimeout(showNavToast._timer);
            showNavToast._timer = setTimeout(() => {
                toast.classList.remove('show');
            }, 2000);
        }

        requestAnimationFrame(() => {
            setTimeout(() => {
                if (skel && main) {
                    skel.classList.remove('is-active');
                    main.classList.remove('is-loading');
                }
            }, 150);
        });

        if (toggle && navLinks) {
            toggle.addEventListener('click', function () {
                const isOpen = navLinks.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                if (toggleIcon) {
                    toggleIcon.className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
                }
                showNavToast(isOpen ? 'Menu navigasi dibuka' : 'Menu navigasi ditutup');
            });
        }

        document.querySelectorAll('.js-nav-toast').forEach((link) => {
            link.addEventListener('click', function () {
                const msg = this.getAttribute('data-toast') || 'Membuka halaman...';
                showNavToast(msg);
            });
        });
    })();
    </script>

    <!-- KONTEN UTAMA HALAMAN -->
    <main class="main-content">