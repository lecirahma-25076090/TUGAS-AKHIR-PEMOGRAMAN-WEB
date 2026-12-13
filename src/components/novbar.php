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
    <link rel="stylesheet" href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>assets/css/style.css?v=302">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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