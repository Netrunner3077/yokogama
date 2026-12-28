<?php

use App\Core\Auth;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$productName = (string) ($product['name'] ?? '');
$productPrice = (float) ($product['price'] ?? 0);
?>
<article class="catalog-card">
    <div class="catalog-card-media">
        <img src="<?= $escape($product['image_path'] ?? '') ?>" alt="<?= $escape($productName) ?>" loading="lazy">
    </div>
    <div class="catalog-card-body">
        <span class="catalog-card-category"><?= $escape($product['category_name'] ?? '') ?></span>
        <h3 class="catalog-card-title"><?= $escape($productName) ?></h3>
        <p class="catalog-card-desc"><?= $escape($product['description'] ?? '') ?></p>
        <div class="catalog-card-footer">
            <span class="catalog-card-price"><?= $escape(number_format($productPrice, 0, '.', ' ')) ?> &#8381;</span>
            <form class="add-to-cart-form" action="/cart/add" method="post">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="product_id" value="<?= (int) ($product['id'] ?? 0) ?>">
                <button type="submit" class="booking-button btn-small add-to-cart-btn">В корзину</button>
            </form>
        </div>
    </div>
</article>
