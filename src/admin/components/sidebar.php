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

<div class="admin-top-inline-menu" id="adminTopInlineMenu" aria-label="Menu Navigasi Admin" aria-hidden="true">
    <div class="admin-top-inline-menu-inner" id="adminTopInlineMenuInner"></div>
</div>

<button
    type="button"
    class="scroll-adaptive-btn"
    id="scrollAdaptiveBtn"
    aria-label="Gulir ke bawah"
    title="Gulir ke bawah"
    data-direction="down"
>
    <svg class="scroll-adaptive-svg" id="scrollAdaptiveIcon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
        <path d="M12 5v14M12 19l-6-6M12 19l6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>

<script>
(function () {
    function mountSingleArrowButton() {
        document.querySelectorAll('#bloomScrollPair, .bloom-scroll-pair, .bloom-scroll-nav-btn, .scroll-adaptive-arrow').forEach(el => el.remove());

        const allBtns = document.querySelectorAll('#scrollAdaptiveBtn, .scroll-adaptive-btn');
        allBtns.forEach((el, idx) => {
            if (idx > 0) el.remove();
        });

        const btn = document.getElementById('scrollAdaptiveBtn') || allBtns[0];
        if (!btn) return;

        if (btn.parentElement !== document.body && document.body) {
            document.body.appendChild(btn);
        }

        btn.innerHTML = '<svg class="scroll-adaptive-svg" id="scrollAdaptiveIcon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M12 5v14M12 19l-6-6M12 19l6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let rafId = null;

        function getScrollMetrics() {
            const docEl = document.documentElement;
            const bodyEl = document.body;
            const winY = Math.max(
                window.scrollY || 0,
                window.pageYOffset || 0,
                docEl ? docEl.scrollTop : 0,
                bodyEl ? bodyEl.scrollTop : 0
            );
            const winMax = Math.max(
                0,
                Math.max(docEl ? docEl.scrollHeight : 0, bodyEl ? bodyEl.scrollHeight : 0) -
                    (window.innerHeight || (docEl ? docEl.clientHeight : 720))
            );

            const selectors = ['.admin-main', '.admin-content', '.ongkir-main', 'main'];
            let bestBox = null;
            let bestMax = 0;
            let bestY = 0;

            selectors.forEach((sel) => {
                document.querySelectorAll(sel).forEach((el) => {
                    const max = Math.max(0, el.scrollHeight - el.clientHeight);
                    if (max > bestMax) {
                        bestMax = max;
                        bestBox = el;
                        bestY = el.scrollTop;
                    }
                });
            });

            const useBox = Boolean(bestBox && bestMax > 24 && (bestY > 4 || winMax <= 24));
            const currentY = useBox ? bestY : Math.max(winY, bestY);
            const maxY = useBox ? bestMax : Math.max(winMax, bestMax);
            const viewH = useBox
                ? bestBox.clientHeight
                : (window.innerHeight || (docEl ? docEl.clientHeight : 720));

            return {
                box: useBox ? bestBox : null,
                currentY,
                maxY,
                viewH
            };
        }

        function updateDirection() {
            const { currentY, maxY } = getScrollMetrics();
            if (maxY <= 24) {
                btn.style.opacity = '0.35';
                btn.style.pointerEvents = 'none';
                btn.setAttribute('data-direction', 'down');
                btn.setAttribute('aria-label', 'Gulir ke bawah');
                btn.setAttribute('title', 'Gulir ke bawah');
                return;
            }

            btn.style.pointerEvents = 'auto';
            btn.style.opacity = '1';

            const nearBottom = currentY >= maxY - 120;
            if (nearBottom) {
                btn.setAttribute('data-direction', 'up');
                btn.setAttribute('aria-label', 'Gulir ke atas');
                btn.setAttribute('title', 'Gulir ke atas');
            } else {
                btn.setAttribute('data-direction', 'down');
                btn.setAttribute('aria-label', 'Gulir ke bawah');
                btn.setAttribute('title', 'Gulir ke bawah');
            }
        }

        function setScrollPos(box, y) {
            if (box) {
                box.scrollTop = y;
            } else {
                window.scrollTo(0, y);
                if (document.documentElement) document.documentElement.scrollTop = y;
                if (document.body) document.body.scrollTop = y;
            }
        }

        function easeInOutCubic(t) {
            return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        }

        function animateScroll(box, startY, endY, durationMs) {
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }

            if (reduceMotion || durationMs <= 0) {
                setScrollPos(box, endY);
                updateDirection();
                return;
            }

            const startTime = performance.now();
            const delta = endY - startY;

            function frame(now) {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / durationMs);
                const eased = easeInOutCubic(progress);
                setScrollPos(box, Math.round(startY + delta * eased));
                updateDirection();

                if (progress < 1) {
                    rafId = requestAnimationFrame(frame);
                } else {
                    rafId = null;
                    updateDirection();
                }
            }

            rafId = requestAnimationFrame(frame);
        }

        if (btn.dataset.scrollBound !== '1') {
            btn.dataset.scrollBound = '1';
            btn.addEventListener('click', function () {
                const { box, currentY, maxY, viewH } = getScrollMetrics();
                if (maxY <= 24) return;

                const dir = btn.getAttribute('data-direction') || 'down';
                const step = Math.max(220, Math.round(viewH * 0.65));
                const targetY = dir === 'up'
                    ? Math.max(0, currentY - step)
                    : Math.min(maxY, currentY + step);

                animateScroll(box, currentY, targetY, 480);
            });

            window.addEventListener('scroll', updateDirection, { passive: true });
            document.addEventListener('scroll', updateDirection, { capture: true, passive: true });
            window.addEventListener('resize', updateDirection, { passive: true });
        }

        updateDirection();
    }

    function initAdminTopInlineMenu() {
        document.querySelectorAll('#centerHorizontalMenuWrapper, #topHorizontalMenuBar').forEach(el => el.remove());

        const bar = document.getElementById('adminTopInlineMenu');
        const inner = document.getElementById('adminTopInlineMenuInner');
        if (!bar || !inner) return;

        const mainContainer = document.querySelector('.admin-main, .admin-content, .ongkir-main, main');
        if (mainContainer && bar.parentElement !== mainContainer) {
            mainContainer.insertBefore(bar, mainContainer.firstChild);
        }

        if (inner.children.length === 0) {
            const links = Array.from(document.querySelectorAll('#adminSidebar .sidebar-menu li a'));
            const currentFile = (window.location.pathname.split('/').pop() || 'dashboard.php').split('?')[0];

            links.forEach((link) => {
                const href = link.getAttribute('href') || '#';
                const targetFile = href.split('/').pop().split('?')[0];
                const labelText = (link.querySelector('span')?.textContent || link.textContent || '').trim();
                const iconEl = link.querySelector('i');
                const iconClass = iconEl ? iconEl.className : 'fa-solid fa-circle';

                const item = document.createElement('a');
                item.href = href;
                const isActive = link.classList.contains('active') || targetFile === currentFile;
                item.className = 'admin-top-inline-item' + (isActive ? ' active' : '');
                item.innerHTML = `<i class="${iconClass}"></i><span>${labelText}</span>`;
                inner.appendChild(item);
            });
        }

        const toggles = Array.from(document.querySelectorAll('#adminSidebarToggle, [data-sidebar-toggle], .sidebar-toggle, .menu-toggle'));

        function setMenuOpen(open) {
            bar.classList.toggle('is-open', open);
            bar.setAttribute('aria-hidden', String(!open));
            toggles.forEach((t) => t.setAttribute('aria-expanded', String(open)));
        }

        toggles.forEach((toggleBtn) => {
            if (toggleBtn.dataset.inlineTopMenuBound === '1') return;
            toggleBtn.dataset.inlineTopMenuBound = '1';
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                setMenuOpen(!bar.classList.contains('is-open'));
            }, true);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            mountSingleArrowButton();
            initAdminTopInlineMenu();
        });
    } else {
        mountSingleArrowButton();
        initAdminTopInlineMenu();
    }
    setTimeout(initAdminTopInlineMenu, 150);
    window.addEventListener('load', initAdminTopInlineMenu);
})();
</script>