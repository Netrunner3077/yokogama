<?php

$orderStatuses = [
    'new' => 'Новый',
    'processing' => 'В обработке',
    'delivering' => 'Доставляется',
    'completed' => 'Завершён',
    'cancelled' => 'Отменён',
];
$paymentMethods = [
    'cash' => 'Наличными курьеру',
    'card_on_delivery' => 'Картой курьеру',
    'online' => 'Онлайн-оплата',
];
$bookingStatuses = [
    'new' => 'Новая',
    'confirmed' => 'Подтверждена',
    'cancelled' => 'Отменена',
];
?>
<main class="container">
    <h2>Личный кабинет</h2>
    <div class="japanese-title japanese-title--inline">マイページ</div>

    <section class="account-card">
        <h3>Профиль</h3>
        <p><strong>Имя:</strong> <?= e($user['name'] ?? '') ?></p>
        <p><strong>Email:</strong> <?= e($user['email'] ?? '') ?></p>
        <p><strong>Телефон:</strong> <?= e($user['phone'] ?? 'не указан') ?></p>
    </section>

    <section class="account-section">
        <h3>Мои заказы</h3>
        <?php if ($orders === []): ?>
            <p class="empty-state">Заказов пока нет.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="pricelist">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Состав</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Оплата</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= (int) $order['id'] ?></td>
                                <td>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <div><?= e($item['name']) ?> × <?= (int) $item['quantity'] ?></div>
                                    <?php endforeach; ?>
                                </td>
                                <td><?= e(number_format((float) $order['total_price'], 0, '.', ' ')) ?> &#8381;</td>
                                <td><?= e($orderStatuses[$order['status']] ?? $order['status']) ?></td>
                                <td>
                                    <?= e($paymentMethods[$order['payment_method']] ?? $order['payment_method']) ?>
                                    <?php if ($order['payment_method'] === 'online' && $order['paid_at'] === null && !empty($order['payment_token'])): ?>
                                        <div><a href="/payment/<?= e(rawurlencode((string) $order['payment_token'])) ?>">Оплатить</a></div>
                                    <?php elseif ($order['paid_at'] !== null): ?>
                                        <div>Оплачен</div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="account-section">
        <h3>Мои бронирования</h3>
        <?php if ($bookings === []): ?>
            <p class="empty-state">Бронирований пока нет.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="pricelist">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Гостей</th>
                            <th>Статус</th>
                            <th>Комментарий</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= e($booking['booking_date']) ?></td>
                                <td><?= e(substr((string) $booking['booking_time'], 0, 5)) ?></td>
                                <td><?= (int) $booking['guests_count'] ?></td>
                                <td><?= e($bookingStatuses[$booking['status']] ?? $booking['status']) ?></td>
                                <td><?= e($booking['comments'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <p class="section-note"><a href="/catalog">Перейти в каталог</a></p>
</main>
