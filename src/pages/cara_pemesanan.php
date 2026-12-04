
<?php
require_once __DIR__ . '/../config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Pemesanan | Bloomify</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Bloomify<span>.</span></div>

    <nav>
        <a href="../index.php">Beranda</a>
        <a href="katalog.php">Katalog</a>
        <a href="cara_pemesanan.php" class="active">Cara Pemesanan</a>
        <a href="tentang_kami.php">Tentang Kami</a>
    </nav>

    <a href="keranjang.php" class="btn-cart">Keranjang</a>
</header>

<section class="cara-pemesanan" id="cara-pemesanan">
    <p class="subtitle">HOW TO ORDER</p>
    <h2>Cara Pemesanan</h2>

    <p>Ikuti langkah mudah berikut untuk memesan buket favoritmu di Bloomify.</p>

    <div class="steps">
        <div class="step">
            <h3>1. Pilih Buket</h3>
            <p>Buka halaman katalog dan pilih buket sesuai keinginanmu.</p>
        </div>

        <div class="step">
            <h3>2. Masukkan Keranjang</h3>
            <p>Masukkan buket pilihan ke keranjang untuk melanjutkan pemesanan.</p>
        </div>

        <div class="step">
            <h3>3. Checkout</h3>
            <p>Lengkapi data diri dan alamat pengiriman pada halaman checkout.</p>
        </div>

        <div class="step">
            <h3>4. Lakukan Pembayaran</h3>
            <p>Lakukan pembayaran sesuai petunjuk dan tunggu pesanan diproses.</p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 Bloomify. Buket untuk setiap momen.</p>
</footer>

</body>
</html>
