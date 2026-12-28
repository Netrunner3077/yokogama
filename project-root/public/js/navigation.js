document.addEventListener('DOMContentLoaded', function () {
    const mainNav = document.getElementById('mainNav');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navOverlay = document.getElementById('navOverlay');

    if (mainNav) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 100) {
                mainNav.classList.add('scrolled');
            } else {
                mainNav.classList.remove('scrolled');
            }
        });
    }

    if (navToggle && navMenu) {
        const closeMenu = function () {
            navToggle.classList.remove('active');
            navMenu.classList.remove('active');
            if (navOverlay) {
                navOverlay.classList.remove('active');
            }
        };

        navToggle.addEventListener('click', function () {
            const isActive = navToggle.classList.contains('active');
            navToggle.classList.toggle('active', !isActive);
            navMenu.classList.toggle('active', !isActive);
            if (navOverlay) {
                navOverlay.classList.toggle('active', !isActive);
            }
        });

        if (navOverlay) {
            navOverlay.addEventListener('click', closeMenu);
        }

        navMenu.querySelectorAll('.nav-link').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('click', function (event) {
            if (!navToggle.contains(event.target) && !navMenu.contains(event.target)) {
                closeMenu();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 950) {
                closeMenu();
            }
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (event) {
            const targetSelector = anchor.getAttribute('href');
            if (!targetSelector || targetSelector === '#') {
                return;
            }
            const target = document.querySelector(targetSelector);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    const chatToggle = document.getElementById('chatToggle');
    if (chatToggle) {
        chatToggle.addEventListener('click', function () {
            window.open('/chat', 'chat', 'width=400,height=600,menubar=no,toolbar=no,location=no');
        });
    }
});
