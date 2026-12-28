<?php

use App\Core\Auth;
?>
<main class="container">
    <h2>Ваша корзина</h2>
    <div class="japanese-title japanese-title--inline">買い物カゴ</div>

    <?php if ($items === []): ?>
        <div class="empty-state">
            <img src="/img/icons/empty-cart.svg" class="empty-icon" alt="">
            <p>Ваша корзина пока пуста.</p>
            <a href="/catalog" class="booking-button">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="pricelist cart-table">
                <thead>
                    <tr>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Кол-во</th>
                        <th>Сумма</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <img class="cart-thumb" src="<?= e($item['image_path']) ?>" alt="<?= e($item['name']) ?>">
                            </td>
                            <td><strong><?= e($item['name']) ?></strong></td>
                            <td><?= e(number_format((float) $item['price'], 0, '.', ' ')) ?> &#8381;</td>
                            <td>
                                <form class="inline-form" action="/cart/update" method="post">
                                    <?= Auth::csrfField() ?>
                                    <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                    <input class="quantity-input" type="number" name="quantity" min="1" max="99"
                                        value="<?= (int) $item['quantity'] ?>" aria-label="Количество">
                                    <button type="submit" class="btn-small btn-secondary">Обновить</button>
                                </form>
                            </td>
                            <td><?= e(number_format((float) $item['total'], 0, '.', ' ')) ?> &#8381;</td>
                            <td>
                                <form class="inline-form" action="/cart/remove" method="post">
                                    <?= Auth::csrfField() ?>
                                    <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="btn-small btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="cart-total-label">Итого:</td>
                        <td colspan="2" class="cart-total-value"><?= e(number_format((float) $total, 0, '.', ' ')) ?> &#8381;</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="cart-actions">
            <a href="/catalog" class="btn-secondary">Продолжить выбор</a>
            <a href="/takeaway" class="booking-button">Перейти к оформлению</a>
        </div>
    <?php endif; ?>
</main>
