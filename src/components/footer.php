
<?php
$is_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url = $is_pages ? '../' : './';

$current_page = basename($_SERVER['PHP_SELF']);

$is_home_page = ($current_page === 'index.php');
$is_about_page = ($current_page === 'tentang_kami.php');

// Tombol scroll bawah hanya ditampilkan pada halaman
// yang belum memiliki tombol scroll sendiri.
$show_scroll_down = !$is_home_page && !$is_about_page;
?>

<link
    rel="stylesheet"
    href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>assets/css/customer-redesign.css?v=16"
>

</main>

<!-- =================================================
     FOOTER BLOOMCRAFT
================================================== -->
<footer class="footer bc-footer">

    <!-- SKELETON SCREEN FOOTER -->
    <div class="bc-footer-skeleton is-active" id="bcFooterSkeleton" aria-hidden="true">

        <div class="bc-footer-skel-col">
            <div class="bc-footer-shimmer head"></div>
            <div class="bc-footer-shimmer wide"></div>
            <div class="bc-footer-shimmer short"></div>
        </div>

        <div class="bc-footer-skel-col">
            <div class="bc-footer-shimmer head"></div>
            <div class="bc-footer-shimmer short"></div>
            <div class="bc-footer-shimmer short"></div>
            <div class="bc-footer-shimmer short"></div>
        </div>

        <div class="bc-footer-skel-col">
            <div class="bc-footer-shimmer head"></div>
            <div class="bc-footer-shimmer wide"></div>
            <div class="bc-footer-shimmer short"></div>
            <div class="bc-footer-shimmer wide"></div>
        </div>

    </div>


    <div class="bc-footer-main is-loading" id="bcFooterMain">

        <div class="container footer-grid">

            <!-- IDENTITAS BLOOMCRAFT -->
            <div class="footer-col footer-brand">

                <h3>
                    <i class="fa-solid fa-spa"></i>
                    BloomCraft
                </h3>

                <div class="footer-decoration">✿</div>

                <p>
                    Merangkai momen spesial Anda menjadi kenangan indah
                    melalui buket bunga, snack, dan hadiah custom berkualitas.
                </p>

                <div class="footer-social">

                    <a
                        href="https://wa.me/6281234567890"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp"
                        class="js-footer-toast"
                        data-toast="Membuka WhatsApp BloomCraft..."
                    >
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>

                    <a
                        href="#"
                        aria-label="Instagram"
                        class="js-footer-toast"
                        data-toast="Instagram BloomCraft ♡"
                    >
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                </div>

            </div>


            <!-- TAUTAN CEPAT -->
            <div class="footer-col">

                <h4>Tautan Cepat</h4>

                <ul>

                    <li>
                        <a
                            href="<?= $base_url ?>index.php"
                            class="js-footer-toast"
                            data-toast="Membuka Beranda..."
                        >
                            <i class="fa-solid fa-angle-right"></i>
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>pages/katalog.php"
                            class="js-footer-toast"
                            data-toast="Membuka Katalog Produk..."
                        >
                            <i class="fa-solid fa-angle-right"></i>
                            Katalog Produk
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>pages/tracking.php"
                            class="js-footer-toast"
                            data-toast="Membuka Cek Status Pesanan..."
                        >
                            <i class="fa-solid fa-angle-right"></i>
                            Cek Status Pesanan
                        </a>
                    </li>

                    <li>
                        <a
                            href="<?= $base_url ?>pages/pembayaran.php"
                            class="js-footer-toast"
                            data-toast="Membuka Konfirmasi Pembayaran..."
                        >
                            <i class="fa-solid fa-angle-right"></i>
                            Konfirmasi Pembayaran
                        </a>
                    </li>

                </ul>

            </div>


            <!-- KONTAK DAN JAM OPERASIONAL -->
            <div class="footer-col">

                <h4>Kontak & Jam Operasional</h4>

                <p
                    class="js-copy-contact"
                    data-copy="Jl. Melati Indah No. 24, Kota Padang"
                    title="Klik untuk menyalin alamat"
                >
                    <i class="fa-solid fa-location-dot"></i>
                    Jl. Melati Indah No. 24, Kota Padang
                </p>

                <p
                    class="js-copy-contact"
                    data-copy="0812-3456-7890"
                    title="Klik untuk menyalin nomor WhatsApp"
                >
                    <i class="fa-brands fa-whatsapp"></i>
                    0812-3456-7890
                </p>

                <p>
                    <i class="fa-regular fa-clock"></i>
                    Senin - Minggu: 08.00 - 21.00 WIB
                </p>

            </div>

        </div>


        <!-- COPYRIGHT -->
        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y') ?> BloomCraft Florist. All Rights Reserved.
            </p>

            <span>Made with ♡ for your special moments</span>

        </div>

    </div>

</footer>


<!-- TOMBOL SCROLL KE BAGIAN BERIKUTNYA -->
<?php if ($show_scroll_down): ?>
<button
    type="button"
    class="bc-scroll-down"
    id="bcGlobalScrollDown"
    aria-label="Gulir ke bagian berikutnya"
    title="Gulir ke bagian berikutnya"
