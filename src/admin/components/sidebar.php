
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="admin-sidebar" id="adminSidebar">

    <div class="sidebar-header">
        <div class="sidebar-brand-icon">
            <i class="fa-solid fa-spa"></i>
        </div>
        <span>MENU UTAMA</span>
    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="dashboard.php"
               class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="produk.php"
               class="<?= in_array($current_page, ['produk.php', 'tambah_produk.php', 'edit_produk.php']) ? 'active' : '' ?>">
                <i class="fa-solid fa-seedling"></i>
                <span>Kelola Produk</span>
            </a>
        </li>

        <li>
            <a href="pesanan.php"
               class="<?= in_array($current_page, ['pesanan.php', 'detail_pesanan.php']) ? 'active' : '' ?>">
                <i class="fa-solid fa-box-open"></i>
                <span>Kelola Pesanan</span>
            </a>
        </li>

        <li>
            <a href="zona_ongkir.php"
               class="<?= $current_page === 'zona_ongkir.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Zona Ongkir</span>
            </a>
        </li>

        <li>
            <a href="verifikasi_pembayaran.php"
               class="<?= $current_page === 'verifikasi_pembayaran.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-money-check-dollar"></i>
                <span>Verifikasi Pembayaran</span>
            </a>
        </li>

        <li>
            <a href="custom_bouquet.php"
               class="<?= in_array($current_page, ['custom_bouquet.php', 'detail_custom_bouquet.php']) ? 'active' : '' ?>">
                <i class="fa-solid fa-gift"></i>
                <span>Custom Bouquet</span>
            </a>
        </li>

    </ul>

    <div class="sidebar-footer">
        <span>BloomCraft Admin</span>
        <i class="fa-solid fa-heart"></i>
    </div>

</aside>
