<?php

use App\Core\Auth;

$orderStatusLabels = [
    'new' => 'Новый',
    'processing' => 'В обработке',
    'delivering' => 'Доставляется',
    'completed' => 'Завершён',
    'cancelled' => 'Отменён',
];
$bookingStatusLabels = [
    'new' => 'Новая',
    'confirmed' => 'Подтверждена',
    'cancelled' => 'Отменена',
];
$paymentLabels = [
    'cash' => 'Наличными',
    'card_on_delivery' => 'Картой курьеру',
    'online' => 'Онлайн',
];
?>
<main class="container">
    <h2>Панель администратора</h2>
    <div class="japanese-title japanese-title--inline">管理画面</div>

    <div class="stats-grid">
        <div class="stat-card"><span><?= (int) $stats['products'] ?></span> блюд</div>
        <div class="stat-card"><span><?= (int) $stats['orders'] ?></span> заказов</div>
        <div class="stat-card"><span><?= (int) $stats['bookings'] ?></span> бронирований</div>
        <div class="stat-card"><span><?= (int) $stats['users'] ?></span> пользователей</div>
    </div>

    <section class="admin-section">
        <div class="admin-section-head">
            <h3>Меню</h3>
            <a href="/admin/product/new" class="booking-button btn-small">Добавить блюдо</a>
        </div>
        <div class="table-wrap">
            <table class="pricelist">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Категория</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Доступность</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int) $product['id'] ?></td>
                            <td><?= e($product['category_name']) ?></td>
                            <td><?= e($product['name']) ?></td>
                            <td><?= e(number_format((float) $product['price'], 0, '.', ' ')) ?> &#8381;</td>
                            <td>
                                <?= $product['unavailable_at'] === null ? 'Доступно' : 'Скрыто с ' . e((string) $product['unavailable_at']) ?>
                            </td>
                            <td class="admin-actions">
                                <a href="/admin/product/<?= (int) $product['id'] ?>" class="btn-small btn-secondary">Редактировать</a>
                                <form class="inline-form" action="/admin/product/<?= (int) $product['id'] ?>/availability" method="post">
                                    <?= Auth::csrfField() ?>
                                    <button type="submit" class="btn-small btn-secondary">
                                        <?= $product['unavailable_at'] === null ? 'Скрыть' : 'Вернуть в меню' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-section">
        <h3>Заказы на вынос</h3>
        <?php if ($orders === []): ?>
            <p class="empty-state">Заказов пока нет.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="pricelist">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Клиент</th>
                            <th>Телефон / адрес</th>
                            <th>Сумма</th>
                            <th>Оплата</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= (int) $order['id'] ?></td>
                                <td>
                                    <?= e($order['customer_name']) ?>
                                    <?php if (!empty($order['user_email'])): ?>
                                        <div class="muted-text"><?= e($order['user_email']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= e($order['phone']) ?><br>
                                    <span class="muted-text"><?= e($order['address']) ?></span>
                                </td>
                                <td><?= e(number_format((float) $order['total_price'], 0, '.', ' ')) ?> &#8381;</td>
                                <td>
                                    <?= e($paymentLabels[$order['payment_method']] ?? $order['payment_method']) ?>
                                    <?= $order['paid_at'] !== null ? '<div class="muted-text">Оплачен</div>' : '' ?>
                                </td>
                                <td>
                                    <form class="inline-form" action="/admin/order/<?= (int) $order['id'] ?>/status" method="post">
                                        <?= Auth::csrfField() ?>
                                        <select name="status" aria-label="Статус заказа">
                                            <?php foreach ($orderStatuses as $status): ?>
                                                <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                                    <?= e($orderStatusLabels[$status]) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn-small btn-secondary">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="admin-section">
        <h3>Бронирования столиков</h3>
        <?php if ($bookings === []): ?>
            <p class="empty-state">Бронирований пока нет.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="pricelist">
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Клиент</th>
                            <th>Телефон / email</th>
                            <th>Дата и время</th>
                            <th>Гостей</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= (int) $booking['id'] ?></td>
                                <td>
                                    <?= e($booking['customer_name']) ?>
                                    <?php if (!empty($booking['user_email'])): ?>
                                        <div class="muted-text"><?= e($booking['user_email']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= e($booking['phone']) ?>
                                    <?php if (!empty($booking['email'])): ?>
                                        <div class="muted-text"><?= e($booking['email']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($booking['booking_date']) ?> <?= e(substr((string) $booking['booking_time'], 0, 5)) ?></td>
                                <td><?= (int) $booking['guests_count'] ?></td>
                                <td>
                                    <form class="inline-form" action="/admin/booking/<?= (int) $booking['id'] ?>/status" method="post">
                                        <?= Auth::csrfField() ?>
                                        <select name="status" aria-label="Статус бронирования">
                                            <?php foreach ($bookingStatuses as $status): ?>
                                                <option value="<?= e($status) ?>" <?= $booking['status'] === $status ? 'selected' : '' ?>>
                                                    <?= e($bookingStatusLabels[$status]) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn-small btn-secondary">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
