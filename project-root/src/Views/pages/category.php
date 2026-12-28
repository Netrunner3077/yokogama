<?php

use App\Core\View;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
?>
<h2><?= $escape($category['name']) ?></h2>
<div class="japanese-title japanese-title--inline"><?= $escape($japaneseTitle) ?></div>

<p class="section-note">
    <a href="/catalog">Все блюда</a> / <a href="/catalog?category=<?= $escape(rawurlencode((string) $category['slug'])) ?>"><?= $escape($category['name']) ?></a>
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
