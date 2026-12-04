
<?php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloomify | Buket untuk Setiap Momen</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">Bloomify<span>.</span></div>

    <nav>
            <a href="index.php" class="active">Beranda</a>
            <a href="pages/katalog.php">Katalog</a>
            <a href="pages/cara_pemesanan.php">Cara Pemesanan</a>
            <a href="pages/tentang_kami.php">Tentang Kami</a>
    </nav>

        <a href="pages/keranjang.php" class="btn-cart">Keranjang</a>
    </header>


    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <p class="subtitle">BLOOMIFY FLOWER SHOP</p>

            <h1>
                Rangkai Momen,<br>
                <span>Berikan Kebahagiaan.</span>
            </h1>

            <p class="description">
                Temukan buket cantik yang dirangkai dengan penuh cinta
                untuk setiap momen istimewa orang tersayang.
            </p>

            <a href="pages/katalog.php" class="btn-primary">
                Lihat Koleksi Buket
            </a>
        </div>

        <div class="hero-image">
            <div class="image-placeholder">
                <span>Flower Bouquet</span>
            </div>
        </div>
    </section>


    <!-- KATEGORI BUKET -->
    <section class="categories">
        <p class="subtitle">OUR COLLECTION</p>
        <h2>Buket untuk Setiap Momen</h2>

        <div class="category-list">

            <div class="category-card">
                <div class="category-icon">🌷</div>
                <h3>Buket Bunga</h3>
                <p>Rangkaian bunga cantik untuk orang tersayang.</p>
            </div>

            <div class="category-card">
                <div class="category-icon">🎁</div>
                <h3>Buket Hadiah</h3>
                <p>Hadiah kreatif untuk berbagai perayaan.</p>
            </div>

            <div class="category-card">
                <div class="category-icon">💐</div>
                <h3>Buket Custom</h3>
                <p>Buket yang dapat disesuaikan dengan keinginan.</p>
            </div>

        </div>
    </section>


    <!-- CARA PEMESANAN -->
    <section class="cara-pemesanan" id="cara-pemesanan">
        <p class="subtitle">HOW TO ORDER</p>
        <h2>Cara Pemesanan</h2>
        <p class="section-description">
            Ikuti langkah mudah berikut untuk memesan buket
            favoritmu di Bloomify.
        </p>

        <div class="steps">

            <div class="step">
                <h3>1. Pilih Buket</h3>
                <p>
                    Buka halaman katalog dan pilih buket
                    sesuai keinginanmu.
                </p>
            </div>

            <div class="step">
                <h3>2. Masukkan Keranjang</h3>
                <p>
                    Masukkan buket pilihan ke keranjang
                    untuk melanjutkan pemesanan.
                </p>
            </div>

            <div class="step">
                <h3>3. Checkout</h3>
                <p>
                    Lengkapi data diri dan alamat pengiriman
                    pada halaman checkout.
                </p>
            </div>

            <div class="step">
                <h3>4. Lakukan Pembayaran</h3>
                <p>
                    Lakukan pembayaran sesuai petunjuk
                    dan tunggu pesanan diproses.
                </p>
            </div>

        </div>
    </section>


    <!-- TENTANG KAMI -->
    <section class="tentang-kami" id="tentang-kami">
        <p class="subtitle">ABOUT BLOOMIFY</p>
        <h2>Tentang Kami</h2>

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
    </section>


    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 Bloomify. Buket untuk setiap momen.</p>
    </footer>

</body>
</html>
