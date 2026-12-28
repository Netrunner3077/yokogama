<main class="container">
    <h2>Прайс-лист</h2>
    <div class="japanese-title japanese-title--inline">価格表</div>

    <div class="price-info mb-20">
        <p><img src="/img/icons/japan-flag.svg" class="icon" alt=""> Все блюда готовятся из свежайших
            ингредиентов по традиционным японским рецептам.</p>
    </div>

    <table class="pricelist">
        <thead>
            <tr>
                <th>Товар</th>
                <th>Цена, руб.</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($groups as $group): ?>
                <tr>
                    <th colspan="2"><?= e($group['name']) ?></th>
                </tr>
                <?php foreach ($group['products'] as $product): ?>
                    <tr>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e(number_format((float) $product['price'], 0, '.', ' ')) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Всего <?= (int) $count ?> наименований</td>
            </tr>
        </tfoot>
    </table>

    <div class="special-offer mt-20">
        <h3><img src="/img/icons/japanese-dolls.svg" class="icon" alt=""> Специальное предложение</h3>
        <p>При заказе от 1000 рублей — доставка бесплатно!</p>
        <p>Скидка 10% при предварительном заказе за 2 часа.</p>
    </div>
</main>
