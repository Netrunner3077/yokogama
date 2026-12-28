<?php

use App\Core\Auth;
use App\Core\View;

$flashes = Auth::flashes();
$pageTitle = $title ?? 'Йокогама — суши-бар';
$pageDescription = $description ?? 'Суши-бар Йокогама. Сашими, суши, роллы, доставка и бронирование.';
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$isBare = !empty($bare);
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $escape(Auth::csrfToken()) ?>">
    <?php if ((string) $pageDescription !== ''): ?>
        <meta name="description" content="<?= $escape($pageDescription) ?>">
    <?php endif; ?>
    <meta name="keywords" content="суши-бар, Йокогама, сашими, суши, роллы, доставка">
    <meta name="author" content="Токарев Виктор">
    <link href="/css/main.css" rel="stylesheet" type="text/css">
    <script src="/js/navigation.js" defer></script>
    <script src="/js/cart.js" defer></script>
    <?php foreach ($headScripts ?? [] as $script): ?>
        <script src="<?= $escape($script) ?>" defer></script>
    <?php endforeach; ?>
    <title><?= $escape($pageTitle) ?></title>
</head>

<body class="<?= $escape($bodyClass ?? '') ?>">
    <?php if (!$isBare): ?>
        <?php View::partial('header', ['cartCount' => $cartCount ?? 0, 'isHome' => $isHome ?? false]); ?>
    <?php endif; ?>

    <main class="content<?= !$isBare ? ' container' : ' content-bare' ?>" id="main-content">
        <?php if (!$isBare && !empty($breadcrumbs)): ?>
            <?php View::partial('breadcrumbs', ['items' => $breadcrumbs]); ?>
        <?php endif; ?>
        <?php View::partial('flashes', ['flashes' => $flashes]); ?>
        <?= $content ?>
    </main>

    <?php if (!$isBare): ?>
        <?php View::partial('footer', ['links' => $footerLinks ?? []]); ?>
    <?php endif; ?>

    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="<?= $escape($script) ?>" defer></script>
    <?php endforeach; ?>
    <script src="/js/animations.js" defer></script>
</body>

</html>