>
    <i class="fa-solid fa-arrow-down"></i>
</button>
<?php endif; ?>


<!-- TOAST NOTIFIKASI FOOTER -->
<div class="bc-footer-toast" id="bcFooterToast" role="status" aria-live="polite">
    <span>♡</span>
    <span id="bcFooterToastText">BloomCraft Florist</span>
</div>


<!-- TOMBOL KEMBALI KE ATAS -->
<button
    type="button"
    class="bc-scroll-top"
    id="bcScrollTop"
    aria-label="Kembali ke atas"
    title="Kembali ke atas"
    aria-hidden="true"
    tabindex="-1"
>
    <i class="fa-solid fa-arrow-up"></i>
</button>


<!-- STYLE TOMBOL SCROLL DAN ANIMASI -->
<style>

    /* ================================================
       TOMBOL KEMBALI KE ATAS
    ================================================= */

    .bc-scroll-top {
        position: fixed;
        right: 26px;
        bottom: 28px;
        z-index: 9998;

        width: 48px;
        height: 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        border: 1px solid rgba(199, 77, 77, 0.2);
        border-radius: 50%;

        background: #C74D4D;
        color: #FFFFFF;

        font-size: 17px;
        cursor: pointer;

        box-shadow: 0 8px 24px rgba(81, 16, 16, 0.2);

        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(14px) scale(0.9);

        transition:
            opacity 0.3s ease,
            visibility 0.3s ease,
            transform 0.3s ease,
            background 0.3s ease,
            box-shadow 0.3s ease;
    }

    .bc-scroll-top.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    .bc-scroll-top:hover {
        background: #8B1E1E;
        box-shadow: 0 12px 28px rgba(81, 16, 16, 0.28);
        transform: translateY(-4px) scale(1.04);
    }

    .bc-scroll-top:active {
        transform: translateY(0) scale(0.95);
    }

    .bc-scroll-top:focus-visible {
        outline: 3px solid rgba(199, 77, 77, 0.35);
        outline-offset: 4px;
    }


    /* ================================================
       ANIMASI ELEMEN SAAT SCROLL
    ================================================= */

    .bc-scroll-reveal {
        opacity: 0;
        transform: translateY(25px) scale(0.985);

        transition:
            opacity 0.65s ease,
            transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);

        will-change: opacity, transform;
    }

    .bc-scroll-reveal.bc-reveal-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }


    /* ================================================
       PENGATURAN RESPONSIVE
    ================================================= */

    @media (max-width: 600px) {

        .bc-scroll-top {
            right: 16px;
            bottom: 18px;
            width: 44px;
            height: 44px;
            font-size: 15px;
        }

    }


    /* ================================================
       MENGHORMATI PENGATURAN REDUCED MOTION
    ================================================= */

    @media (prefers-reduced-motion: reduce) {

        .bc-scroll-top,
        .bc-scroll-reveal {
            transition: none !important;
            transform: none !important;
        }

        .bc-scroll-reveal {
            opacity: 1 !important;
        }

    }

</style>


