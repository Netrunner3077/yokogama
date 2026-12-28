document.addEventListener('DOMContentLoaded', function () {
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

                document.querySelectorAll('.cart-count').forEach(function (element) {
                    element.textContent = String(payload.count);
                });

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
});
