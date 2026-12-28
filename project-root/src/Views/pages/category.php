<?php

use App\Core\View;
?>
<main class="container">
    <h2><?= e($category['name']) ?></h2>
    <div class="japanese-title japanese-title--inline"><?= e($japaneseTitle) ?></div>

    <p class="section-note">
        <a href="/catalog">Все блюда</a> / <a href="/catalog?category=<?= e(rawurlencode((string) $category['slug'])) ?>"><?= e($category['name']) ?></a>
    </p>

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
