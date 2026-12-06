<?php
$is_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url = $is_pages ? '../' : './';
?>

    </main>

    <style>
    /* =====================================================
       BLOOMCRAFT FOOTER — FULL TULIP PURPLE BACKGROUND
       MICRO ANIMATION • SKELETON SCREEN • VISUAL FEEDBACK
    ===================================================== */

    .bc-footer.footer {
        --tulip-purple-dark: #5a327d;
        --tulip-purple-mid: #7d52a6;
        --tulip-purple-main: #9368bd;
        --tulip-purple-light: #b48cd9;
        --tulip-card: rgba(251, 246, 255, 0.94);
        --tulip-card-hover: #ffffff;
        --tulip-border: rgba(255, 255, 255, 0.42);
        --tulip-ink: #46235e;
        --tulip-muted: #684282;
        --tulip-on-purple: #fdf9ff;
        --tulip-ease: cubic-bezier(0.22, 1, 0.36, 1);

        position: relative;
        margin-top: 48px;
        background:
            radial-gradient(circle at 15% 18%, rgba(196, 157, 235, 0.55), transparent 42%),
            radial-gradient(circle at 86% 80%, rgba(90, 50, 125, 0.48), transparent 45%),
            linear-gradient(155deg, var(--tulip-purple-light) 0%, var(--tulip-purple-main) 48%, var(--tulip-purple-mid) 100%);
        border-top: 1px solid var(--tulip-border);
        box-shadow: 0 -10px 28px rgba(70, 35, 94, 0.16);
        color: var(--tulip-on-purple);
        font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
        overflow: hidden;
    }

    .bc-footer.footer * {
        box-sizing: border-box;
    }

    /* Skeleton Screen Footer */
    .bc-footer-skeleton {
        display: none;
        max-width: 1240px;
        margin: 0 auto;
        padding: 46px 5.5% 32px;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px;
    }

    .bc-footer-skeleton.is-active {
        display: grid;
    }

    .bc-footer-main.is-loading {
        display: none;
    }

    .bc-footer-skel-col {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 24px 26px;
        border-radius: 22px;
        background: rgba(251, 246, 255, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.32);
    }

    .bc-footer-shimmer {
        height: 14px;
        border-radius: 999px;
        background: linear-gradient(
            90deg,
            rgba(255, 255, 255, 0.18) 0%,
            rgba(255, 255, 255, 0.46) 50%,
            rgba(255, 255, 255, 0.18) 100%
        );
        background-size: 220% 100%;
        animation: bcFooterShimmer 1.35s ease-in-out infinite;
    }

    .bc-footer-shimmer.head {
        width: 55%;
        height: 22px;
    }

    .bc-footer-shimmer.wide {
        width: 88%;
    }

    .bc-footer-shimmer.short {
        width: 64%;
    }

    /* Konten Utama Footer */
    .bc-footer .footer-grid {
        max-width: 1240px;
        margin: 0 auto;
        padding: 52px 5.5% 36px;
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr) minmax(0, 1.15fr);
        gap: 28px;
        animation: bcFooterRise 0.55s var(--tulip-ease) both;
    }

    .bc-footer .footer-col {
        padding: 24px 26px;
        border-radius: 22px;
        background: var(--tulip-card);
        border: 1px solid rgba(255, 255, 255, 0.65);
        color: var(--tulip-ink);
        box-shadow: 0 14px 30px rgba(58, 28, 82, 0.2);
        transition: transform 0.28s var(--tulip-ease), background-color 0.25s ease, box-shadow 0.28s ease;
    }

    .bc-footer .footer-col:hover {
        transform: translateY(-5px);
        background: var(--tulip-card-hover);
        box-shadow: 0 20px 36px rgba(58, 28, 82, 0.28);
    }

    .bc-footer .footer-brand h3 {
        margin: 0 0 8px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: 600;
        color: var(--tulip-ink);
    }

    .bc-footer .footer-brand h3 i {
        color: var(--tulip-purple-main);
        transition: transform 0.32s var(--tulip-ease), color 0.25s ease;
    }

    .bc-footer .footer-col:hover .footer-brand h3 i,
    .bc-footer .footer-brand:hover h3 i {
        transform: rotate(16deg) scale(1.12);
        color: var(--tulip-purple-dark);
    }

    .bc-footer .footer-decoration {
        font-family: Georgia, serif;
        font-size: 15px;
        color: var(--tulip-purple-main);
        margin-bottom: 10px;
        letter-spacing: 2px;
        display: inline-block;
        animation: bcFooterDrift 3.6s ease-in-out infinite;
    }

    .bc-footer .footer-brand p {
        margin: 0 0 18px;
        font-size: 13px;
        line-height: 1.7;
        color: var(--tulip-muted);
    }

    .bc-footer .footer-social {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bc-footer .footer-social a {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        background: #efe3fa;
        border: 1px solid #cbb1e6;
        color: var(--tulip-purple-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        text-decoration: none;
        transition: transform 0.22s var(--tulip-ease), background-color 0.22s ease, color 0.22s ease, box-shadow 0.22s ease;
    }

    .bc-footer .footer-social a:hover {
        transform: translateY(-3px) scale(1.06);
        background: linear-gradient(135deg, #6f4299 0%, #9b6ec7 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 8px 18px rgba(70, 35, 94, 0.28);
    }

    .bc-footer .footer-social a:active {
        transform: scale(0.95);
    }

    .bc-footer .footer-col h4 {
        margin: 0 0 14px;
        font-family: Georgia, serif;
        font-size: 17px;
        font-weight: 600;
        color: var(--tulip-ink);
    }

    .bc-footer .footer-col ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .bc-footer .footer-col ul li a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 8px;
        margin-left: -8px;
        border-radius: 10px;
        color: var(--tulip-muted);
        font-size: 13px;
        text-decoration: none;
        transition: transform 0.22s var(--tulip-ease), color 0.2s ease, background-color 0.2s ease;
    }

    .bc-footer .footer-col ul li a i {
        font-size: 11px;
        color: var(--tulip-purple-main);
        transition: transform 0.22s var(--tulip-ease), color 0.2s ease;
    }

    .bc-footer .footer-col ul li a:hover {
        color: var(--tulip-ink);
        background: #efe3fa;
        transform: translateX(4px);
    }

    .bc-footer .footer-col ul li a:hover i {
        transform: translateX(2px);
        color: var(--tulip-purple-dark);
    }

    .bc-footer .footer-col > p {
        margin: 0 0 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        line-height: 1.6;
        color: var(--tulip-muted);
    }

    .bc-footer .footer-col > p i {
        color: var(--tulip-purple-main);
        width: 15px;
        text-align: center;
        flex-shrink: 0;
    }

    .bc-footer .js-copy-contact {
        cursor: pointer;
        border-radius: 8px;
        padding: 4px 8px;
        margin-left: -8px;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.18s var(--tulip-ease);
    }

    .bc-footer .js-copy-contact:hover {
        background: #efe3fa;
        color: var(--tulip-ink);
    }

    .bc-footer .js-copy-contact:active {
        transform: scale(0.98);
    }

    .bc-footer .js-copy-contact.is-copied {
        background: #dec8f5;
        color: var(--tulip-ink);
        font-weight: 500;
    }

    /* Footer Bottom di atas background ungu tulip */
    .bc-footer .footer-bottom {
        max-width: 1240px;
        margin: 0 auto;
        padding: 18px 5.5% 28px;
        border-top: 1px solid rgba(255, 255, 255, 0.34);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 12.5px;
        color: rgba(253, 249, 255, 0.9);
    }

    .bc-footer .footer-bottom p {
        margin: 0;
    }

    .bc-footer .footer-bottom span {
        color: #ffffff;
        font-weight: 500;
    }

    /* Visual Feedback Toast Footer */
    .bc-footer-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 9999;
        padding: 12px 18px;
        border-radius: 999px;
        background: #46235e;
        color: #fdf9ff;
        border: 1px solid #d5b8f0;
        box-shadow: 0 12px 26px rgba(58, 28, 82, 0.32);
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

    .bc-footer-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes bcFooterRise {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes bcFooterDrift {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes bcFooterShimmer {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .bc-footer,
        .bc-footer *,
        .bc-footer *::before,
        .bc-footer *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 900px) {
        .bc-footer .footer-grid,
        .bc-footer-skeleton {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 600px) {
        .bc-footer .footer-grid {
            padding: 36px 4.5% 26px;
            gap: 18px;
        }

        .bc-footer .footer-col {
            padding: 18px;
            border-radius: 16px;
        }

        .bc-footer .footer-bottom {
            flex-direction: column;
            align-items: flex-start;
            padding: 16px 4.5% 24px;
        }
    }
    </style>

    <!-- FOOTER BLOOMCRAFT -->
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
                        Merangkai momen spesial Anda menjadi kenangan indah melalui buket bunga, snack, dan hadiah custom berkualitas.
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
                            <a href="<?= $base_url ?>index.php" class="js-footer-toast" data-toast="Membuka Beranda...">
                                <i class="fa-solid fa-angle-right"></i>
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="<?= $base_url ?>pages/katalog.php" class="js-footer-toast" data-toast="Membuka Katalog Produk...">
                                <i class="fa-solid fa-angle-right"></i>
                                Katalog Produk
                            </a>
                        </li>

                        <li>
                            <a href="<?= $base_url ?>pages/tracking.php" class="js-footer-toast" data-toast="Membuka Cek Status Pesanan...">
                                <i class="fa-solid fa-angle-right"></i>
                                Cek Status Pesanan
                            </a>
                        </li>

                        <li>
                            <a href="<?= $base_url ?>pages/pembayaran.php" class="js-footer-toast" data-toast="Membuka Konfirmasi Pembayaran...">
                                <i class="fa-solid fa-angle-right"></i>
                                Konfirmasi Pembayaran
                            </a>
                        </li>
                    </ul>

                </div>

                <!-- KONTAK DAN JAM OPERASIONAL -->
                <div class="footer-col">

                    <h4>Kontak & Jam Operasional</h4>

                    <p class="js-copy-contact" data-copy="Jl. Melati Indah No. 24, Kota Padang" title="Klik untuk menyalin alamat">
                        <i class="fa-solid fa-location-dot"></i>
                        Jl. Melati Indah No. 24, Kota Padang
                    </p>

                    <p class="js-copy-contact" data-copy="0812-3456-7890" title="Klik untuk menyalin nomor WhatsApp">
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

    <div class="bc-footer-toast" id="bcFooterToast" role="status" aria-live="polite">
        <span>♡</span>
        <span id="bcFooterToastText">BloomCraft Florist</span>
    </div>

    <script>
    (function () {
        const skel = document.getElementById('bcFooterSkeleton');
        const main = document.getElementById('bcFooterMain');
        const toast = document.getElementById('bcFooterToast');
        const toastText = document.getElementById('bcFooterToastText');

        function showFooterToast(msg) {
            if (!toast || !toastText) return;
            toastText.textContent = msg;
            toast.classList.add('show');
            clearTimeout(showFooterToast._timer);
            showFooterToast._timer = setTimeout(() => {
                toast.classList.remove('show');
            }, 2200);
        }

        requestAnimationFrame(() => {
            setTimeout(() => {
                if (skel && main) {
                    skel.classList.remove('is-active');
                    main.classList.remove('is-loading');
                }
            }, 180);
        });

        document.querySelectorAll('.js-footer-toast').forEach((el) => {
            el.addEventListener('click', function () {
                const msg = this.getAttribute('data-toast') || 'Membuka halaman...';
                showFooterToast(msg);
            });
        });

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
    })();
    </script>

    <!-- JAVASCRIPT -->
    <script src="<?= $base_url ?>assets/js/script.js"></script>

</body>
</html>