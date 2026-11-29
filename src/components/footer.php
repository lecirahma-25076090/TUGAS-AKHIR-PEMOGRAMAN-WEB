<?php
$is_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url = $is_pages ? '../' : './';
?>
    </main>
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <h3><i class="fa-solid fa-spa"></i> BloomCraft</h3>
                <p>Merangkai momen spesial Anda menjadi kenangan indah melalui buket bunga, snack, dan hadiah custom berkualitas.</p>
            </div>
            <div class="footer-col">
                <h4>Tautan Cepat</h4>
                <ul>
                    <li><a href="<?= $base_url ?>index.php">Beranda</a></li>
                    <li><a href="<?= $base_url ?>pages/katalog.php">Katalog Produk</a></li>
                    <li><a href="<?= $base_url ?>pages/tracking.php">Cek Status Pesanan</a></li>
                    <li><a href="<?= $base_url ?>pages/pembayaran.php">Konfirmasi Pembayaran</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak & Jam Operasional</h4>
                <p><i class="fa-solid fa-location-dot"></i> Jl. Melati Indah No. 24, Kota Padang</p>
                <p><i class="fa-brands fa-whatsapp"></i> 0812-3456-7890</p>
                <p><i class="fa-regular fa-clock"></i> Senin - Minggu: 08.00 - 21.00 WIB</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> BloomCraft Florist. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="<?= $base_url ?>assets/js/script.js"></script>
</body>
</html>