document.addEventListener('DOMContentLoaded', function () {
    initNavigation();
    initSmoothScroll();
    initAddToCart();
    initChatButton();
});

function initNavigation() {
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

    if (!navToggle || !navMenu) {
        return;
    }

    function closeMenu() {
        navToggle.classList.remove('active');
        navMenu.classList.remove('active');
        if (navOverlay) {
            navOverlay.classList.remove('active');
        }
    }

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

function initSmoothScroll() {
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
}

function updateCartCounters(count) {
    document.querySelectorAll('.cart-count').forEach(function (element) {
        element.textContent = String(count);
    });
}

function initAddToCart() {
    const forms = document.querySelectorAll('.add-to-cart-form');

    forms.forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const button = form.querySelector('.add-to-cart-btn');
            if (!button || button.disabled) {
                return;
            }

            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Добавление...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const payload = await response.json();

                if (!response.ok || payload.status !== 'success') {
                    throw new Error(payload.message || 'Не удалось добавить товар.');
                }

                updateCartCounters(payload.count);
                button.textContent = 'Добавлено!';
                button.classList.add('is-added');

                window.setTimeout(function () {
                    button.textContent = originalText;
                    button.classList.remove('is-added');
                    button.disabled = false;
                }, 1500);
            } catch (error) {
                button.textContent = 'Ошибка';
                window.setTimeout(function () {
                    button.textContent = originalText;
                    button.disabled = false;
                }, 1500);
            }
        });
    });
}

function initChatButton() {
    const chatToggle = document.getElementById('chatToggle');
    if (!chatToggle) {
        return;
    }

    chatToggle.addEventListener('click', function () {
        window.open('/chat', 'chat', 'width=400,height=600,menubar=no,toolbar=no,location=no');
    });
}
