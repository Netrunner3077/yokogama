<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
        <?php foreach ($items as $item): ?>
            <li class="breadcrumbs-item">
                <?php if (isset($item['url'])): ?>
                    <a class="breadcrumbs-link" href="<?= htmlspecialchars($item['url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a>
                <?php else: ?>
                    <span class="breadcrumbs-current" aria-current="page"><?= htmlspecialchars($item['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
