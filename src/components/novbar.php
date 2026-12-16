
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

    <!-- GOOGLE FONTS BLOOMCRAFT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- CSS UTAMA CUSTOMER -->
    <link rel="stylesheet" href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>assets/css/customer-redesign.css?v=16
    ">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- NAVBAR BLOOMCRAFT -->
    <nav class="bc-navbar bc-navbar-premium" aria-label="Navigasi Utama BloomCraft">

        <div class="bc-navbar-inner">

            <!-- LOGO BLOOMCRAFT -->
            <a
                href="<?= $base_url ?>index.php"
                class="bc-brand js-nav-toast"
                data-toast="Kembali ke Beranda BloomCraft..."
            >
                <span class="bc-brand-icon">
                    <i class="fa-solid fa-spa"></i>
                </span>

                <span class="bc-brand-text">
                    <strong>BloomCraft</strong>
                    <small>FLOWER &amp; GIFT</small>
                </span>
            </a>

            <!-- TEKS KECIL NAVBAR -->
            <div class="bc-navbar-caption">
                <span>FLOWERS MADE WITH LOVE</span>
                <i class="fa-solid fa-heart"></i>
            </div>

        </div>

        <!-- SKELETON NAVBAR -->
        <div class="bc-nav-skeleton is-active" id="bcNavSkeleton" aria-hidden="true">
            <div class="bc-nav-shimmer bc-nav-skel-logo"></div>
            <div class="bc-nav-skel-links">
                <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
                <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
                <div class="bc-nav-shimmer bc-nav-skel-pill"></div>
            </div>
        </div>

    </nav>

    <!-- RADIAL NAVIGATION -->
    <div class="bc-radial-navigation" id="bcRadialNavigation">

        <!-- MENU RADIAL -->
        <div
            class="bc-radial-menu"
            id="bcRadialMenu"
            aria-label="Pilihan navigasi BloomCraft"
            aria-hidden="true"
        >

            <!-- BERANDA -->
            <a
                href="<?= $base_url ?>index.php"
                class="bc-radial-item"
                style="--radial-index: 0;"
                aria-label="Beranda"
                title="Beranda"
                data-toast="Membuka Beranda..."
            >
                <i class="fa-solid fa-house"></i>
                <span class="bc-radial-tooltip">Beranda</span>
            </a>

            <!-- KATALOG -->
            <a
                href="<?= $base_url ?>pages/katalog.php"
                class="bc-radial-item"
                style="--radial-index: 1;"
                aria-label="Katalog Buket"
                title="Katalog Buket"
                data-toast="Membuka Katalog Buket..."
            >
                <i class="fa-solid fa-seedling"></i>
                <span class="bc-radial-tooltip">Katalog</span>
            </a>

            <!-- CUSTOM BUKET -->
            <a
                href="<?= $base_url ?>pages/custom_bouquet.php"
                class="bc-radial-item"
                style="--radial-index: 2;"
                aria-label="Custom Buket"
                title="Custom Buket"
                data-toast="Membuka halaman Custom Buket..."
            >
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <span class="bc-radial-tooltip">Custom Buket</span>
            </a>

            <!-- CARA PEMESANAN -->
            <a
                href="<?= $base_url ?>pages/cara_pemesanan.php"
                class="bc-radial-item"
                style="--radial-index: 3;"
                aria-label="Cara Pemesanan"
                title="Cara Pemesanan"
                data-toast="Membuka Cara Pemesanan..."
            >
                <i class="fa-solid fa-clipboard-list"></i>
                <span class="bc-radial-tooltip">Cara Pesan</span>
            </a>

            <!-- TENTANG KAMI -->
            <a
                href="<?= $base_url ?>pages/tentang_kami.php"
                class="bc-radial-item"
                style="--radial-index: 4;"
                aria-label="Tentang Kami"
                title="Tentang Kami"
                data-toast="Membuka Tentang Kami..."
            >
                <i class="fa-solid fa-heart"></i>
                <span class="bc-radial-tooltip">Tentang Kami</span>
            </a>

            <!-- LACAK PESANAN -->
            <a
                href="<?= $base_url ?>pages/tracking.php"
                class="bc-radial-item"
                style="--radial-index: 5;"
                aria-label="Lacak Pesanan"
                title="Lacak Pesanan"
                data-toast="Membuka Lacak Pesanan..."
            >
                <i class="fa-solid fa-box"></i>
                <span class="bc-radial-tooltip">Lacak Pesanan</span>
            </a>

            <!-- KERANJANG -->
            <a
                href="<?= $base_url ?>pages/keranjang.php"
                class="bc-radial-item bc-radial-cart"
                style="--radial-index: 6;"
                aria-label="Keranjang Belanja"
                title="Keranjang Belanja"
                data-toast="Membuka Keranjang Belanja..."
            >
                <i class="fa-solid fa-bag-shopping"></i>

                <?php if ($total_item_keranjang > 0): ?>
                    <span class="bc-radial-cart-count">
                        <?= $total_item_keranjang ?>
                    </span>
                <?php endif; ?>

                <span class="bc-radial-tooltip">Keranjang</span>
            </a>

            <!-- ADMIN -->
            <a
                href="<?= $base_url ?>admin/login.php"
                class="bc-radial-item bc-radial-admin"
                style="--radial-index: 7;"
                aria-label="Login Admin"
                title="Login Admin"
                data-toast="Membuka halaman Login Admin..."
            >
                <i class="fa-solid fa-user-lock"></i>
                <span class="bc-radial-tooltip">Admin</span>
            </a>

        </div>

        <!-- TOMBOL UTAMA RADIAL -->
        <button
            type="button"
            class="bc-radial-toggle"
            id="bcRadialToggle"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="bcRadialMenu"
        >
            <span class="bc-radial-toggle-icon">
                <i class="fa-solid fa-spa" id="bcRadialToggleIcon"></i>
            </span>

            <span class="bc-radial-toggle-label">MENU</span>
        </button>

    </div>

    <!-- OVERLAY RADIAL -->
    <div class="bc-radial-overlay" id="bcRadialOverlay"></div>

    <!-- TOAST NAVIGASI -->
    <div class="bc-nav-toast" id="bcNavToast" role="status" aria-live="polite">
        <span>♡</span>
        <span id="bcNavToastText">BloomCraft</span>
    </div>

    <script>
    (function () {
        const skeleton = document.getElementById('bcNavSkeleton');
        const radialNavigation = document.getElementById('bcRadialNavigation');
        const radialMenu = document.getElementById('bcRadialMenu');
        const radialToggle = document.getElementById('bcRadialToggle');
        const radialToggleIcon = document.getElementById('bcRadialToggleIcon');
        const radialOverlay = document.getElementById('bcRadialOverlay');

      // MENGATUR POSISI MENU BERDASARKAN HALAMAN
document.addEventListener('DOMContentLoaded', function () {
    const heroNavigationSlot = document.getElementById('bcHeroNavigationSlot');
    const isHomePage = <?= json_encode($current_script === 'index.php') ?>;

    if (!radialNavigation) return;

    if (isHomePage && heroNavigationSlot) {
        // Beranda: pindahkan menu ke bawah teks ajakan.
        heroNavigationSlot.appendChild(radialNavigation);

        // Overlay ikut dipindahkan agar tetap menjadi sibling radial menu.
        if (radialOverlay) {
            heroNavigationSlot.appendChild(radialOverlay);
        }

        radialNavigation.classList.add('is-home-placement');
    } else {
        // Halaman lain: menu berada di kanan atas.
        radialNavigation.classList.add('is-other-placement');
    }
});
        const toast = document.getElementById('bcNavToast');
        const toastText = document.getElementById('bcNavToastText');

        function showNavToast(message) {
            if (!toast || !toastText) return;

            toastText.textContent = message;
            toast.classList.add('show');

            clearTimeout(showNavToast.timer);

            showNavToast.timer = setTimeout(function () {
                toast.classList.remove('show');
            }, 2000);
        }

        function openRadialMenu() {
            if (!radialNavigation || !radialMenu || !radialToggle) return;

            radialNavigation.classList.add('is-open');
            radialMenu.setAttribute('aria-hidden', 'false');
            radialToggle.setAttribute('aria-expanded', 'true');
            radialToggle.setAttribute('aria-label', 'Tutup menu navigasi');

            if (radialToggleIcon) {
                radialToggleIcon.className = 'fa-solid fa-xmark';
            }
        }

        function closeRadialMenu() {
            if (!radialNavigation || !radialMenu || !radialToggle) return;

            radialNavigation.classList.remove('is-open');
            radialMenu.setAttribute('aria-hidden', 'true');
            radialToggle.setAttribute('aria-expanded', 'false');
            radialToggle.setAttribute('aria-label', 'Buka menu navigasi');

            if (radialToggleIcon) {
                radialToggleIcon.className = 'fa-solid fa-spa';
            }
        }

        function toggleRadialMenu() {
            const isOpen = radialNavigation &&
                radialNavigation.classList.contains('is-open');

            if (isOpen) {
                closeRadialMenu();
            } else {
                openRadialMenu();
            }
        }

        // HILANGKAN SKELETON NAVBAR
        requestAnimationFrame(function () {
            setTimeout(function () {
                if (skeleton) {
                    skeleton.classList.remove('is-active');
                }
            }, 250);
        });

        // BUKA / TUTUP RADIAL MENU
        if (radialToggle) {
            radialToggle.addEventListener('click', toggleRadialMenu);
        }

        // TUTUP JIKA AREA DI LUAR MENU DITEKAN
        if (radialOverlay) {
            radialOverlay.addEventListener('click', closeRadialMenu);
        }

        // TUTUP DENGAN TOMBOL ESCAPE
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeRadialMenu();
            }
        });

        // TOAST DAN PENUTUP MENU SAAT TAUTAN DIPILIH
        document.querySelectorAll('.bc-radial-item, .bc-brand').forEach(function (link) {
            link.addEventListener('click', function () {
                const message = this.getAttribute('data-toast') || 'Membuka halaman...';
                showNavToast(message);
                closeRadialMenu();
            });
        });

    })();
    </script>

    <!-- KONTEN UTAMA HALAMAN -->
    <main class="main-content">
