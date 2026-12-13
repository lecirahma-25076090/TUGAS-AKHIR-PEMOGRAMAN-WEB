<?php
$is_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url = $is_pages ? '../' : './';
?>
<link rel="stylesheet" href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>assets/css/style.css?v=302">

    </main>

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