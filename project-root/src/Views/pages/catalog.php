<?php

use App\Core\View;

$activeSlug = $currentCategory['slug'] ?? null;
?>
<main class="container">
    <h2>Каталог блюд</h2>
    <div class="japanese-title japanese-title--inline">メニュー</div>

    <div class="catalog-filters">
        <a href="/catalog" class="booking-button btn-small<?= $activeSlug === null ? ' is-active' : '' ?>">Все блюда</a>
        <?php foreach ($categories as $cat): ?>
            <a href="/catalog?category=<?= e(rawurlencode((string) $cat['slug'])) ?>"
                class="booking-button btn-small<?= $activeSlug === $cat['slug'] ? ' is-active' : '' ?>">
                <?= e($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($products === []): ?>
        <p class="empty-state">В этой категории пока нет блюд.</p>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($products as $product): ?>
                <?php View::partial('product-card', ['product' => $product]); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
