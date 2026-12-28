<?php

use App\Core\Auth;

$productName = (string) ($product['name'] ?? '');
$productPrice = (float) ($product['price'] ?? 0);
?>
<article class="catalog-card">
    <div class="catalog-card-media">
        <img src="<?= e($product['image_path'] ?? '') ?>" alt="<?= e($productName) ?>" loading="lazy">
    </div>
    <div class="catalog-card-body">
        <span class="catalog-card-category"><?= e($product['category_name'] ?? '') ?></span>
        <h3 class="catalog-card-title"><?= e($productName) ?></h3>
        <p class="catalog-card-desc"><?= e($product['description'] ?? '') ?></p>
        <div class="catalog-card-footer">
            <span class="catalog-card-price"><?= e(number_format($productPrice, 0, '.', ' ')) ?> &#8381;</span>
            <form class="add-to-cart-form" action="/cart/add" method="post">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="product_id" value="<?= (int) ($product['id'] ?? 0) ?>">
                <button type="submit" class="booking-button btn-small add-to-cart-btn">В корзину</button>
            </form>
        </div>
    </div>
</article>
