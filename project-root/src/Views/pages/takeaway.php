<?php

use App\Core\Auth;

$userName = (string) ($user['name'] ?? '');
$userPhone = (string) ($user['phone'] ?? '');
?>
<main class="container">
    <h2>Заказ еды на вынос</h2>
    <div class="japanese-title japanese-title--inline">テイクアウト</div>

    <div class="delivery-info mb-20">
        <p><img src="/img/icons/lantern.svg" class="icon" alt=""> Бесплатная доставка при заказе от 1000 рублей!
            Время доставки: 45–60 минут.</p>
        <p><img src="/img/icons/japan-flag.svg" class="icon" alt=""> Все блюда аккуратно упаковываются с
            соблюдением температурного режима.</p>
    </div>

    <?php if ($items === []): ?>
        <div class="empty-state">
            <img src="/img/icons/empty-cart.svg" class="empty-icon" alt="">
            <p>Корзина пуста. Добавьте блюда из каталога, чтобы оформить заказ на вынос.</p>
            <a href="/catalog" class="booking-button">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="order-summary">
            <h3>Состав заказа</h3>
            <div class="table-wrap">
                <table class="pricelist">
                    <thead>
                        <tr>
                            <th>Блюдо</th>
                            <th>Количество</th>
                            <th>Цена</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= e($item['name']) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td><?= e(number_format((float) $item['price'], 0, '.', ' ')) ?> &#8381;</td>
                                <td><?= e(number_format((float) $item['total'], 0, '.', ' ')) ?> &#8381;</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="cart-total-label">Итого:</td>
                            <td class="cart-total-value"><?= e(number_format((float) $total, 0, '.', ' ')) ?> &#8381;</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="section-note"><a href="/cart">Изменить корзину</a></p>
        </div>

        <form action="/process-takeaway" method="post" class="fade-in">
            <?= Auth::csrfField() ?>
            <p>
                <label for="name">Имя получателя</label>
                <input type="text" name="name" id="name" required minlength="2" maxlength="100"
                    value="<?= e($userName) ?>" placeholder="Введите ваше имя">
            </p>
            <p>
                <label for="address">Адрес доставки</label>
                <input type="text" name="address" id="address" required minlength="5" maxlength="255"
                    placeholder="Улица, дом, квартира">
            </p>
            <p>
                <label for="phone">Контактный телефон</label>
                <input type="tel" name="phone" id="phone" required value="<?= e($userPhone) ?>"
                    placeholder="+7 (999) 123-45-67">
            </p>
            <p>
                <label for="delivery_time">Желаемое время доставки</label>
                <input type="time" name="delivery_time" id="delivery_time">
            </p>
            <fieldset>
                <legend><img src="/img/icons/confetti.svg" class="icon" alt=""> Дополнительные опции</legend>
                <p>
                    <label class="choice-label">
                        <input type="checkbox" name="chopsticks" value="1" checked> Добавить палочки и соевый соус
                    </label>
                </p>
                <p>
                    <label class="choice-label">
                        <input type="checkbox" name="ginger" value="1" checked> Добавить маринованный имбирь и васаби
                    </label>
                </p>
                <p>
                    <label class="choice-label">
                        <input type="checkbox" name="utensils" value="1"> Добавить одноразовые приборы
                    </label>
                </p>
            </fieldset>
            <fieldset>
                <legend>Способ оплаты</legend>
                <p>
                    <label class="choice-label">
                        <input type="radio" name="payment_method" value="cash" checked> Наличными курьеру
                    </label>
                </p>
                <p>
                    <label class="choice-label">
                        <input type="radio" name="payment_method" value="card_on_delivery"> Картой курьеру
                    </label>
                </p>
                <p>
                    <label class="choice-label">
                        <input type="radio" name="payment_method" value="online"> Онлайн-оплата (демо-режим)
                    </label>
                </p>
            </fieldset>
            <p>
                <label for="comment">Комментарий к заказу</label>
                <textarea name="comment" id="comment" rows="3" maxlength="1000"
                    placeholder="Аллергии, особые пожелания по приготовлению..."></textarea>
            </p>
            <p><input type="submit" value="Заказать доставку"></p>
        </form>
    <?php endif; ?>

    <div class="contact-info mt-20">
        <h3><img src="/img/icons/phone.svg" class="icon" alt=""> Также вы можете заказать по телефону:</h3>
        <p class="phone-big">+7 (495) 123-45-67</p>
        <p>Круглосуточно, без выходных!</p>
    </div>
</main>
