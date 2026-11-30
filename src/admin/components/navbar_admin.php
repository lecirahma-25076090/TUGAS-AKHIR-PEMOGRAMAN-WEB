
<?php
$nama_admin = $_SESSION['admin_nama'] ?? 'Administrator';
?>

<header class="admin-navbar">
    <div class="admin-nav-left">
        <button
            type="button"
            class="admin-toggle-btn"
            id="adminSidebarToggle"
            aria-label="Toggle Menu"
        >
            <i class="fa-solid fa-bars"></i>
        </button>

        <a href="dashboard.php" class="admin-brand">
            <i class="fa-solid fa-spa"></i>
            <span>BloomCraft Admin</span>
        </a>
    </div>

    <div class="admin-nav-right">
        <a href="../index.php" target="_blank" class="admin-view-site">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            Lihat Website
        </a>

        <div class="admin-profile">
            <i class="fa-solid fa-circle-user"></i>
            <span><?= htmlspecialchars($nama_admin) ?></span>
        </div>

        <a
            href="login.php?logout=1"
            class="admin-logout-btn"
            onclick="return confirm('Yakin ingin keluar dari panel admin?')"
        >
            <i class="fa-solid fa-right-from-bracket"></i>
            Keluar
        </a>
    </div>
</header>
