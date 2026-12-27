<?php

use App\Core\Auth;

$paymentLabels = [
    'cash' => 'Наличными курьеру',
    'card_on_delivery' => 'Картой курьеру',
    'online' => 'Онлайн-оплата',
];
$statusLabels = [
    'new' => 'Новый',
    'processing' => 'В обработке',
    'delivering' => 'Доставляется',
    'completed' => 'Завершён',
    'cancelled' => 'Отменён',
];
$isPaid = $order['paid_at'] !== null;
?>
<main class="container">
    <h2>Оплата заказа №<?= (int) $order['id'] ?></h2>
    <div class="japanese-title japanese-title--inline">お支払い</div>

    <div class="payment-box">
        <p><strong>Сумма к оплате:</strong> <?= e(number_format((float) $order['total_price'], 0, '.', ' ')) ?> &#8381;</p>
        <p><strong>Способ оплаты:</strong> <?= e($paymentLabels[$order['payment_method']] ?? $order['payment_method']) ?></p>
        <p><strong>Статус заказа:</strong> <?= e($statusLabels[$order['status']] ?? $order['status']) ?></p>
        <p><strong>Статус оплаты:</strong> <?= $isPaid ? 'Оплачен ' . e((string) $order['paid_at']) : 'Ожидает оплаты' ?></p>
    </div>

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
                        <td><?= e(number_format((float) $item['price_at_purchase'], 0, '.', ' ')) ?> &#8381;</td>
                        <td><?= e(number_format((float) $item['price_at_purchase'] * (int) $item['quantity'], 0, '.', ' ')) ?> &#8381;</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($order['payment_method'] === 'online' && !$isPaid): ?>
        <form action="/payment/<?= e(rawurlencode($token)) ?>" method="post" class="payment-form">
            <?= Auth::csrfField() ?>
            <p class="section-note">Оплата проводится в демо-режиме: реальное списание средств не выполняется.</p>
            <p><input type="submit" value="Оплатить онлайн (демо)"></p>
        </form>
    <?php elseif ($isPaid): ?>
        <div class="alert alert-success">Заказ успешно оплачен. Спасибо за покупку!</div>
    <?php else: ?>
        <div class="alert alert-success">Оплата производится при получении заказа.</div>
    <?php endif; ?>

    <p class="section-note"><a href="/">Вернуться на главную</a></p>
</main>
