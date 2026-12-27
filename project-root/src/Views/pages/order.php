<?php

use App\Core\Auth;

$userName = (string) ($user['name'] ?? '');
$userEmail = (string) ($user['email'] ?? '');
$userPhone = (string) ($user['phone'] ?? '');
?>
<main class="container">
    <h2>Заказ столика</h2>
    <div class="japanese-title japanese-title--inline">席の予約</div>

    <div class="booking-info mb-20">
        <p><img src="/img/icons/japan-flag.svg" class="icon" alt=""> Забронируйте столик онлайн и получите
            бесплатный зелёный чай для всей компании!</p>
    </div>

    <form action="/process-order" method="post" class="fade-in">
        <?= Auth::csrfField() ?>
        <p>
            <label for="name">Как к Вам обращаться?</label>
            <input type="text" name="name" id="name" required minlength="2" maxlength="100"
                value="<?= e($userName) ?>" placeholder="Введите ваше имя">
        </p>
        <p>
            <label for="phone">По какому телефону Вам перезвонить?</label>
            <input type="tel" name="phone" id="phone" required value="<?= e($userPhone) ?>"
                placeholder="+7 (999) 123-45-67">
        </p>
        <p>
            <label for="email">Электронная почта</label>
            <input type="email" name="email" id="email" value="<?= e($userEmail) ?>" placeholder="your@email.com">
        </p>
        <p>
            <label for="date">На какую дату?</label>
            <input type="date" name="date" id="date" required min="<?= e(gmdate('Y-m-d')) ?>">
        </p>
        <p>
            <label for="time">На какое время желаете заказать столик?</label>
            <input type="time" name="time" id="time" required min="12:00" max="22:00" value="18:00">
        </p>
        <fieldset>
            <legend><img src="/img/icons/japanese-dolls.svg" class="icon" alt=""> Укажите сведения о Вас и Вашей компании</legend>
            <p>
                <label>На сколько человек заказывается столик?</label><br>
                <label class="choice-label">
                    <input type="radio" name="cnt" value="1"> 1
                </label>
                <label class="choice-label">
                    <input type="radio" name="cnt" value="2" checked> 2
                </label>
                <label class="choice-label">
                    <input type="radio" name="cnt" value="3"> 3 и более
                </label>
            </p>
            <p>
                <label class="choice-label">
                    <input type="checkbox" name="children" value="1"> Среди клиентов будут дети
                </label>
            </p>
            <p>
                <label class="choice-label">
                    <input type="checkbox" name="special_occasion" value="1"> Особый повод (день рождения, годовщина)
                </label>
            </p>
        </fieldset>
        <p>
            <label for="comments">Особые пожелания или аллергии</label>
            <textarea name="comments" id="comments" rows="4" maxlength="1000"
                placeholder="Опишите пожелания, аллергии или другие детали"></textarea>
        </p>
        <p><input type="submit" value="Забронировать столик"></p>
    </form>
</main>