<!-- SCRIPT FOOTER -->
<script>
(function () {

    const skel = document.getElementById('bcFooterSkeleton');
    const main = document.getElementById('bcFooterMain');

    const toast = document.getElementById('bcFooterToast');
    const toastText = document.getElementById('bcFooterToastText');

    const scrollTopButton = document.getElementById('bcScrollTop');
    const scrollDownButton = document.getElementById('bcGlobalScrollDown');


    // MENAMPILKAN NOTIFIKASI FOOTER
    function showFooterToast(msg) {

        if (!toast || !toastText) return;

        toastText.textContent = msg;
        toast.classList.add('show');

        clearTimeout(showFooterToast._timer);

        showFooterToast._timer = setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);

    }


    // MENGHILANGKAN SKELETON FOOTER
    requestAnimationFrame(() => {

        setTimeout(() => {

            if (skel && main) {
                skel.classList.remove('is-active');
                main.classList.remove('is-loading');
            }

        }, 180);

    });


    // NOTIFIKASI SAAT TAUTAN FOOTER DIKLIK
    document.querySelectorAll('.js-footer-toast').forEach((el) => {

        el.addEventListener('click', function () {

            const msg = this.getAttribute('data-toast') || 'Membuka halaman...';

            showFooterToast(msg);

        });

    });


    // MENYALIN INFORMASI KONTAK
    document.querySelectorAll('.js-copy-contact').forEach((el) => {

        el.addEventListener('click', function () {

            const text = this.getAttribute('data-copy') || '';

            if (!text) return;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).catch(() => {});
            }

            this.classList.add('is-copied');

            clearTimeout(this._copyTimer);

            this._copyTimer = setTimeout(() => {
                this.classList.remove('is-copied');
            }, 1400);

            showFooterToast('Disalin: ' + text + ' ♡');

        });

    });


    // =================================================
    // ANIMASI ELEMEN SELURUH HALAMAN PELANGGAN
    // =================================================

    function initializeScrollReveal() {

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (reducedMotion) return;

        // Elemen-elemen konten yang akan dianimasikan.
        const revealSelectors = [
            'main h1',
            'main h2',
            'main h3',
            'main h4',
            'main p',
            'main img',
            'main article',
            'main .card',
            'main .product-card',
            'main .product-item',
            'main .produk-card',
            'main .katalog-card',
            'main .step',
            'main .step-card',
            'main .form-group',
            'main .form-section',
            'main .tracking-card',
            'main .payment-card',
            'main .cart-item',
            'main .cart-card',
            'main .about-card',
            'main .feature-card',
            'main .info-card',
            '.bc-footer .footer-col',
            '.bc-footer .footer-bottom'
        ];

        const elements = document.querySelectorAll(
            revealSelectors.join(',')
        );

        if (!elements.length) return;

        // Jika browser tidak mendukung IntersectionObserver,
        // konten tetap ditampilkan normal.
        if (!('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver((entries) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {

                    entry.target.classList.add('bc-reveal-visible');

                } else {

                    // Menghapus kelas ketika elemen keluar dari layar.
                    // Dengan begitu animasi dapat berjalan kembali
                    // saat pengguna menggulir ke arah sebaliknya.
                    entry.target.classList.remove('bc-reveal-visible');

                }

            });

        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -35px 0px'
        });


        elements.forEach((element, index) => {

            // Hindari animasi pada elemen yang tidak terlihat.
            if (element.offsetHeight === 0) return;

            // Hindari elemen kontrol scroll ikut dianimasikan.
            if (
                element.closest('.bc-scroll-top') ||
                element.closest('.bc-scroll-down')
            ) {
                return;
            }

            element.classList.add('bc-scroll-reveal');

            // Jeda kecil bergantian agar elemen tidak muncul
            // serentak dan memberikan kesan lebih natural.
            const delay = (index % 4) * 70;

            element.style.transitionDelay = delay + 'ms';

            observer.observe(element);

        });

    }


    // Jalankan setelah struktur halaman siap.
    initializeScrollReveal();


    // =================================================
    // TOMBOL KEMBALI KE ATAS
    // =================================================

    if (scrollTopButton) {

        function updateScrollButton() {

            const shouldShow = window.scrollY > 350;

            scrollTopButton.classList.toggle('is-visible', shouldShow);

            scrollTopButton.setAttribute(
                'aria-hidden',
                shouldShow ? 'false' : 'true'
            );

            scrollTopButton.tabIndex = shouldShow ? 0 : -1;

        }


        window.addEventListener('scroll', updateScrollButton, {
            passive: true
        });


        scrollTopButton.addEventListener('click', function () {

            window.scrollTo({
                top: 0,
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches
                    ? 'auto'
                    : 'smooth'
            });

        });


        updateScrollButton();

    }


    // =================================================
    // TOMBOL SCROLL BAWAH UNTUK HALAMAN PELANGGAN
    // =================================================

    if (scrollDownButton) {

        function getPageSections() {

            const mainElement = document.querySelector('main');

            let sections = [];

            if (mainElement) {

                sections = Array.from(
                    mainElement.querySelectorAll('section')
                );

                // Jika halaman tidak menggunakan elemen section,
                // gunakan elemen utama di dalam main sebagai tujuan.
                if (sections.length === 0) {

                    sections = Array.from(mainElement.children).filter((element) => {
                        return element.offsetHeight > 0;
                    });

                }

            }

            // Footer selalu menjadi tujuan scroll terakhir.
            const footer = document.querySelector('.bc-footer');

            if (footer) {
                sections.push(footer);
            }

            // Hilangkan elemen yang tidak terlihat.
            return sections.filter((element) => {
                return element.offsetHeight > 0;
            });

        }


        function updateScrollDownButton() {

            const scrollPosition = window.scrollY + window.innerHeight;
            const pageHeight = document.documentElement.scrollHeight;

            const isAtBottom = scrollPosition >= pageHeight - 100;

            scrollDownButton.classList.toggle('is-hidden', isAtBottom);

        }


        scrollDownButton.addEventListener('click', function () {

            const currentPosition = window.scrollY + 100;
            const pageSections = getPageSections();

            const nextSection = pageSections.find((section) => {

                const sectionPosition =
                    section.getBoundingClientRect().top + window.scrollY;

                return sectionPosition > currentPosition;

            });


            if (nextSection) {

                nextSection.scrollIntoView({
                    behavior: window.matchMedia(
                        '(prefers-reduced-motion: reduce)'
                    ).matches ? 'auto' : 'smooth',

                    block: 'start'
                });

            }

        });


        window.addEventListener('scroll', updateScrollDownButton, {
            passive: true
        });

        window.addEventListener('resize', updateScrollDownButton);

        window.addEventListener('load', updateScrollDownButton);

        updateScrollDownButton();

    }

})();
</script>


<!-- JAVASCRIPT UTAMA -->
<script src="<?= $base_url ?>assets/js/script.js"></script>

</body>
</html>
