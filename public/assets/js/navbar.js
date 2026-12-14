/* ============================================================
   JOURNAL — Navbar Interactions
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {
    
    /* ---------- 1. Navbar Scroll Effect ---------- */
    const navbar = document.getElementById('journalNavbar');
    
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }
        }, { passive: true });
    }

    /* ---------- 2. Hamburger Menu Icon Animation ---------- */
    const navMenu = document.getElementById('navMenu');
    const mobileMenuIcon = document.getElementById('mobileMenuIcon');

    if (navMenu && mobileMenuIcon) {
        // When menu opens
        navMenu.addEventListener('show.bs.collapse', function () {
            mobileMenuIcon.classList.remove('bi-list');
            mobileMenuIcon.classList.add('bi-x-lg');
        });

        // When menu closes
        navMenu.addEventListener('hide.bs.collapse', function () {
            mobileMenuIcon.classList.remove('bi-x-lg');
            mobileMenuIcon.classList.add('bi-list');
        });
    }

});