<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base_url =$is_pages ? '../' : './';

$total_item_keranjang = 0;
if (isset($_SESSION['keranjang']) && is_array($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as$jumlah) {
        $total_item_keranjang += (int)$jumlah;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloomCraft - Toko Buket & Hadiah</title>
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?= $base_url ?>index.php" class="logo">
                <i class="fa-solid fa-spa"></i> BloomCraft
            </a>

            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="<?= $base_url ?>index.php">Beranda</a></li>
                <li><a href="<?= $base_url ?>pages/katalog.php">Katalog Buket</a></li>
                <li><a href="<?= $base_url ?>pages/tracking.php">Lacak Pesanan</a></li>
                <li>
                    <a href="<?= $base_url ?>pages/keranjang.php" class="cart-link">
                        <i class="fa-solid fa-bag-shopping"></i> Keranjang
                        <?php if ($total_item_keranjang > 0): ?>
                            <span class="badge"><?= $total_item_keranjang ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li><a href="<?= $base_url ?>admin/login.php" class="btn-admin-nav">Admin</a></li>
            </ul>
        </div>
    </nav>
    <main class="main-content"></main>