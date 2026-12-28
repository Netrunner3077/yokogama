document.addEventListener('DOMContentLoaded', function () {
    if (!('IntersectionObserver' in window)) {
        return;
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    });

    document.querySelectorAll('.fade-in').forEach(function (element) {
        observer.observe(element);
    });
});
