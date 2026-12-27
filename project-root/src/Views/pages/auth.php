<?php

use App\Core\Auth;
?>
<main class="container">
    <h2>Вход и регистрация</h2>
    <div class="japanese-title japanese-title--inline">アカウント</div>

    <div class="auth-grid">
        <section class="auth-card" id="login">
            <h3>Вход в личный кабинет</h3>
            <form action="/auth/login" method="post">
                <?= Auth::csrfField() ?>
                <p>
                    <label for="login-email">Email</label>
                    <input type="email" name="email" id="login-email" required autocomplete="email" placeholder="your@email.com">
                </p>
                <p>
                    <label for="login-password">Пароль</label>
                    <input type="password" name="password" id="login-password" required autocomplete="current-password">
                </p>
                <p><input type="submit" value="Войти"></p>
            </form>
        </section>

        <section class="auth-card" id="register">
            <h3>Регистрация</h3>
            <form action="/auth/register" method="post">
                <?= Auth::csrfField() ?>
                <p>
                    <label for="register-name">Имя</label>
                    <input type="text" name="name" id="register-name" required minlength="2" maxlength="100" autocomplete="name">
                </p>
                <p>
                    <label for="register-email">Email</label>
                    <input type="email" name="email" id="register-email" required autocomplete="email">
                </p>
                <p>
                    <label for="register-phone">Телефон (необязательно)</label>
                    <input type="tel" name="phone" id="register-phone" autocomplete="tel" placeholder="+7 (999) 123-45-67">
                </p>
                <p>
                    <label for="register-password">Пароль</label>
                    <input type="password" name="password" id="register-password" required minlength="8" maxlength="72" autocomplete="new-password">
                </p>
                <p>
                    <label for="register-password-confirm">Повторите пароль</label>
                    <input type="password" name="password_confirm" id="register-password-confirm" required minlength="8" maxlength="72" autocomplete="new-password">
                </p>
                <p>
                    <label class="choice-label">
                        <input type="checkbox" name="agree" value="1" required> Согласен с условиями использования
                    </label>
                </p>
                <p><input type="submit" value="Зарегистрироваться"></p>
            </form>
        </section>
    </div>
</main>
