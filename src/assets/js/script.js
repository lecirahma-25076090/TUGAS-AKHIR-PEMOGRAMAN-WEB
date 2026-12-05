
/* =========================================================
   BLOOMCRAFT ADMIN - INTERACTION & VISUAL FEEDBACK
========================================================= */

document.addEventListener("DOMContentLoaded", () => {

    // 1. TOGGLE SIDEBAR RESPONSIF
    const toggleBtn = document.getElementById("adminSidebarToggle");
    const sidebar = document.getElementById("adminSidebar");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            sidebar.classList.toggle("open");
        });

        // Menutup sidebar ketika area luar diklik
        document.addEventListener("click", (e) => {
            if (
                window.innerWidth <= 768 &&
                sidebar.classList.contains("open") &&
                !sidebar.contains(e.target) &&
                !toggleBtn.contains(e.target)
            ) {
                sidebar.classList.remove("open");
            }
        });
    }

    // 2. SKELETON SCREEN SHIMMER
    const skeletonTargets = document.querySelectorAll(
        ".admin-table tbody td, .kpi-value, .thumb-sm, .thumb-preview"
    );

    if (skeletonTargets.length > 0) {
        skeletonTargets.forEach((el) => {
            el.classList.add("is-skeleton");
        });

        requestAnimationFrame(() => {
            setTimeout(() => {
                skeletonTargets.forEach((el) => {
                    el.classList.remove("is-skeleton");
                });
            }, 360);
        });
    }

    // 3. LOADING SPINNER SAAT FORM DIKIRIM
    const adminForms = document.querySelectorAll(
        ".admin-form, .inline-form, .verif-actions"
    );

    adminForms.forEach((form) => {
        form.addEventListener("submit", (e) => {
            const clickedBtn =
                e.submitter ||
                form.querySelector("button[type='submit']");

            if (clickedBtn && !clickedBtn.dataset.submitting) {
                clickedBtn.dataset.submitting = "true";
                clickedBtn.style.opacity = "0.85";
                clickedBtn.style.pointerEvents = "none";

                clickedBtn.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
            }
        });
    });

    // 4. ANIMASI KELOPAK BUNGA SAAT TOMBOL DIKLIK
    document.addEventListener("click", (e) => {
        const interactive = e.target.closest(
            ".btn-primary-admin, .btn-lavender-action, .btn-sm-admin, .btn-sm-success"
        );

        if (!interactive) return;

        const petal = document.createElement("span");

        petal.className = "click-flower-burst";
        petal.textContent = "✿";

        // Mengikuti posisi klik mouse
        petal.style.left = `${e.clientX}px`;
        petal.style.top = `${e.clientY}px`;

        document.body.appendChild(petal);

        // Menghapus elemen setelah animasi selesai
        setTimeout(() => {
            petal.remove();
        }, 700);
    });

});

