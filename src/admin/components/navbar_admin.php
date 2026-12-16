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
            aria-expanded="true"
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
            <span>Lihat Website</span>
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
            <span>Keluar</span>
        </a>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('adminSidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop') || document.querySelector('.sidebar-backdrop');

    if (!toggleBtn || !sidebar) return;

    function isMobileView() {
        return window.innerWidth <= 768;
    }

    function openMobileSidebar() {
        sidebar.classList.add('open', 'active', 'show');
        if (backdrop) backdrop.classList.add('active');
        toggleBtn.setAttribute('aria-expanded', 'true');
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('open', 'active', 'show');
        if (backdrop) backdrop.classList.remove('active');
        toggleBtn.setAttribute('aria-expanded', 'false');
    }

    toggleBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (isMobileView()) {
            const isOpen = sidebar.classList.contains('open') || sidebar.classList.contains('active');
            if (isOpen) {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        } else {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
            toggleBtn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
        }
    });

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileSidebar);
    }

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobileView()) closeMobileSidebar();
        });
    });

    document.addEventListener('click', function (e) {
        if (!isMobileView()) return;
        const isOpen = sidebar.classList.contains('open') || sidebar.classList.contains('active');
        if (isOpen && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            closeMobileSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (!isMobileView()) {
            closeMobileSidebar();
        }
    });
});
</script>