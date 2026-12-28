<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
?>
<footer id="ft">
    <div class="footer-content">
        <div class="footer-section">
            <h3><img src="/img/icons/torii-gate.svg" class="icon" alt=""> Контакты</h3>
            <div class="footer-contact">
                <div class="contact-item">
                    <div class="contact-icon"><img src="/img/icons/map-pin.svg" class="icon" alt=""></div>
                    <div><strong>Адрес</strong><br>ул. Зелёной Рощи, 17<br>Москва, Россия</div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><img src="/img/icons/phone.svg" class="icon" alt=""></div>
                    <div><strong>Телефон</strong><br>+7 (495) 123-45-67</div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><img src="/img/icons/envelope.svg" class="icon" alt=""></div>
                    <div><strong>Email</strong><br>info@yokogama.ru</div>
                </div>
            </div>
        </div>

        <div class="footer-section">
            <h3><img src="/img/icons/clock.svg" class="icon" alt=""> Часы работы</h3>
            <div class="business-hours">
                <div class="hours-row"><span>Понедельник - Четверг</span><span>12:00 - 22:00</span></div>
                <div class="hours-row"><span>Пятница - Суббота</span><span>12:00 - 23:00</span></div>
                <div class="hours-row"><span>Воскресенье</span><span>12:00 - 21:00</span></div>
            </div>

            <h3 class="footer-heading-spaced"><img src="/img/icons/japanese-dolls.svg" class="icon" alt=""> Мы в соцсетях</h3>
            <div class="social-links">
                <a href="#" class="social-link" title="Instagram"><img src="/img/icons/instagram.svg" class="social-icon" alt="Instagram"></a>
                <a href="#" class="social-link" title="Facebook"><img src="/img/icons/facebook.svg" class="social-icon" alt="Facebook"></a>
                <a href="#" class="social-link" title="Telegram"><img src="/img/icons/telegram.svg" class="social-icon" alt="Telegram"></a>
                <a href="#" class="social-link" title="VK"><img src="/img/icons/vk.svg" class="social-icon" alt="VKontakte"></a>
            </div>
        </div>

        <div class="footer-section">
            <h3><img src="/img/icons/sushi.svg" class="icon" alt=""> О нас</h3>
            <p>Суши-бар "Йокогама" — это место, где традиции встречаются с инновациями. Наши шеф-повара из Японии готовят блюда по аутентичным рецептам.</p>
            <div class="footer-booking">
                <a href="/order" class="booking-button">Забронировать стол</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2024 Суши-бар "Йокогама". Все права защищены.</p>
        <p>Сайт создан читателями книги &laquo;HTML и CSS&raquo;</p>
        <div class="japanese-title footer-japanese">お待ちしております</div>
    </div>
</footer>

<button class="chat-toggle" id="chatToggle" type="button" title="Чат поддержки" aria-label="Открыть чат поддержки">
    <img src="/img/icons/chat-bubble.svg" class="icon chat-toggle-icon" alt="">
</button>
