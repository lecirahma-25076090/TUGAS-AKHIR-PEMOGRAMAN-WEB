document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", function () {
            navLinks.classList.toggle("active");
        });
    }

    const adminSidebarToggle = document.getElementById("adminSidebarToggle");
    const adminSidebar = document.getElementById("adminSidebar");

    if (adminSidebarToggle && adminSidebar) {
        adminSidebarToggle.addEventListener("click", function () {
            adminSidebar.classList.toggle("open");
        });
    }
});